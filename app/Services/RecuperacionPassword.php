<?php

namespace App\Services;

use App\Auth\ConexGsbase;
use App\Auth\ConexGsbaseAmplya;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Recuperar la contraseña contra gsBase.
 *
 *  - a_acceso_crm|web_laravel (servidor de Amplya) da el servidor de la gestora, como en el login.
 *  - a_recupera_email|ws-web {user, gestora} → {code "00"/"01", email}.
 *  - a_cambia_password|ws-web {user, gestora, p_pwd_nuevo, ejercicio} → {code "00"/"01", msg_error}.
 *
 * El enlace del correo lleva un token aleatorio de un solo uso: en caché se guarda sólo su hash
 * con la gestora y el usuario, y caduca a los MINUTOS minutos. gsBase no guarda nada.
 */
class RecuperacionPassword
{
    public const MINUTOS = 60;

    public const ENLACE_NO_VALIDO = 'El enlace para cambiar la contraseña ha caducado o ya se ha usado. Pide uno nuevo.';

    /** Busca el email del usuario en su gestora; null si la gestora o el usuario no existen o no tiene email. */
    public function emailDe(string $gestora, string $usuario): ?string
    {
        if ($this->conectar($gestora) === null) {
            return null;
        }
        $res = $this->pedir('a_recupera_email', ['user' => $usuario, 'gestora' => $gestora]);
        if (!is_array($res) || !self::esCorrecto($res['code'] ?? null)) {
            return null;
        }
        $email = trim((string) ($res['email'] ?? ''));

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
    }

    public function crearToken(string $gestora, string $usuario): string
    {
        $token = Str::random(64);
        Cache::put(self::clave($token), ['gestora' => $gestora, 'usuario' => $usuario], now()->addMinutes(self::MINUTOS));

        return $token;
    }

    /** ['gestora' => …, 'usuario' => …] si el token existe y no ha caducado ni se ha usado. */
    public function datosToken(string $token): ?array
    {
        $datos = Cache::get(self::clave($token));

        return is_array($datos) ? $datos : null;
    }

    /**
     * Cambia la contraseña en gsBase y gasta el token.
     *
     * @return string|null null si se cambió; si no, el motivo (texto plano, sin escapar)
     */
    public function cambiar(string $token, string $password): ?string
    {
        $datos = $this->datosToken($token);
        if ($datos === null) {
            return self::ENLACE_NO_VALIDO;
        }
        $acceso = $this->conectar($datos['gestora']);
        if ($acceso === null) {
            return 'No hemos podido conectar con tu gestora. Inténtalo de nuevo más tarde.';
        }
        $res = $this->pedir('a_cambia_password', [
            'user' => $datos['usuario'], 'gestora' => $datos['gestora'],
            'p_pwd_nuevo' => $password, 'ejercicio' => $acceso['ejercicio'],
        ]);
        if (is_array($res) && self::esCorrecto($res['code'] ?? null)) {
            Cache::forget(self::clave($token));
            return null;
        }
        $motivo = is_array($res) ? self::textoGsbase((string) ($res['msg_error'] ?? '')) : '';

        return $motivo !== '' ? $motivo : 'No se ha podido cambiar la contraseña. Inténtalo de nuevo más tarde.';
    }

    /** a_acceso_crm: deja en $_SESSION el servidor de la gestora para ConexGsbase (no hay usuario autenticado). */
    private function conectar(string $gestora): ?array
    {
        $res = json_decode((string) (new ConexGsbaseAmplya())->request_gsBase_amplya(
            'web_laravel', 'a_acceso_crm', json_encode(['gestora' => $gestora]), true
        ), true);
        if (!is_array($res) || !self::esCorrecto($res['code'] ?? null)) {
            return null;
        }
        $_SESSION['gestora'] = $gestora;
        $_SESSION['app'] = $res['app'] ?? '';
        $_SESSION['url'] = $res['url'] ?? '';
        $_SESSION['puerto'] = $res['puerto'] ?? '';
        $_SESSION['ejercicio'] = $res['ejercicio'] ?? '';

        return $res;
    }

    private function pedir(string $accion, array $datos): mixed
    {
        return json_decode((string) (new ConexGsbase())->request_gsBase('ws-web', $accion, json_encode($datos), true), true);
    }

    /** gsBase devuelve el código como 0, "0", "00" o "01": vale sólo el cero numérico. */
    private static function esCorrecto(mixed $code): bool
    {
        return is_numeric($code) && (int) $code === 0;
    }

    /**
     * request_gsBase pasa siempre la respuesta de ISO-8859-1 a UTF-8, pero estas acciones ya
     * contestan en UTF-8 («Ã©xito»): si al deshacerlo queda UTF-8 válido, era una doble conversión.
     */
    private static function textoGsbase(string $texto): string
    {
        $original = mb_convert_encoding($texto, 'ISO-8859-1', 'UTF-8');

        return preg_match('/[\x80-\xFF]/', $original) && mb_check_encoding($original, 'UTF-8') ? $original : $texto;
    }

    private static function clave(string $token): string
    {
        return 'recupera_pass:' . hash('sha256', $token);
    }
}

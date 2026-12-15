<?php

namespace App\Services;

use AltchaOrg\Altcha\Algorithm\Pbkdf2;
use AltchaOrg\Altcha\Altcha;
use AltchaOrg\Altcha\CreateChallengeOptions;
use AltchaOrg\Altcha\VerifySolutionOptions;
use Illuminate\Support\Facades\Cache;

/**
 * Retos de Altcha (altcha-org/altcha) firmados con una clave propia, y su comprobación:
 * firma válida, sin caducar, resuelto y usado una sola vez (la librería no lo impide por sí
 * misma: se recuerda la firma de cada reto usado hasta que caduca).
 */
class VerificadorAltcha
{
    /** @return array<string, mixed> el reto tal como lo espera <altcha-widget challenge="..."> */
    public function reto(): array
    {
        $min = max(1, (int) config('altcha.contador_min'));
        $max = max($min, (int) config('altcha.contador_max'));

        return $this->altcha()->createChallenge(new CreateChallengeOptions(
            algorithm: new Pbkdf2(),
            cost: max(1, (int) config('altcha.coste')),
            counter: random_int($min, $max),
            expiresAt: time() + (int) config('altcha.caduca_segundos'),
        ))->toArray();
    }

    public function esValido(?string $payload): bool
    {
        if ($payload === null || trim($payload) === '') {
            return false;
        }

        try {
            $opciones = new VerifySolutionOptions(payload: $payload, algorithm: new Pbkdf2());
            $resultado = $this->altcha()->verifySolution($opciones);
        } catch (\Throwable) {
            return false; // payload ilegible o manipulado
        }

        if (!$resultado->verified) {
            return false;
        }

        // Un reto resuelto solo vale una vez: su firma es única
        $firma = (string) $opciones->payload->challenge->signature;
        $segundos = max(1, (int) ceil((float) $opciones->payload->challenge->parameters->expiresAt - time()));

        return Cache::add('altcha:usado:' . $firma, true, $segundos);
    }

    private function altcha(): Altcha
    {
        $base = (string) (config('altcha.hmac_key') ?: config('app.key'));

        return new Altcha(
            hmacSignatureSecret: hash_hmac('sha256', 'altcha-firma-reto', $base),
            hmacKeySignatureSecret: hash_hmac('sha256', 'altcha-firma-clave', $base),
        );
    }
}

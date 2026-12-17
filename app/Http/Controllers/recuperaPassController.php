<?php

namespace App\Http\Controllers;

use App\Http\Requests\NuevaPasswordRequest;
use App\Http\Requests\recuperaPassRequest;
use App\Mail\RecuperarPassword;
use App\Services\RecuperacionPassword;
use Illuminate\Support\Facades\Mail;

/**
 * Recuperar la contraseña (ver App\Services\RecuperacionPassword):
 *   GET  /recupera_pass          gestora + usuario + Altcha
 *   POST /envia_pass             a_recupera_email y, si hay email, correo con el enlace
 *   GET  /nueva-password/{token} la contraseña dos veces + Altcha
 *   POST /nueva-password         a_cambia_password y vuelta al login
 */
class recuperaPassController extends Controller
{
    private const AVISO = 'Si es un usuario válido, te llegará un correo electrónico con un enlace para cambiar la contraseña.';

    public function __construct(private RecuperacionPassword $recuperacion)
    {
        $this->middleware('guest');
    }

    public function index()
    {
        return view('auth.recuperar_pass');
    }

    public function enviarPass(recuperaPassRequest $request)
    {
        $gestora = trim((string) $request->input('company'));
        $usuario = trim((string) $request->input('email'));

        $email = $this->recuperacion->emailDe($gestora, $usuario);
        if ($email !== null) {
            $token = $this->recuperacion->crearToken($gestora, $usuario);
            Mail::to($email)->send(new RecuperarPassword(url('/nueva-password/' . $token), RecuperacionPassword::MINUTOS));
        }
        $this->anotar('Recuperar contraseña: usuario ' . $usuario . ' de la gestora ' . $gestora
            . ($email !== null ? ': correo enviado.' : ': sin email en gsBase, no se envía correo.'));

        // El mismo aviso exista o no el usuario: no se puede averiguar quién está dado de alta
        return redirect('/recupera_pass')->with('message', self::AVISO);
    }

    public function nuevaPass(string $token)
    {
        if ($this->recuperacion->datosToken($token) === null) {
            return redirect('/recupera_pass')->with('error', RecuperacionPassword::ENLACE_NO_VALIDO);
        }

        return view('auth.nueva_password', ['token' => $token]);
    }

    public function guardarNuevaPass(NuevaPasswordRequest $request)
    {
        $token = (string) $request->input('token');
        $datos = $this->recuperacion->datosToken($token);
        if ($datos === null) {
            return redirect('/recupera_pass')->with('error', RecuperacionPassword::ENLACE_NO_VALIDO);
        }

        $motivo = $this->recuperacion->cambiar($token, (string) $request->input('password'));
        if ($motivo !== null) {
            // Los avisos flash se pintan sin escapar: el texto de gsBase puede llevar lo que escribió el usuario
            return redirect('/nueva-password/' . $token)->with('error', e($motivo));
        }
        $this->anotar('Recuperar contraseña: el usuario ' . $datos['usuario'] . ' de la gestora ' . $datos['gestora'] . ' ha cambiado la contraseña.');

        return redirect('/login')->with('message', 'Contraseña cambiada. Ya puedes entrar con la nueva.');
    }

    private function anotar(string $mensaje): void
    {
        if ($archivo = fopen(config('app.log_app'), 'a+')) {
            fwrite($archivo, date('d m Y h:i:sa') . ' ' . preg_replace('/[\x00-\x1F]+/', ' ', $mensaje) . "\n");
            fclose($archivo);
        }
    }
}

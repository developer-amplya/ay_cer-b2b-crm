<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\recuperaPassRequest;
use App\Auth\ConexGsbaseAmplya; #Librería de conexión con gsBase Amplya
use Mail;

class recuperaPassController extends Controller {
    /*
      |--------------------------------------------------------------------------
      | Password Reset Controller
      |--------------------------------------------------------------------------
      |
      | This controller is responsible for handling password reset emails and
      | includes a trait which assists in sending these notifications from
      | your application to your users. Feel free to explore this trait.
      |
     */

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('guest');
    }

    public function index(Request $request) {
        //Ruta Origen
        $request->session()->put('ruta_origen', '/recupera_pass');
        return view('auth.recuperar_pass');
    }

    public function enviarPass(recuperaPassRequest $request) {

        $gestora = $request->company;
        $usuario = $request->email;
        $respuesta = $request->respuesta;
        
        if ("$gestora" == "") {			
			$message = 'No se está enviando la gestora.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen', '/recupera_pass'));
        }

        if ("$usuario" == "") {			
			$message = 'No se está enviando el E-mail.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen', '/recupera_pass'));
        }
        
        if (("$respuesta" == "") || ($respuesta != 9)){			
			$message = 'Respuesta incorrecta.';
			$request->session()->flash('error', $message);       
            return redirect(session()->get('ruta_origen', '/recupera_pass'));
        }
        
              
        //Llamada a gsBase
        $datos = array('user' => $usuario, 'gestora' => $gestora);
        $datos = json_encode($datos);
        $conexGsbase = new ConexGsbaseAmplya();        
        $res = $conexGsbase->request_gsBase_amplya('web_laravel', 'a_olvido_pass_usuario', $datos, TRUE);

        //En caso de no haberse producido ningún error en gsBase, se devuelve el registro en un object
        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $res = (array) $res;
            $codigo_operacion = $res['code'];            

            if ($codigo_operacion == 0){
                $token = $res['token'];
                $email = $res['email'];

                //Envíamos un mail al usuario para que pueda cambiarse la contraseña
                $data = [
                    'token' => $token
                ];

                $asunto = 'ay_crm: Restablecer Contraseña';            
                Mail::send('emails.change_password_user', $data, function($message) use ($email, $asunto) {
                    $message->to($email);
                    $message->subject($asunto);
                });               
                
                $message = 'Te hemos enviado un mail a '.$email.' para que puedas restablecer tu contraseña.';
                $request->session()->flash('message', $message);
                return redirect(session()->get('ruta_origen', '/recupera_pass'));
                
            } else {
                $mensaje = mb_convert_encoding((string) ($res['msg_error'] ?? ''), 'UTF-8', 'ISO-8859-1');
                $request->session()->flash('error', $mensaje);
                return redirect(session()->get('ruta_origen', '/recupera_pass'));
            }

        } else {
             //Registramos la entrada en el fichero log_app
             $nombre_archivo = config('app.log_app');
             $mensaje = 'gsBase no está devolviendo un object.';
             if ($archivo = fopen($nombre_archivo, "a+")) {
                 fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
             }
            $request->session()->flash('error', $mensaje);
            return redirect(session()->get('ruta_origen', '/recupera_pass'));
        }
        
    }

}

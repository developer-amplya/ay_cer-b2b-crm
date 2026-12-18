<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request; //MC - 20/09/2024

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/inicio';
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
       	$this->middleware('guest', ['except' => 'logout']);
        /*if(!session()->has('sesionActiva')){
            session()->put('sesionActiva', true);

            dd(session()->has('sesionActiva'));
        }else{
            session()->forget('sesionActiva');
            
        }*/
    }
	
    /**
     * Antes de llamar a gsBase, el captcha Altcha tiene que estar resuelto (y sin usar).
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => 'required|string',
            'password' => 'required|string',
        ]);

        if (!app(\App\Services\VerificadorAltcha::class)->esValido($request->input('altcha'))) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'altcha' => 'Marca la casilla «No soy un robot» antes de entrar.',
            ]);
        }
    }

	//MC - 20/09/2024 - Redefinimos la función para pasar también el campo que contiene la gestora
	protected function credentials(Request $request)
    {
		return $request->only($this->username(), 'password', 'company');
    }

    protected function authenticated(Request $request, $user)
    {
        $request->session()->forget('url.intended');

        if (empty($user->ejercicio)) {
            return redirect('/inicio');
        }
    }

    protected function loggedOut(Request $request)
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
        }
        // La cuenta atrás de la barra cierra la sesión con motivo=inactividad (public/js/scripts.js)
        if ($request->input('motivo') === 'inactividad') {
            $request->session()->flash('error', \App\Http\Middleware\CierreInactividad::aviso());
        }

        return redirect('/login');
    }
	
}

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

        return redirect('/login');
    }
	
}

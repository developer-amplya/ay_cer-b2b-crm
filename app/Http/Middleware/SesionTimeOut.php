<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Session\Store;
use Auth;
class SesionTimeOut
{
    protected $session;
    //1 minuto (pruebas)
    protected $timeout = 60;
     
    public function __construct(Store $session){
        $this->session = $session;
    }
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        //Obtenemos los datos del formulario
        $datosFormulario = $request->request->all();        
        if(!session('tiempoUltimaActividad')){
            $this->session->put('tiempoUltimaActividad', time());
        }
        else if(time() - $this->session->get('tiempoUltimaActividad') > $this->timeout){
            $this->session->forget('tiempoUltimaActividad');
            //Recoger los posibles datos que pueda haber en el formulario
            //$scr = file_get_contents('js/functions.js');
            session()->flash('error', 'Tu sesión ha caducado, vuelve a introducir tus credenciales.');
            //Obtenemos la ruta origen de la sesión
            $ultimaRuta = $request->headers->get('referer', '/inicio');
            //$ultimaRuta=session('ruta_origen');
            //$ultimaRuta = str_replace("insertar_en_", "", $ultimaRuta);
            //$ultimaRuta = str_replace("borrar_en_", "", $ultimaRuta);
            session()->put('ultimaRuta', $ultimaRuta);
            session()->put('datos_formulario', $datosFormulario);
            Auth::logout();
            //dd($datosFormulario);
            
            //return redirect()->to('/login');
        }
        
        if(session()->has('ultimaRuta')){
            //dd(session()->get('ultimaRuta'));
            return redirect()->to(session()->pull('ultimaRuta'));
        }
           
        return $next($request);
    }
    
}

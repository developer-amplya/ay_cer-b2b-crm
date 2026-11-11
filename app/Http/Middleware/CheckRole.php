<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        //echo ''.  auth()->user()->role ."->".$role. " ". $request->path();
        //print_r (auth()->user()->accesos);
        // Verifica si el usuario autenticado tiene el rol especificado
        #if (auth()->user()->role!=$role)
        // Verifica si el usuario autenticado tiene acceso al path indicado.
        if (in_array($request->path(),auth()->user()->accesos ))
        {
            return redirect('/inicio')->with('error','¡¡No tienes permisos para ver esta opción!!')
                                         ->with('auth','hola')  ;
            //abort(403, 'Unauthorized'); // Puedes personalizar el mensaje de error
        }
        return $next($request);
    }
}

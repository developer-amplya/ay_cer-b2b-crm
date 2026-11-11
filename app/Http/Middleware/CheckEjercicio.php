<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckEjercicio
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (empty(auth()->user()->ejercicio)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => 'Ejercicio no seleccionado.'], 403);
            }

            return redirect('/inicio');
        }

        return $next($request);
    }
}

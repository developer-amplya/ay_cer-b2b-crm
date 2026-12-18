<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Cierra la sesión tras config('session.inactividad') segundos (10 minutos) sin ninguna petición.
 *
 * Cada petición con sesión iniciada, también las AJAX, cuenta como actividad. Al caducar se cierra como en
 * el logout (también la sesión nativa de PHP con la conexión a gsBase) y se vuelve al login con el aviso;
 * en AJAX, 401 con la dirección del login para que el JS lleve allí (public/js/scripts.js).
 */
class CierreInactividad
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $limite = (int) config('session.inactividad', 600);
            $ultima = (int) $request->session()->get('ultima_actividad', 0);
            if ($ultima > 0 && now()->getTimestamp() - $ultima > $limite) {
                return $this->cerrar($request, self::aviso());
            }
        }

        $respuesta = $next($request);

        // Después de la petición: así cuenta también la del login, que entra sin sesión iniciada
        if (Auth::check()) {
            $request->session()->put('ultima_actividad', now()->getTimestamp());
        }

        return $respuesta;
    }

    /** «Tu sesión se ha cerrado tras 10 minutos sin actividad.», con el tiempo de la configuración. */
    public static function aviso(): string
    {
        $segundos = (int) config('session.inactividad', 600);
        $tiempo = match (true) {
            $segundos === 60 => '1 minuto',
            $segundos % 60 === 0 => intdiv($segundos, 60) . ' minutos',
            default => "{$segundos} segundos",
        };

        return "Tu sesión se ha cerrado tras {$tiempo} sin actividad.";
    }

    private function cerrar(Request $request, string $aviso)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = []; // conexión con gsBase de este usuario
        }
        $request->session()->flash('error', $aviso);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['error' => $aviso, 'redirect' => url('/login')], 401);
        }

        return redirect('/login');
    }
}

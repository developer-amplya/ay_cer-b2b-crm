<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Global middleware
        $middleware->use([
            \App\Http\Middleware\TrimStrings::class,
        ]);

        // Web middleware group
        $middleware->web(append: [
            \App\Http\Middleware\cacheControl::class,
            \App\Http\Middleware\CierreInactividad::class, // 10 minutos sin actividad → login
        ]);

        // Aliases
        $middleware->alias([
            'check.role'      => \App\Http\Middleware\CheckRole::class,
            'check.ejercicio' => \App\Http\Middleware\CheckEjercicio::class,
            'guest'           => \App\Http\Middleware\RedirectIfAuthenticated::class,
        ]);

        $middleware->encryptCookies(except: []);
        $middleware->preventRequestForgery(except: []); // Laravel 13: antes validateCsrfTokens()
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 404 -> custom error view
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            return response()->view('errors.pagina_inexistente', [], 404);
        });

        // CSRF token mismatch (419) -> redirect cleanly to login
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419) {
                if (session_status() === PHP_SESSION_ACTIVE) {
                    $_SESSION = [];
                    session_destroy();
                }

                if ($request->expectsJson()) {
                    return response()->json(['error' => 'Tu sesión ha caducado.'], 419);
                }

                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    if (! $request->is('logout')) {
                        $request->session()->flash('error', 'Tu sesión ha caducado, vuelve a introducir tus credenciales.');
                    }
                }

                return redirect('/login');
            }
        });

        // ErrorException -> generic error view
        $exceptions->render(function (\ErrorException $e, Request $request) {
            return response()->view('errors.error_general', [], 500);
        });

        // Unauthenticated -> redirect to login
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => 'Unauthenticated.', 'redirect' => url('/login')], 401);
            }
            return redirect()->guest('login');
        });
    })->create();

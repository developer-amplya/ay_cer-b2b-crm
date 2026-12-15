<?php

namespace App\Http\Middleware;

use Closure;

class cacheControl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // headers->set() vale para toda respuesta de Symfony; ->header() solo existe en las de Laravel
        // y rompía las descargas de ficheros (BinaryFileResponse): Excel, plantilla xlsx, documentos.
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}

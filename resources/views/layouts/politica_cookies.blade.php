@extends('layouts.marco_bs5')

@section('content')
<div class="container legal-page">
    <h2>Política de cookies</h2>

    <p>Una cookie es un pequeño fichero que tu navegador guarda cuando entras en una web. Esta aplicación de Tile Peak, S.L. solo usa las cookies técnicas imprescindibles para funcionar: sin ellas no podrías iniciar sesión ni guardar datos con seguridad.</p>

    <h3>Qué cookies usamos</h3>
    <div class="table-responsive">
        <table class="table table-sm table-bordered">
            <thead>
                <tr><th>Cookie</th><th>Para qué sirve</th><th>Cuánto dura</th></tr>
            </thead>
            <tbody>
                <tr><td><code>laravel_session</code></td><td>Mantiene tu sesión abierta mientras trabajas.</td><td>Hasta que cierras el navegador</td></tr>
                <tr><td><code>PHPSESSID</code></td><td>Guarda la conexión de tu sesión con el ERP (gsBase).</td><td>Hasta que cierras el navegador</td></tr>
                <tr><td><code>XSRF-TOKEN</code></td><td>Protege los formularios para que nadie pueda enviarlos en tu nombre.</td><td>20 minutos</td></tr>
            </tbody>
        </table>
    </div>

    <p>No usamos cookies de análisis, de publicidad ni de redes sociales. Como todas son técnicas, no hace falta que nos des tu consentimiento.</p>

    <h3>Datos en tu navegador</h3>
    <p>Mientras trabajas, la aplicación guarda en el almacenamiento de sesión del navegador algunos datos para no perder lo que estás haciendo (por ejemplo, la ficha que tenías abierta al volver de otra pantalla). Se borran al cerrar la pestaña.</p>

    <h3>Cómo borrarlas</h3>
    <p>Puedes borrar las cookies desde la configuración de tu navegador. Si lo haces, se cerrará tu sesión y tendrás que volver a entrar.</p>

    <h3>¿Dudas?</h3>
    <p>Escríbenos a <a href="mailto:info@tilepeak.com">info@tilepeak.com</a>.</p>
</div>
@endsection

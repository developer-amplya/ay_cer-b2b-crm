@extends('layouts.marco_bs5')

@section('content')
{{-- Datos de la empresa: tabla parametros de gsBase (P_CIF, P_DOM, P_CDP, P_POB, P_MAIL, P_WEB);
     el Registro Mercantil lo facilitó el usuario (2026-12-15). --}}
<div class="container legal-page">
    <h2>Aviso legal</h2>

    <p>Esta aplicación es el CRM del equipo comercial de Tile Peak, S.L. Aquí tienes quién está detrás y las reglas básicas para usarla.</p>

    <h3>Quiénes somos</h3>
    <ul>
        <li><strong>Tile Peak, S.L.</strong></li>
        <li>CIF: B42721449</li>
        <li>Inscrita en el Registro Mercantil de Castellón, tomo 1830, folio 128, hoja CS-43765, inscripción 1.ª</li>
        <li>Calle Juan Pablo II, 6, 2º E · 12003 Castellón de la Plana</li>
        <li>Correo: <a href="mailto:info@tilepeak.com">info@tilepeak.com</a></li>
        <li>Web: <a href="https://www.tilepeak.com" target="_blank" rel="noopener">www.tilepeak.com</a></li>
    </ul>

    <h3>Para qué sirve y quién puede usarla</h3>
    <p>Es una herramienta interna para gestionar visitas, acciones comerciales y futuros clientes. Solo pueden entrar las personas a las que Tile Peak, S.L. ha dado un usuario.</p>
    <ul>
        <li>Tu usuario y tu contraseña son personales: no los compartas con nadie.</li>
        <li>Usa la aplicación solo para tu trabajo y siguiendo las indicaciones de la empresa.</li>
        <li>Si crees que alguien ha usado tu usuario, avisa cuanto antes en <a href="mailto:info@tilepeak.com">info@tilepeak.com</a>.</li>
        <li>Tile Peak, S.L. puede retirar el acceso a quien no cumpla estas reglas.</li>
    </ul>

    <h3>Los datos que manejas</h3>
    <p>Los datos de clientes, futuros clientes y visitas son de Tile Peak, S.L. Trátalos con cuidado: no los saques de la aplicación ni los compartas si no es para tu trabajo. Para cualquier duda sobre datos personales, escribe a <a href="mailto:info@tilepeak.com">info@tilepeak.com</a>.</p>

    <h3>La aplicación</h3>
    <p>La aplicación la desarrolla y mantiene Amplya, S.L., con tecnología gsBase. Puede cambiar o dejar de estar disponible un tiempo por mantenimiento o mejoras.</p>

    <h3>Cookies</h3>
    <p>Solo usamos las cookies técnicas imprescindibles para que funcione. Lo tienes explicado en la <a href="{{ url('/politica_cookies') }}">política de cookies</a>.</p>

    <h3>Legislación</h3>
    <p>A este aviso legal se le aplica la legislación española.</p>
</div>
@endsection

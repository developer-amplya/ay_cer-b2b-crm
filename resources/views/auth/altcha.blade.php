{{-- Captcha Altcha (prueba de trabajo en el navegador, servido desde aquí, sin cookies).
     Lo comprueba App\Services\VerificadorAltcha; lo usan el login y la recuperación de contraseña. --}}
<div class="mb-3 login-altcha">
    <altcha-widget challenge="{{ url('/altcha/reto') }}" name="altcha" language="es-es"
        configuration='{"humanInteractionSignature": false}'></altcha-widget>
    @if ($errors->has('altcha'))
    <div class="invalid-feedback d-block">
        <strong>{{ $errors->first('altcha') }}</strong>
    </div>
    @endif
</div>
<script type="module" src="{{ asset('vendor/altcha/altcha.min.js') }}"></script>
<script type="module" src="{{ asset('js/altcha-es.js') }}"></script>
<script>
    // Al resolver el captcha, quita el aviso «Marca la casilla…» que venía del envío anterior
    document.querySelector('.login-altcha altcha-widget').addEventListener('statechange', function (e) {
        if (e.detail && e.detail.state === 'verified') {
            document.querySelectorAll('.login-altcha .invalid-feedback').forEach(function (el) { el.remove(); });
        }
    });
</script>

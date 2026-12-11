@if (count($errors) > 0)
<!-- Form Error List -->
<div class="container alert alert-danger">
    <strong>Por favor, revise los siguientes errores:</strong>

    <br><br>

    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
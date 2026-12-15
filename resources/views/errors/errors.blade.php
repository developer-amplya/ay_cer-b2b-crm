@if (count($errors) > 0)
<!-- Form Error List -->
<div class="container alert alert-danger">
    <strong>Revisa lo siguiente:</strong>

    <br><br>

    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
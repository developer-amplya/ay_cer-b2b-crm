<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar tu contraseña</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; font-size: 15px; color: #212529; line-height: 1.5;">
    <h1 style="font-size: 22px;">¡Hola!</h1>
    <p>Hemos recibido una petición para cambiar tu contraseña del CRM de Tile Peak.</p>
    <p>Para poner una nueva, entra en este enlace:</p>
    <p><a href="{{ $enlace }}">{{ $enlace }}</a></p>
    <p>El enlace solo sirve una vez y caduca en {{ $minutos }} minutos.</p>
    <p>Si no lo has pedido tú, no hagas nada: tu contraseña no cambia.</p>
    <p style="color: #6c757d; font-size: 13px;"><em>Es un envío automático: no respondas a este mensaje.</em></p>
</body>
</html>

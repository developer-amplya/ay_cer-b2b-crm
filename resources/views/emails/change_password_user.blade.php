<!doctype html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulario de Contraseña</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style type="text/css">
        table {
            border-collapse: collapse;
        }
    </style>
</head>
<body>
<section class="row">

    <div>
        <p><h1>¡Hola!</h1><br>¿Se te ha olvidado tu contraseña o quieres crear una nueva?</p>
        <p>Haz clic en el siguiente enlace: <a
                    href="{{ URL::to('new-password/' . $token) }}">{{ URL::to('new-password/' . $token) }}</a></p>
        <p>Desde allí podrás crear fácilmente otra contraseña.</p>
        <p>Ten en cuenta que el enlace para restablecer la contraseña solo es válido durante 24 horas.</p>
        <p>Si no has solicitado restablecer tu contraseña, puedes ignorar este mensaje. Tu contraseña no se verá afectada.</p>
    </div>
</section>

<section>
    <p><em>¡NO respondas a este mensaje, es un envío automático!</em></p>
</section>

</body>
</html>
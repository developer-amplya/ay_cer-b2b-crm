<?php

/*
| Conexión con gsBase (socket). Los valores reales van en .env; nunca
| escribas la contraseña en el código.
|
| - acceso: servidor/gestora/app donde vive la ventana web_laravel
|   (a_acceso_crm, a_olvido_pass_usuario). Devuelve, para la gestora que
|   escribe el usuario en el login, la app/url/puerto/ejercicio de sus datos.
| - user/password: usuario técnico con el que se hace p_logon en ambos casos.
*/

return [
    'user'     => env('GSBASE_USER', '__*webuser'),
    'password' => env('GSBASE_PASSWORD'),

    'acceso' => [
        'host'      => env('GSBASE_ACCESO_HOST', 'amplya.selfip.com'),
        'port'      => (int) env('GSBASE_ACCESO_PORT', 8121),
        'gestora'   => env('GSBASE_ACCESO_GESTORA', 'amplya-gestion-dvl'),
        'app'       => env('GSBASE_ACCESO_APP', 'gsges_amp_dvl'),
        'ejercicio' => env('GSBASE_ACCESO_EJERCICIO', 'eja'),
    ],
];

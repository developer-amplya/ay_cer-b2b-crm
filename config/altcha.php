<?php

/*
 * Altcha: captcha de prueba de trabajo en el inicio de sesión (sin terceros ni cookies).
 * El navegador repite PBKDF2 (coste iteraciones) hasta dar con el contador secreto
 * (entre contador_min y contador_max): de media ~(min+max)/2 × coste iteraciones.
 */
return [
    // Clave para firmar los retos. Si no se define, se deriva de APP_KEY.
    'hmac_key' => env('ALTCHA_HMAC_KEY'),

    'coste' => (int) env('ALTCHA_COSTE', 1000),
    'contador_min' => (int) env('ALTCHA_CONTADOR_MIN', 500),
    'contador_max' => (int) env('ALTCHA_CONTADOR_MAX', 1500),

    // Segundos que vale un reto desde que se pide (y durante los que se recuerda que ya se usó)
    'caduca_segundos' => (int) env('ALTCHA_CADUCA_SEGUNDOS', 300),
];

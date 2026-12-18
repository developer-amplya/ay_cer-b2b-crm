<?php

return [
    /*
     * Datos de ejemplo del portal B2B: si gsBase no devuelve pedidos o stock, se enseñan unos de ejemplo
     * marcados como «Datos de demostración». Solo para la beta: en producción, false.
     */
    'demo' => (bool) env('B2B_DEMO', false),
];

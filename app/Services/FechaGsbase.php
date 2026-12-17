<?php

namespace App\Services;

/**
 * Fechas en las preguntas de a_select (ws-web).
 *
 * gsBase guarda las fechas como un número de días y a_select solo convierte el valor de una
 * pregunta a fecha si llega como dd\mm\aaaa (con barra invertida). Con dd/mm/aaaa lo compara
 * como texto y los filtros por fecha no encuentran nada.
 */
class FechaGsbase
{
    /**
     * Pasa una fecha dd/mm/aaaa (o d/m/aaaa) al formato dd\mm\aaaa de las preguntas.
     * Devuelve null si no es una fecha válida, para no mandar a gsBase un filtro que no entiende.
     */
    public static function paraPregunta(string $fecha): ?string
    {
        if (!preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})$#', trim($fecha), $m)) {
            return null;
        }
        [, $dia, $mes, $anyo] = array_map('intval', $m);
        if (!checkdate($mes, $dia, $anyo)) {
            return null;
        }
        return sprintf('%02d\\%02d\\%04d', $dia, $mes, $anyo);
    }
}

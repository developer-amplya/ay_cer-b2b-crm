<?php
/**
 * Servidor gsBase falso para los tests (solo protocolo: saludo, p_logon y acciones).
 *
 *   php fake_gsbase.php '<json escenario>'
 *
 * Escribe en stdout el puerto en el que escucha (127.0.0.1, puerto libre) y atiende
 * conexiones hasta que lo matan. Escenario:
 *   acceso_ejercicio  ejercicio que devuelve a_acceso_crm (puede ser '')
 *   ejercicios        lista [[descripción, código], ...] que devuelve a_valida_usuario
 *   cod_vendedor      (opcional) cod_vendedor que devuelve a_valida_usuario; por defecto '01' (vendedor),
 *                     null para no mandar la clave
 *   vendedores        (opcional) {código: VD_DENO} para a_select de la tabla vendedores
 *   error_insert      (opcional) texto de error con el que responde a_insert|ws-web
 *   respuesta_insert  (opcional) objeto que devuelve a_insert|ws-web (p. ej. {"code": "1", "msg_error": ...})
 *   respuesta_update  (opcional) objeto que devuelve a_update|ws-web
 *   selects           (opcional) {tabla: respuesta} para a_select|ws-web de otras tablas
 *   tablas            (opcional) {tabla: [{id, CAMPO: valor, ...}, ...]}: a_select|ws-web filtra de verdad por
 *                     las preguntas (=, >=, <=; todas a la vez) y contesta como gsBase: un registro → objeto,
 *                     varios → lista, ninguno → []
 *   log_peticiones    (opcional) fichero donde se anota cada orden recibida (una por línea)
 *   acceso_error      (opcional) a_acceso_crm responde code 1 con este msg_error (gestora desconocida)
 *   emails            (opcional) {usuario: email} para a_recupera_email|ws-web (si no está: code "01")
 *   respuesta_cambia_password (opcional) objeto que devuelve a_cambia_password|ws-web; por defecto
 *                     {"code": "00", "msg_error": "Password cambiado con éxito"} (en UTF-8, como gsBase)
 *   web_client        (opcional) {acción: {clave: respuesta}} para la ventana web_client (portal B2B). La clave es
 *                     el argumento tal cual; en a_stock_disponible, el consulta_web de su JSON. Sin clave →
 *                     respuesta vacía. La respuesta sale en ISO-8859-1, como la de gsBase.
 *   web_client_errores (opcional) {acción: texto}: esa acción de web_client contesta con error (tras el separador)
 *
 * p_logon se rechaza si el ejercicio va vacío, como hace gsBase:
 *   "No existe <gestora>,<app>,"
 */

$escenario = json_decode($argv[1] ?? '{}', true) ?: [];
$server = stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr);
if (!$server) {
    fwrite(STDERR, "No se pudo abrir el socket: $errstr\n");
    exit(1);
}
$puerto = (int) substr(strrchr(stream_socket_get_name($server, false), ':'), 1);
echo $puerto, "\n";
flush();

$sep = chr(2);
$responder = function (string $comando) use ($escenario, $puerto, $sep): string {
    if (!empty($escenario['log_peticiones'])) {
        file_put_contents($escenario['log_peticiones'], str_replace("\n", ' ', $comando) . "\n", FILE_APPEND);
    }
    [$orden, $argum] = array_pad(explode($sep, $comando, 2), 2, '');

    if ($orden === 'p_logon') {
        [$gestora, , , $app, $ejercicio] = array_pad(explode(',', $argum), 7, '');
        return $ejercicio === '' ? "Error{$sep}No existe {$gestora},{$app}," : "Ok{$sep}";
    }
    if ($orden === 'a_acceso_crm|web_laravel' && isset($escenario['acceso_error'])) {
        return json_encode(['code' => 1, 'msg_error' => $escenario['acceso_error']]) . $sep;
    }
    if ($orden === 'a_acceso_crm|web_laravel') {
        return json_encode([
            'code' => 0, 'app' => 'ay_cer', 'url' => '127.0.0.1', 'puerto' => $puerto,
            'ejercicio' => $escenario['acceso_ejercicio'] ?? 'eja',
        ]) . $sep;
    }
    if ($orden === 'a_valida_usuario|ws-web') {
        $res = ['code' => 0, 'ejercicios' => $escenario['ejercicios'] ?? [], 'accesos' => []];
        $cod = array_key_exists('cod_vendedor', $escenario) ? $escenario['cod_vendedor'] : '01';
        if ($cod !== null) { // null: a_valida_usuario sin la clave cod_vendedor
            $res['cod_vendedor'] = $cod;
        }
        return json_encode($res) . $sep;
    }
    if ($orden === 'a_recupera_email|ws-web') {
        $q = json_decode($argum, true) ?: [];
        $email = $escenario['emails'][$q['user'] ?? ''] ?? '';
        return json_encode(['code' => $email === '' ? '01' : '00', 'msg_error' => '', 'email' => $email]) . $sep;
    }
    if ($orden === 'a_cambia_password|ws-web') {
        $res = $escenario['respuesta_cambia_password'] ?? ['code' => '00', 'msg_error' => 'Password cambiado con éxito'];
        return json_encode($res, JSON_UNESCAPED_UNICODE) . $sep;
    }
    if ($orden === 'a_select|ws-web') {
        $q = json_decode($argum, true) ?: [];
        if (isset($escenario['tablas'][$q['tabla'] ?? ''])) {
            $filas = array_values(array_filter($escenario['tablas'][$q['tabla']], function ($fila) use ($q) {
                foreach ($q['preguntas'] ?? [] as $p) {
                    [$campo, $op, $valor] = array_pad((array) $p, 3, '');
                    $v = (string) ($campo === '0' ? ($fila['id'] ?? '') : ($fila[$campo] ?? ''));
                    // Como gsBase: dd\mm\aaaa es una fecha y se compara como fecha (vacía = la menor);
                    // dd/mm/aaaa se compara como texto.
                    if (preg_match('#^(\d{2})\\\\(\d{2})\\\\(\d{4})$#', (string) $valor, $f)) {
                        $valor = $f[3] . $f[2] . $f[1];
                        $v = preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $v, $g) ? $g[3] . $g[2] . $g[1] : '';
                    }
                    $ok = match ($op) {
                        '=' => $v === (string) $valor,
                        '>=' => strcmp($v, (string) $valor) >= 0,
                        '<=' => strcmp($v, (string) $valor) <= 0,
                        default => true,
                    };
                    if (!$ok) {
                        return false;
                    }
                }
                return true;
            }));
            $filas = array_map(fn ($f) => ['0' => $f['id'] ?? ''] + $f, $filas);
            return json_encode(count($filas) === 1 ? $filas[0] : $filas) . $sep;
        }
        if (($q['tabla'] ?? '') === 'vendedores') {
            $id = $q['preguntas'][0][2] ?? '';
            $deno = $escenario['vendedores'][$id] ?? null;
            return ($deno === null ? '[]' : json_encode(['0' => $id, 'id' => $id, 'VD_DENO' => $deno])) . $sep;
        }
        if (isset($escenario['selects'][$q['tabla'] ?? ''])) {
            return json_encode($escenario['selects'][$q['tabla']]) . $sep;
        }
        return json_encode(['P_IVA' => []]) . $sep;
    }
    if ($orden === 'a_insert|ws-web' && isset($escenario['error_insert'])) {
        return $sep . $escenario['error_insert'];   // error de gsBase: va detrás del separador
    }
    if ($orden === 'a_insert|ws-web' && isset($escenario['respuesta_insert'])) {
        return json_encode($escenario['respuesta_insert']) . $sep;   // respuesta sin error de separador
    }
    if ($orden === 'a_delete|ws-web') {
        return 'ok' . $sep;
    }
    if ($orden === 'a_update|ws-web' && isset($escenario['respuesta_update'])) {
        return json_encode($escenario['respuesta_update']) . $sep;
    }
    if (str_ends_with($orden, '|web_client')) {
        $accion = substr($orden, 0, -strlen('|web_client'));
        if (isset($escenario['web_client_errores'][$accion])) {
            return $sep . $escenario['web_client_errores'][$accion];
        }
        $clave = $argum;
        if ($accion === 'a_stock_disponible') {
            $clave = (string) ((json_decode($argum, true) ?: [])['consulta_web'] ?? '');
        }
        $res = (string) ($escenario['web_client'][$accion][$clave] ?? '');
        return mb_convert_encoding($res, 'ISO-8859-1', 'UTF-8') . $sep;
    }
    return "{$sep}Orden desconocida en el gsBase falso: {$orden}";
};

$clientes = [];
while (true) {
    $lectura = array_merge([$server], $clientes);
    $w = $e = null;
    if (stream_select($lectura, $w, $e, null) === false) {
        break;
    }
    foreach ($lectura as $s) {
        if ($s === $server) {
            $c = stream_socket_accept($server);
            fwrite($c, 'gsBase falso' . chr(1) . chr(2));
            $clientes[(int) $c] = $c;
            continue;
        }
        $cabecera = fread($s, 6);
        if ($cabecera === '' || $cabecera === false || feof($s)) {
            fclose($s);
            unset($clientes[(int) $s]);
            continue;
        }
        $len = hexdec($cabecera);
        $comando = '';
        while (strlen($comando) < $len && !feof($s)) {
            $comando .= fread($s, $len - strlen($comando));
        }
        $respuesta = $responder($comando);
        fwrite($s, str_pad(dechex(strlen($respuesta)), 6, '0', STR_PAD_LEFT) . $respuesta);
    }
}

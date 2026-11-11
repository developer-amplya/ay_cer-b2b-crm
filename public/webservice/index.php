<?php

header('Access-Control-Allow-Origin: *');

/* ob_start();
  echo '<pre>'; print_r('test'); echo '</pre>';
  $output = ob_get_clean();
  $outputFile = "output.txt";
  $fileHandle = fopen($outputFile, 'a') or die("Error abriendo el archivo");
  ftruncate($fileHandle, 0); // Esta línea borra el contenido anterior
  fwrite($fileHandle, $output);
  fclose($fileHandle); */

//CONEXIÓN GSBASE
include ("ConexGsbase.php");

// se pasa por URL el nombre de la función llamada y por POST los parámetros
if (filter_input(INPUT_GET, "funcion")) {
    call_user_func(filter_input(INPUT_GET, "funcion"));
    die();
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * Función de validación del usuario contra gsBase
 */
function validar_usuario() {

    //Datos a enviar
    $nombre_usuario = $_POST['nombre_usuario'];
    $contrasenya = $_POST['contrasenya'];

    // $datos = json_encode(array(array('user' => $nombre_usuario, 'pass' => $contrasenya)));
    $datos = '{"user":"' . $nombre_usuario . '", "pass":"' . $contrasenya . '"}';

    //Realizamos la solicitud a gsBase 
    $conexGsbase = new ConexGsbase();
    $res = $conexGsbase->request_gsBase('ws-web', 'a_valida_usuario_mobile', $datos, TRUE);
    // devuelve el código del cliente o 'ko'

    print_r($res);
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 */
function obtener_registros() {

    $tabla = $_POST['entidad']; //entidad = familias, articulos, etc
    //Preparamos los datos para realizar la petición a gsBase
    $datos = json_encode(array('tabla' => $tabla, 'campos' => '*'));

    //Realizamos la solicitud a gsBase
    $conexGsbase = new ConexGsbase();
    $registros = $conexGsbase->request_gsBase('ws-web', 'a_select', $datos, TRUE);

    //Devuelve los registros en formato JSON
    print_r($registros);
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 */
function obtener_registros_cond() {

    $tabla = $_POST['entidad'];
    $campo = $_POST['campo']; //El campo sobre el cual hacer el where
    $operador = $_POST['operador'];
    $valor = $_POST['valor'];

    //WHERE
    $preg_id = array($campo, $operador, $valor);

    //Preparamos los datos para realizar la petición a gsBase
    $datos = json_encode(array('tabla' => $tabla, 'campos' => '*', 'preguntas' => array($preg_id)));

    //Realizamos la solicitud a gsBase
    $conexGsbase = new ConexGsbase();
    $registros = $conexGsbase->request_gsBase('ws-web', 'a_select', $datos, TRUE);

    //Devuelve los registros en formato JSON
    print_r($registros);
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 */
function calcula_pedido_mobile() {
    //Preparamos los datos a enviar
    $pd_ccl = $_POST['codigo_cliente']; // El código del cliente
    $pd_lna = '{' . str_replace(['[', ']', '{', '}'], '', $_POST['lineas_pedido']) . '}'; // Las líneas del pedido

    // Preparamos los datos para realizar la petición a gsBase
    $datos = '{"tabla":"pedidos_cl", "PD_CCL":"' . $pd_ccl . '", "PD_LNA":' . $pd_lna . '}';

    //Realizamos la solicitud a gsBase
    $conexGsbase = new ConexGsbase();
    $registros = $conexGsbase->request_gsBase('ws-web', 'a_precalcula_pedido_cliente_mobile', $datos, TRUE);

    //Devuelve los registros en formato JSON
    print_r($registros);
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 */
function finaliza_pedido_mobile() {
    //Preparamos los datos a enviar
    $pd_ccl = $_POST['codigo_cliente']; // El código del cliente
    $pd_lna = '{' . str_replace(['[', ']', '{', '}'], '', $_POST['lineas_pedido']) . '}'; // Las líneas del pedido

    // Preparamos los datos para realizar la petición a gsBase
    $datos = '{"tabla":"pedidos_cl", "PD_CCL":"' . $pd_ccl . '", "PD_LNA":' . $pd_lna . '}';

    //Realizamos la solicitud a gsBase
    $conexGsbase = new ConexGsbase();
    $respuesta = $conexGsbase->request_gsBase('ws-web', 'a_finaliza_pedido_cliente_mobile', $datos, TRUE);

    //Devuelve los registros en formato JSON
    print_r($respuesta);
}

//Parámetros entrada: operacion, datos en JSON	
//op: a_valida_usuario, a_select, a_insert, a_update, a_delete
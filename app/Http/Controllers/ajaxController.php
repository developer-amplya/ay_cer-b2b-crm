<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase
use App\Services\AmbitoVendedor;
use File;

class ajaxController extends Controller {

    public function __construct() {
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name obtenerTodosRegistros
     * @param string $entidad Nombre de la tabla
     * @return response json array
     */
    public function obtenerTodosRegistros($entidad, $preguntas, $orden = '[]', $campos = '*') {
        $msg = "Pruebas Ajax para consulta registros (todos)";

        $nombre_archivo = config('app.log_app');
        $archivo = fopen($nombre_archivo, "a+");
        if ($archivo) {
            fwrite($archivo, "Entra en obtenerTodosRegistros : " . $preguntas . "\n");
        }
        $lista_preguntas = array();
        if ($preguntas != '[]') {
            $ls_preguntas = explode(',', $preguntas);
            foreach ($ls_preguntas as $preg) {
                $auxiliar = array();
                $aux = explode('|', $preg);
                foreach ($aux as $prg) {
                    //Si algún campo contiene el texto FECHA_HOY, reemplazamos ese texto por la fecha de hoy con el formato que gsBase requiere.
                    if (preg_match('/FECHA_HOY/', $prg) == 1) {
                        $prg = date("d/m/Y");
                    }
                    $auxiliar[] = $prg;
                    if ($archivo) {
                        fwrite($archivo, "PRG es : " . $prg . "\n");
                    }
                }
                $lista_preguntas[] = $auxiliar;
            }
        }
        if ($archivo) {
            fclose($archivo);
        }

        //Un vendedor solo ve sus visitas y sus futuros clientes (AmbitoVendedor)
        $lista_preguntas = app(AmbitoVendedor::class)->restringir($entidad, $lista_preguntas);

        //Realizamos la solicitud a gsBase
        $datos = array('tabla' => $entidad, 'campos' => $campos, 'preguntas' => $lista_preguntas, 'orden' => $orden);
        $datos = json_encode($datos);
        $conexGsbase = new ConexGsbase();
        $registros = $conexGsbase->request_gsBase('ws-web', 'a_select', $datos, TRUE);

        $registros = $this->jsonDecodeGsBase($registros);
        $registro_limpio = $this->repararCadenasGsBase($registros);	
        return response()->json(array(
                    'msg' => $msg,
                    'registros' => $registro_limpio), 200);
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name obtenerRegistros
     * @param string $entidad Nombre de la tabla
     * @param string $campo
     * @param string|number $valor
     * @return response json array
     */
    public function obtenerRegistros($entidad, $campo, $valor) {

        $msg = "Pruebas Ajax para consulta registros";

        $preg_id = array($campo, '=', $valor);
        //Realizamos la solicitud a gsBase (un vendedor, solo lo suyo)
        $datos = array('tabla' => $entidad, 'campos' => '*', 'preguntas' => app(AmbitoVendedor::class)->restringir($entidad, array($preg_id)));
        $datos = json_encode($datos);
        $conexGsbase = new ConexGsbase();
        $registros = $conexGsbase->request_gsBase('ws-web', 'a_select', $datos, TRUE);

        $registros = $this->jsonDecodeGsBase($registros);
        $registro_limpio = $this->repararCadenasGsBase($registros);	
        return response()->json(array(
                    'msg' => $msg,
                    'registros' => $registro_limpio), 200);
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name obtenerUnRegistro
     * @param string $entidad Nombre de la tabla
     * @param number $id Identificador del registro
     * @return response json array
     */
    public function obtenerUnRegistro($entidad, $id) {

        $msg = "Pruebas Ajax para consulta un registro";

        $preg_id = array('0', '=', $id);
        if ($entidad == "parametros") {
            $preg_id = array('ID', '=', $id);
        }
        //Un vendedor no abre por su código una visita o un futuro cliente de otro
        $datos = array('tabla' => $entidad, 'campos' => '*', 'preguntas' => app(AmbitoVendedor::class)->restringir($entidad, array($preg_id)));
        $datos = json_encode($datos);

        $conexGsbase = new ConexGsbase();
        $registro = $conexGsbase->request_gsBase('ws-web', 'a_select', $datos, TRUE);

        $registro = $this->jsonDecodeGsBase($registro);
        $registro_limpio = $this->repararCadenasGsBase($registro);															 
        return response()->json(array(
                    'msg' => $msg,
                    'registro' => $registro_limpio), 200);
    }

    /**
     * Decodifica con tolerancia a juegos de caracteres mixtos de gsBase.
     */
    private function jsonDecodeGsBase($raw) {
        if (!is_string($raw)) {
            return $raw;
        }
        $decoded = json_decode($raw);
        if ($decoded !== null) {
            return $decoded;
        }
        if (trim($raw) === '') {
            return null;
        }
        // Intentar conversión UTF-8 desde ISO-8859-1 / Windows-1252
        $utf8 = mb_convert_encoding($raw, 'UTF-8', 'ISO-8859-1, Windows-1252, UTF-8');
        $decoded = json_decode($utf8);
        if ($decoded !== null) {
            return $decoded;
        }
        $utf8 = utf8_encode($raw);
        return json_decode($utf8);
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name obtenerRelacionados
     * @param string $tabla Nombre de la tabla
     * @param string $campo Campo de relación
     * @param string $valor Valor del campo de relación
     * @return response json array
     */
    public function obtenerRelacionados($tabla, $campo, $valor) {

        $msg = "Pruebas Ajax para consulta un registro";

        // Recabamos un registro de la entidad
        $registros = DB::table($tabla)->where($campo, $valor)->get();
        return response()->json(array(
                    'msg' => $msg,
                    'registros' => $registros), 200);
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name obtenerRegistrosWhere
     * @param string $entidad Nombre de la tabla
     * @param number $id Identificador del registro
     * @return response json array
     */
    public function obtenerRegistrosWhere($entidad, $id) {

        $msg = "Pruebas Ajax para consulta un registro";
        $registro = DB::table($entidad)->where('id', $id)->get();
        return response()->json(array(
                    'msg' => $msg,
                    'registro' => $registro), 200);
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     */
    public function subirDocumento(Request $request) {
        $ruta_temporal = $request->file('archivo_objeto')->path();
        $nombre_archivo = $request->file('archivo_objeto')->getClientOriginalName();
        if (file_exists($ruta_temporal)) {

            // se mueve el archivo de la caché temporal del sistema a un directorio
            // temporal propio para evitar que se pierda al terminar el proceso
            $destino_temporal = base_path() . '/storage/app/documental/tmp/' . $nombre_archivo;
            try {
                File::ensureDirectoryExists(dirname($destino_temporal));
                File::move($ruta_temporal, $destino_temporal);
                return 'El archivo se ha subido correctamente';
            } catch (\Exception $e) {
                return 'Hubo un error al subir el archivo: ' . $e->getMessage();
            }
        } else {
            return 'Hubo un error al subir el archivo: no se ha creado el archivo temporal';
        }
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     */
    public function moverDocumento(Request $request) {

        $data = $request->all();

        $origen = base_path() . $data['origen'];
        $destino = base_path() . $data['destino'];

        if (file_exists($origen)) {

            // se mueve el archivo del directorio temporal al destino
            try {
                File::ensureDirectoryExists(dirname($destino));
                File::move($origen, $destino);
				@chmod($destino, 0644);
                return 'El archivo se ha movido correctamente';
            } catch (\Exception $e) {
                return 'Hubo un error al mover el archivo: ' . $e->getMessage();
            }
        } else {
            return 'Hubo un error al mover el archivo: no existe el archivo';
        }
    }
    /**
     * CORRECCIÓN DE SEGURIDAD PARA GSBASE:
     * Analiza recursivamente colecciones, objetos y cadenas de texto procedentes de gsBase.
     * Solo convierte de UTF-8 a ISO-8859-1 si se halla el patrón roto típico de la doble conversión (Ã o Â).
     */
    private function repararCadenasGsBase($datos) {
        if (is_string($datos)) {
            if (str_contains($datos, 'Ã') || str_contains($datos, 'Â')) {
                return mb_convert_encoding($datos, 'ISO-8859-1', 'UTF-8');
            }
            return $datos;
        }

        if (is_array($datos)) {
            foreach ($datos as $key => $value) {
                $datos[$key] = $this->repararCadenasGsBase($value);
            }
        } elseif (is_object($datos)) {
            foreach ($datos as $key => $value) {
                $datos->$key = $this->repararCadenasGsBase($value);
            }
        }

        return $datos;
    }

}

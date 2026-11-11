<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase
use App\Http\Requests\parametrosRequest;

class parametrosController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        //Ruta Origen
        $request->session()->put('ruta_origen', '/parametros');
        $request->session()->put('accion', 'actualizar');
        return view('layouts.parametros');
    }
    
    
    public function actualizarParametros(parametrosRequest $request){
        $id = $request->id;
        $p_nme = $request->P_NME;
        $p_nmc = $request->P_NMC;
        $p_cif = $request->P_CIF;
        $p_dom = $request->P_DOM;
        $p_cdp = $request->P_CDP;
        $p_pob = $request->P_POB;
        $p_prv = $request->P_PRV;
        $p_pais = $request->P_PAIS;
        $p_tel = $request->P_TEL;
        $p_fax = $request->P_FAX;
        $p_mail = $request->P_MAIL;
        $p_reg = $request->P_REG;
        $p_urll = $request->P_URLL;
        $cuv_0 = $request->CUV_0;
        $cuv_1 = $request->CUV_1;
        $cuv_2 = $request->CUV_2;
        $cuv_3 = $request->CUV_3;
        $cuv_4 = $request->CUV_4;
        $cuv_5 = $request->CUV_5;
        $cuv_6 = $request->CUV_6;
        $cuv_7 = $request->CUV_7;
        $cuv_8 = $request->CUV_8;
        $cuv_9 = $request->CUV_9;
        $cuv_10 = $request->CUV_10;
        $cuv_11 = $request->CUV_11;
        $cuv_12 = $request->CUV_12;
        $cuv_13 = $request->CUV_13;
        $cuv_14 = $request->CUV_14;
        $cuv_15 = $request->CUV_15;
        $cuv_16 = $request->CUV_16;
        $cuv_17 = $request->CUV_17;
        $cuv_18 = $request->CUV_18;
        $cuv_19 = $request->CUV_19;
        $asv_0 = $request->ASV_0;
        $asv_1 = $request->ASV_1;
        $asv_2 = $request->ASV_2;
        $asv_3 = $request->ASV_3;
        $asv_4 = $request->ASV_4;
        $asv_5 = $request->ASV_5;
        $asv_6 = $request->ASV_6;
        $asv_7 = $request->ASV_7;
        $asv_8 = $request->ASV_8;
        $asv_9 = $request->ASV_9;
        $asv_10 = $request->ASV_10;
        $asv_11 = $request->ASV_11;
        $cuc_0 = $request->CUC_0;
        $cuc_1 = $request->CUC_1;
        $cuc_2 = $request->CUC_2;
        $cuc_3 = $request->CUC_3;
        $cuc_4 = $request->CUC_4;
        $cuc_5 = $request->CUC_5;
        $cuc_6 = $request->CUC_6;
        $cuc_7 = $request->CUC_7;
        $cuc_8 = $request->CUC_8;
        $cuc_9 = $request->CUC_9;
        $cuc_10 = $request->CUC_10;
        $cuc_11 = $request->CUC_11;
        $cuc_12 = $request->CUC_12;
        $cuc_13 = $request->CUC_13;
        $cuc_14 = $request->CUC_14;
        $cuc_15 = $request->CUC_15;
        $cuc_16 = $request->CUC_16;
        $cuc_17 = $request->CUC_17;
        $cuc_18 = $request->CUC_18;
        $cuc_19 = $request->CUC_19;
        $asc_0 = $request->ASC_0;
        $asc_1 = $request->ASC_1;
        $asc_2 = $request->ASC_2;
        $asc_3 = $request->ASC_3;
        $asc_4 = $request->ASC_4;
        $asc_5 = $request->ASC_5;
        $asc_6 = $request->ASC_6;
        $asc_7 = $request->ASC_7;
        $p_escs = $request->P_ESCS;
        $p_enmu = $request->P_ENMU;
        $p_ecc = $request->P_ECC;
        $p_eusu = $request->P_EUSU;
        $p_epas = $request->P_EPAS;
        
        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('p_nme','p_nmc','p_cif','p_dom','p_cdp','p_pob','p_prv','p_pais','p_tel','p_fax','p_mail','p_reg','p_urll','cuv_0','cuv_1','cuv_2'
            ,'cuv_3','cuv_4','cuv_5','cuv_6','cuv_7','cuv_8','cuv_9','cuv_10','cuv_11','cuv_12','cuv_13','cuv_14','cuv_15','cuv_16','cuv_17','cuv_18','cuv_19'
            ,'asv_0','asv_1','asv_2','asv_3','asv_4','asv_5','asv_6','asv_7','asv_8','asv_9','asv_10','asv_11','cuc_0','cuc_1','cuc_2'
            ,'cuc_3','cuc_4','cuc_5','cuc_6','cuc_7','cuc_8','cuc_9','cuc_10','cuc_11','cuc_12','cuc_13','cuc_14','cuc_15','cuc_16','cuc_17','cuc_18','cuc_19'
            ,'asc_0','asc_1','asc_2','asc_3','asc_4','asc_5','asc_6','asc_7','p_escs','p_enmu','p_ecc','p_eusu','p_epas');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }
        
        $datos = array('tabla' => 'parametros', 'ID' => $id, 'P_NME' => $p_nme, 'P_NMC' => $p_nmc, 'P_CIF' => $p_cif, 'P_DOM' => $p_dom, 'P_CDP' => $p_cdp, 'P_POB' => $p_pob, 'P_PRV' => $p_prv, 'P_PAIS' => $p_pais, 'P_TEL' => $p_tel, 'P_FAX' => $p_fax, 'P_MAIL' => $p_mail, 'P_REG' => $p_reg, 'P_URLL' => $p_urll,
            'CUV_0' => $cuv_0,'CUV_1' => $cuv_1,'CUV_2' => $cuv_2,'CUV_3' => $cuv_3,'CUV_4' => $cuv_4,'CUV_5' => $cuv_5,'CUV_6' => $cuv_6,'CUV_7' => $cuv_7,'CUV_8' => $cuv_8,'CUV_9' => $cuv_9,'CUV_10' => $cuv_10,'CUV_11' => $cuv_11,'CUV_12' => $cuv_12,'CUV_13' => $cuv_13,'CUV_14' => $cuv_14,'CUV_15' => $cuv_15,
            'CUV_16' => $cuv_16,'CUV_17' => $cuv_17,'CUV_18' => $cuv_18,'CUV_19' => $cuv_19, 'ASV_0' => $asv_0, 'ASV_1' => $asv_1, 'ASV_2' => $asv_2, 'ASV_3' => $asv_3, 'ASV_4' => $asv_4, 'ASV_5' => $asv_5, 'ASV_6' => $asv_6, 'ASV_7' => $asv_7, 'ASV_8' => $asv_8, 'ASV_9' => $asv_9, 'ASV_10' => $asv_10, 'ASV_11' => $asv_11,
            'CUC_0' => $cuc_0,'CUC_1' => $cuc_1,'CUC_2' => $cuc_2,'CUC_3' => $cuc_3,'CUC_4' => $cuc_4,'CUC_5' => $cuc_5,'CUC_6' => $cuc_6,'CUC_7' => $cuc_7,'CUC_8' => $cuc_8,'CUC_9' => $cuc_9,'CUC_10' => $cuc_10,'CUC_11' => $cuc_11,'CUC_12' => $cuc_12,'CUC_13' => $cuc_13,'CUC_14' => $cuc_14,'CUC_15' => $cuc_15,
            'CUC_16' => $cuc_16,'CUC_17' => $cuc_17,'CUC_18' => $cuc_18,'CUC_19' => $cuc_19, 'ASC_0' => $asc_0, 'ASC_1' => $asc_1, 'ASC_2' => $asc_2, 'ASC_3' => $asc_3, 'ASC_4' => $asc_4, 'ASC_5' => $asc_5, 'ASC_6' => $asc_6, 'ASC_7' => $asc_7,
            'P_ESCS' => $p_escs, 'P_ENMU' => $p_enmu, 'P_ECC' => $p_ecc, 'P_EUSU' => $p_eusu, 'P_EPAS' => $p_epas);
        //$datos = json_encode($datos, JSON_UNESCAPED_SLASHES);
        $datos = json_encode($datos);
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización parametros: " . $datos . "\n");
        }*/
        
        
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de parametros ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/
        
        //En caso de realizar la operación correctamente devuelve el registro en un object
        $res = json_decode($res);

        $tipo = gettype($res);
        if ($tipo === 'object') {
            $request->session()->put('accion', 'actualizar');
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Registro guardado satisfactoriamente.', 'success');
			$message = 'Registro guardado satisfactoriamente.';
			$request->session()->flash('message', $message);
            $res = (array) $res;
            foreach ($res as $clave => $valor) {                
                $tipo = gettype($valor); 
                if ($tipo === 'array'){
                    $res[$clave] = json_encode($valor);                    
                }
                if (in_array($clave, array('P_URLL'))) {
                    $res[$clave] = str_replace('\\/', '/', $valor);
                }
                /*if ($archivo = fopen($nombre_archivo, "a+")) {
                    fwrite($archivo, date("d m Y h:i:sa") . " CAMPO " . $clave . " TIPO " . $tipo . "\n");
                }*/
            }
            return redirect(session()->get('ruta_origen'))->withInput($res);
        } else {
            $request->session()->put('accion', 'actualizar');
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al guardar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al guardar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'))->withInput();
        }  
    }
}

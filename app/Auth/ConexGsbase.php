<?php

namespace App\Auth;

use App\Auth\gsbSocket;
use App\Auth\miConexionGsbase;

class ConexGsbase {
//	protected $ipgsbase;
//	protected $puertogsbase;
//	protected $gestgsbase;
//	protected $usuariogsbase;
//	protected $passgsbase;
//	protected $apligsbase;
//	protected $ejagsbase;
//	
//	function __construct(){
//
//		 $this->ipgsbase='amplya.selfip.com';
//                 //$this->ipgsbase='aycloud-red1910.cloudapp.net';
//		 $this->puertogsbase='8121';
//		 $this->gestgsbase='amplya';
//		 $this->usuariogsbase='__*webuser';
//		 $this->passgsbase=config('gsbase.password');
//		 $this->apligsbase='aycloud';
//		 $this->ejagsbase='test';
//	}
	
	/** Error de gsBase de la última llamada a request_gsBase que devolvió "-2" (vacío si no hubo). */
	public static $ultimoError = '';

	/**
	 * Primera parte del error de gsBase, sin la traza interna ("in module ... -> line ..."),
	 * para mostrarla al usuario. Ej.: "Error: a_insert|ws-web (('tilepeak', 'ay_cer', 'eja', 'delegaciones'),)".
	 */
	public static function resumenError(string $error): string {
		$lineas = [];
		foreach (preg_split('/\R/', trim($error)) as $linea) {
			$linea = trim($linea);
			if ($linea === '' || str_starts_with($linea, 'in module') || str_contains($linea, ' -> ')) {
				break;
			}
			$lineas[] = $linea;
		}
		return implode(' ', $lineas);
	}

	//Array indica si lo que recuperamos de gsbase es un array. 
	function request_gsBase($ventana,$accion,$argumentos,$array=FALSE){
		self::$ultimoError = '';
		
		// Creación del objeto Conexión
                //Ximo - $miconexion = new gsbSocket;
		// Abrimos la conexión al servidor gsBase
                //Ximo - $respu = $miconexion->Connect($this->ipgsbase, $this->puertogsbase);
            
		/*$nombre_archivo = config('app.log_app');
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, 'Respuesta de conexión con gsBase: '. $respu. "\n");
			}*/
                //$miconexion = miConexionGsbase::get_conexion_gsBase();
        $miconexion = miConexionGsbase::get_conexion_gsBase();		
        //dd($miconexion);
        if ($miconexion === null) { // Falló el Connect o el Logon: el motivo queda en miConexionGsbase::$ultimoError
            return "-1";
        }
        $respu=0;
		if ($respu != 0){
			/*$nombre_archivo = config('app.log_app');
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, 'Connect con gsBase: '. $respu. "\n");
			}*/
			return "-1";
		}
		// Hacemos la identificación en el servidor gsBase
                //Ximo - $respu = $miconexion->Logon($this->gestgsbase,$this->usuariogsbase,$this->passgsbase,$this->apligsbase,$this->ejagsbase,"","");
		if ($respu != 0){
			$miconexion->Disconnect();
			/*$nombre_archivo = config('app.log_app');
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, 'Logon con gsBase: '. $respu. "\n");
			}*/
			return "-1";
		}
		
		/*$nombre_archivo = config('app.log_app');
		if($archivo = fopen($nombre_archivo, "a+")){
			fwrite($archivo, "Después de hacer el logon contra gsBase \n");
		}*/
        //dd($accion . $ventana . $argumentos);

		$respu = $miconexion->rgsb($accion,$ventana,$argumentos);
		$nombre_archivo = config('app.log_app');
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, 'Respuesta gsBase: '. $respu. "\n");
		}
		//echo "<li> RESPUESTA OBTENIDA";
		//var_dump($respu);
                
                //Ximo -  $miconexion->Disconnect();
		//TRATAMOS LA CODIFICACION
                #MC - 14/07/2017 - Cambiamos esta línea para codificar caracteres unicode a utf8
		//$respu=utf8_decode($respu);//por las enyes
                $respu=mb_convert_encoding((string) $respu, 'UTF-8', 'ISO-8859-1');
                //Si se cierra la sesión, cerramos la conexión con gsBase
                //$miconexion->Disconnect();
                //dd(miConexionGsbase::$instancias);
		//echo "<li> RESPUESTA ES: ".$respu."<br>";
		/*
		if($array && $respu!='ko'){
			$respu = str_replace('"', '', $respu);
		    $respu = str_replace('\'', '"', $respu);
		    $respu = str_replace(', ', ',', $respu);
			$respu = json_decode($respu);

		}
		*/
		if ($respu=="") {
			// gsBase deja el motivo detrás del separador; rgsb lo guarda en LastErrorMsg (en ISO-8859-1)
			self::$ultimoError = mb_convert_encoding((string) $miconexion->GetLastErrorStr(), 'UTF-8', 'ISO-8859-1');
			return "-2";
		}
		return $respu;

	}
	

	//Mc - 18/10/2024 - Peticiones al servidor de amplya
	//Array indica si lo que recuperamos de gsbase es un array. 
	function request_gsBase_amplya($ventana,$accion,$argumentos,$array=FALSE){
	
		// Creación del objeto Conexión
				//Ximo - $miconexion = new gsbSocket;
		// Abrimos la conexión al servidor gsBase
				//Ximo - $respu = $miconexion->Connect($this->ipgsbase, $this->puertogsbase);
			
		/*$nombre_archivo = config('app.log_app');
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, 'Respuesta de conexión con gsBase: '. $respu. "\n");
			}*/
				//$miconexion = miConexionGsbase::get_conexion_gsBase();
		$miconexion = miConexionGsbase::get_conexion_gsBase();
		//dd($miconexion);
		if ($miconexion === null) { // Falló el Connect o el Logon: el motivo queda en miConexionGsbase::$ultimoError
			return "-1";
		}
		$respu=0;
		if ($respu != 0){
			/*$nombre_archivo = config('app.log_app');
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, 'Connect con gsBase: '. $respu. "\n");
			}*/
			return "-1";
		}
		// Hacemos la identificación en el servidor gsBase
				//Ximo - $respu = $miconexion->Logon($this->gestgsbase,$this->usuariogsbase,$this->passgsbase,$this->apligsbase,$this->ejagsbase,"","");
		if ($respu != 0){
			$miconexion->Disconnect();
			/*$nombre_archivo = config('app.log_app');
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, 'Logon con gsBase: '. $respu. "\n");
			}*/
			return "-1";
		}
		
		/*$nombre_archivo = config('app.log_app');
		if($archivo = fopen($nombre_archivo, "a+")){
			fwrite($archivo, "Después de hacer el logon contra gsBase \n");
		}*/
		//dd($accion . $ventana . $argumentos);

		$respu = $miconexion->rgsb($accion,$ventana,$argumentos);
		/*$nombre_archivo = config('app.log_app');
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, 'Respuesta gsBase: '. $respu. "\n");
		}*/
		//echo "<li> RESPUESTA OBTENIDA";
		//var_dump($respu);
				
				//Ximo -  $miconexion->Disconnect();
		//TRATAMOS LA CODIFICACION
				#MC - 14/07/2017 - Cambiamos esta línea para codificar caracteres unicode a utf8
		//$respu=utf8_decode($respu);//por las enyes
				$respu=mb_convert_encoding((string) $respu, 'UTF-8', 'ISO-8859-1');
				//Si se cierra la sesión, cerramos la conexión con gsBase
				//$miconexion->Disconnect();
				//dd(miConexionGsbase::$instancias);
		//echo "<li> RESPUESTA ES: ".$respu."<br>";
		/*
		if($array && $respu!='ko'){
			$respu = str_replace('"', '', $respu);
			$respu = str_replace('\'', '"', $respu);
			$respu = str_replace(', ', ',', $respu);
			$respu = json_decode($respu);

		}
		*/
		if ($respu=="") {
			return "-2";
		}
		return $respu;

	}

	
}
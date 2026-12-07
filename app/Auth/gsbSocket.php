<?php

namespace App\Auth;

class gsbSocket{

	public $socket;
	public $LastErrorMsg;
	public $Estado;
	public $SEP;

	//
	// Constructor
	//
	public function __construct(){
		$this->Estado=0;
		$this->SEP = chr(2);	//Caracter usado para separación
		$this->LastErrorMsg="";
	}

	//
	// Obtener mensaje del error ocurrido
	//
	function GetLastErrorStr(){
		return $this->LastErrorMsg;
	}

	//
	// Abrir la  conexión con el servidor gsBase
	//
	function Connect($ip,$port){
		$this->LastErrorMsg = "";

		if($this->Estado != 0){
			$this->Disconnect();
			$this->LastErrorMsg = "Error: La conexión no estaba cerrada!";
			return -1;
		}

		$errno="";
		$errstr="";
		// @: Laravel convierte el warning de fsockopen en excepción (error 500);
		// el fallo se gestiona abajo devolviendo -1.
		$socket = @fsockopen($ip,$port,$errno,$errstr,10);
		if (!$socket){
			$this->LastErrorMsg = "No se pudo conectar. Error: ". $errno ." ". $errstr;
			return -1;
		}

		$welcome="";
		while (true){
			$c = fgets($socket,2);
			if ($c === false) { // el servidor cerró sin saludo: evitar bucle infinito
				fclose($socket);
				$this->LastErrorMsg = "No se pudo conectar. El servidor gsBase no envió el saludo.";
				return -1;
			}
			$welcome .= $c;
			if (chr(1).chr(2) == substr($welcome,-2)) break;
		}

		$this->socket = $socket;
		$this->Estado = 1;
		return 0;

	}

	//
	// Cerrar la conexión con el Servidor gsBase
	//
	function Disconnect(){
		$this->LastErrorMsg="";

		try{
			if (is_resource($this->socket)) {
				fclose($this->socket);
			}
		}
		catch(\Throwable $ex){
			$this->LastErrorMsg="Error al Desconectar: " . $ex->getMessage();
			return -1;
		}

		$this->Estado=0;	 //Desconectado
		return 0;
	}

	//
	// Identificarse en el sistema
	//
	function Logon($EmpGes, $User, $Pass, $Aplic, $Ejer, $Pw_Aplic, $Pw_Ejer){
		$gsbCommand = "p_logon";
		$argum = $EmpGes.",".$User.",".$Pass.",".$Aplic.",".$Ejer.",".$Pw_Aplic.",".$Pw_Ejer;

		$respu="";
		if ($this->Envia($gsbCommand,$argum,$respu) != 0){
			/*
			$nombre_archivo = config('app.log_app');
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, 'LOGON: '. $respu. " Argumentos: ".$argum."\n");
			}
			*/
			$this->LastErrorMsg = "No se pudo realizar el Logon: " . $this->LastErrorMsg;
			return -1;
		}
		/*else {
			$nombre_archivo = config('app.log_app');
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, 'RESPUESTA LOGON: '. $respu." Argumentos: ".$argum. "\n");
			}
		}*/

		if ($respu == ""){
			return -1;
		}

		//$spl = split($this->SEP, $respu);
		//$spl = explode($this->SEP, $respu); //MC - Lo comentamos no funciona
		$spl = explode(chr(2), $respu); //MC - Lo cambiamos por this->sep
		if ($spl[0] != "Ok"){
			$this->LastErrorMsg = "No se pudo realizar el Logon: ".($spl[1] ?? '');
			return -1;
		}

		return 0;
	}

	//
	// Ejecutar una acción de servidor en gsBase
	//
	function rgsb($accion, $ventana, $argum){
		$respu="";
		$gsbCommand = $accion . "|" . $ventana;

		if ($this->Envia($gsbCommand,$argum,$respu) != 0){
			return "";
		}

		//$spl = split($this->SEP, $respu);
		//$spl = explode($this->SEP, $respu); //MC - Lo comentamos
		$spl = explode(chr(2), $respu); //MC - Lo cambiamos por chr(2)
		if (count($spl)>=2){ //MC - 20/09/2024 - Lo hacemos sólo si el array tiene la posición 1
			if ($spl[1] != ""){
				$this->LastErrorMsg = $spl[1];
				return "";
			}
		} else {
			return "";
		}

		return $spl[0];
	}

	//
	// Comunicación con el servidor
	//
	function Envia($accion,$arg,&$respu){
		//$command = $accion . this->SEP . $arg; //MC - Con esto no funciona
		$command = $accion . chr(2) . $arg;
		$this->LastErrorMsg="";
		$this->Estado = 3;

		$lenx = dechex(strlen($command));

		while (strlen($lenx)<6) $lenx = "0".$lenx;
		$command = $lenx . $command;

		if (!is_resource($this->socket)) { // Connect falló: no hay socket
			$this->LastErrorMsg = "No hay conexión con gsBase.";
			return -1;
		}
		fputs($this->socket,$command);

		$chlen = fgets($this->socket, 7);

		$len = hexdec($chlen);
		$max = 36000; # Antes 1024

		$respu = "";
		$cont = 0;

		while (true){
			if ($len<1) break;
			if ($len<$max) $max=$len;
			$data= fgets($this->socket, $max+1);
			$respu .= $data;
			$len = $len - strlen($data);
			if ($cont>1000) break; //Para no entrar en bucle infinito
			$cont+=1;
		}

		$nombre_archivo = config('app.log_app');
		if($archivo = fopen($nombre_archivo, "a+")){
			//fwrite($archivo, "ENVIA - ARGUMENTO es: ". $arg."\n");
			fwrite($archivo, "ENVIA - RESPU es: ". $respu."\n");
		}

		return 0;
	}

}

<?php

class gsbSocket{

	var $socket;
	var $LastErrorMsg;
	var $Estado;
	var $SEP;
	
	//
	// Constructor
	//
	function gsbSocket(){
		$this->Estado=0;
		$this->SEP = chr(2);	//Caracter usado para separación
		$this->LastErrorMsg="";
		
		return 0;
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
		$socket = fsockopen($ip,$port,$errno,$errstr);
		if (!$socket){
			$this->LastErrorMsg = "No se pudo conectar. Error: ". $errno ." ". $errstr;
			return -1;
		}
		
		$welcome="";
		while (true){
			$c = fgets($socket,2);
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
			fclose($this->socket);
		}
		catch(Exception $ex){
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
			$this->LastErrorMsg = "No se pudo realizar el Logon: "+$spl[1];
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
		if ($spl[1] != ""){
			$this->LastErrorMsg = $spl[1];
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
		
		/*
		$nombre_archivo = config('app.log_app');
		if($archivo = fopen($nombre_archivo, "a+")){
			$a="-".$command.'-';
			fwrite($archivo, "ENVIA - LOGON - Inicialmente Command es: ". $a."\n");
		}
		*/
		
		/*
		$lon=strlen($command);
	
		if($archivo = fopen($nombre_archivo, "a+")){
			fwrite($archivo, "ENVIA - LOGON - Strlen Command es: ". $lon."\n");
		}
		*/

		/*
		$pos_i=0;
		for ($i=0;$i<$lon;$i++){
			$carac=substr("$command",$i,1);
			if($archivo = fopen($nombre_archivo, "a+")){
				fwrite($archivo, "CARACTER Command es: ".$carac." I ES: ".$i."\n");
			}
			
		}
		*/
		
		$lenx = dechex(strlen($command));
		
		/*
		if($archivo = fopen($nombre_archivo, "a+")){
			fwrite($archivo, "ENVIA - LOGON - lenx Command es: ". $lenx."\n");
		}
		*/
		
		while (strlen($lenx)<6) $lenx = "0".$lenx;
		$command = $lenx . $command;
		
		/*
		$nombre_archivo = config('app.log_app');
		if($archivo = fopen($nombre_archivo, "a+")){
			fwrite($archivo, "ENVIA - LOGON - Command es: ". $command."\n");
		}
		*/
		
		fputs($this->socket,$command);
		
		$chlen = fgets($this->socket, 7);
		/*
		$nombre_archivo = config('app.log_app');
		if($archivo = fopen($nombre_archivo, "a+")){
			fwrite($archivo, 'EN ENVIA, chlen ES: '.$chlen. "\n");
		}
		*/
		
		$len = hexdec($chlen);
		$max = 1024;
			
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
		/*
		$nombre_archivo = config('app.log_app');
		if($archivo = fopen($nombre_archivo, "a+")){
			fwrite($archivo, "ENVIA - RESPU es: ". $respu."\n");
		}
		*/
		return 0;
	}
	
}
<?php

include 'gsbSocket.php';

class ConexGsbase {

    protected $ipgsbase;
    protected $puertogsbase;
    protected $gestgsbase;
    protected $usuariogsbase;
    protected $passgsbase;
    protected $apligsbase;
    protected $ejagsbase;

    function __construct() {

        $this->ipgsbase = 'amplya.selfip.com';
        //$this->ipgsbase='aycloud-red1910.cloudapp.net';
        $this->puertogsbase = '8121';
        $this->gestgsbase = 'amplya';
        $this->usuariogsbase = '__*webuser';
        $this->passgsbase = 'j39199x';
        $this->apligsbase = 'aycloud';
        $this->ejagsbase = 'test';
    }

    //Array indica si lo que recuperamos de gsbase es un array. 
    function request_gsBase($ventana, $accion, $argumentos, $array = FALSE) {

        // Creaci�n del objeto Conexi�n
        $miconexion = new gsbSocket;
        // Abrimos la conexi�n al servidor gsBase
        $respu = $miconexion->Connect($this->ipgsbase, $this->puertogsbase);
        /*$nombre_archivo = 'app.log_app';
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, 'Respuesta de conexi�n con gsBase: ' . $respu . "\n");
        }*/
        if ($respu != 0) {
            /*$nombre_archivo = 'app.log_app';
            if ($archivo = fopen($nombre_archivo, "a+")) {
                fwrite($archivo, 'Connect con gsBase: ' . $respu . "\n");
            }*/
            return "-1";
        }
        // Hacemos la identificaci�n en el servidor gsBase
        $respu = $miconexion->Logon($this->gestgsbase, $this->usuariogsbase, $this->passgsbase, $this->apligsbase, $this->ejagsbase, "", "");
        if ($respu != 0) {
            $miconexion->Disconnect();
            /*$nombre_archivo = 'app.log_app';
            if ($archivo = fopen($nombre_archivo, "a+")) {
                fwrite($archivo, 'Logon con gsBase: ' . $respu . "\n");
            }*/
            return "-1";
        }

        /*$nombre_archivo = 'app.log_app';
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Despu�s de hacer el logon contra gsBase \n");
        }*/

        $respu = $miconexion->rgsb($accion, $ventana, $argumentos);
        /*$nombre_archivo = 'app.log_app';
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, 'Respuesta gsBase: ' . $respu . "\n");
        }*/

        //echo "<li> RESPUESTA OBTENIDA";
        //var_dump($respu);
        $miconexion->Disconnect();
        //TRATAMOS LA CODIFICACION
        $respu = utf8_decode($respu); //por las enyes
        //echo "<li> RESPUESTA ES: ".$respu."<br>";
        /*
          if($array && $respu!='ko'){
          $respu = str_replace('"', '', $respu);
          $respu = str_replace('\'', '"', $respu);
          $respu = str_replace(', ', ',', $respu);
          $respu = json_decode($respu);

          }
         */
        //
        if ($respu == "") {
            return "-2";
        }
        return $respu;
    }

}
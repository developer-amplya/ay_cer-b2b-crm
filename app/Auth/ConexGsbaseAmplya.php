<?php

namespace App\Auth;

use App\Auth\gsbSocket;

class ConexGsbaseAmplya
{
    protected $ipgsbase;
    protected $puertogsbase;
    protected $gestgsbase;
    protected $usuariogsbase;
    protected $passgsbase;
    protected $apligsbase;
    protected $ejagsbase;

    function __construct()
    {
        $acceso = config('gsbase.acceso');
        $this->ipgsbase = $acceso['host'];
        $this->puertogsbase = $acceso['port'];
        $this->gestgsbase = $acceso['gestora'];
        $this->usuariogsbase = config('gsbase.user');
        $this->passgsbase = (string) config('gsbase.password');
        $this->apligsbase = $acceso['app'];
        $this->ejagsbase = $acceso['ejercicio'];      
    }

    //Array indica si lo que recuperamos de gsbase es un array.
    function request_gsBase_amplya($ventana, $accion, $argumentos, $array = FALSE)
    {

        // Creación del objeto Conexión
        $miconexion = new gsbSocket;
        // Abrimos la conexión al servidor gsBase

        $respu = $miconexion->Connect($this->ipgsbase, $this->puertogsbase);
        if ($respu != 0) {
            return "-1";
        }
        // Hacemos la identificación en el servidor gsBase
        $respu = $miconexion->Logon($this->gestgsbase, $this->usuariogsbase, $this->passgsbase, $this->apligsbase, $this->ejagsbase, "", "");
        if ($respu != 0) {
            $miconexion->Disconnect();
            return "-1";
        }
        //dd($accion,$ventana,$argumentos);
        $respu = $miconexion->rgsb($accion, $ventana, $argumentos);        
        //echo "<li> RESPUESTA OBTENIDA";
        //dd($respu);
        $miconexion->Disconnect();
        //TRATAMOS LA CODIFICACION
        $respu = mb_convert_encoding((string) $respu, 'ISO-8859-1', 'UTF-8');//por las enyes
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
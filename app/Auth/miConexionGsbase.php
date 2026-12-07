<?php

namespace App\Auth;

use App\Auth\gsbSocket;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class miConexionGsbase {
    
    protected static $ipgsbase;
    protected static $puertogsbase;
    protected static $gestgsbase;
    protected static $usuariogsbase;
    protected static $passgsbase;
    protected static $apligsbase;
    protected static $ejagsbase;
    public static $miconexionGsbase0;               // Conexión gsBase
    public static $miconexionGsBase0_count_jobs;    // Número de trabajos asignados: de mommento no sabemos cuándo pueden terminar. Podría avisar la clase que lo llama.
    public static $miconexionGsBase0_time_jobs;     // Ultima hora en la que se llamó a la conexión. Lo usaremos para cerrar conexiónes y reiniciar contadores.
    protected static $miconexionGsbase1;
    protected static $miconexionGsBase1_count_jobs;
    protected static $miconexionGsBase1_time_jobs;
    protected static $miconexionGsbase2;
    protected static $miconexionGsBase2_count_jobs;
    protected static $miconexionGsBase2_time_jobs;
    protected static $miconexionGsbase3;
    protected static $miconexionGsBase3_count_jobs;
    protected static $miconexionGsBase3_time_jobs;
    
    public function __construct() {
        
    }
    
    static function set_parametros_servidor_gsBase() {
        
        //MC - 27/09/2024 - Cuando entra para hacer login, tenemos todos los datos en sesión, después ya no
        //Hemos dejado el parámetro en el usuario, así lo tenemos disponible
        $user = Auth::user();
        if (!$user){
            $nombre_archivo = config('app.log_app');
            if($archivo = fopen($nombre_archivo, 'a+')){
                fwrite($archivo, 'miConexionGsbase set_parametros_servidor_gsBase --- ENTRA POR AKI \n');
            }
            $gestora = $_SESSION['gestora'];
            $app = $_SESSION['app'];
            $url = $_SESSION['url'];
            $puerto = $_SESSION['puerto'];
            $ejercicio = $_SESSION['ejercicio'];
        } else {
            $gestora = $user->gestora;
            $app = $user->app;
            $url = $user->url;
            $puerto = $user->puerto;
            $ejercicio = $user->ejercicio;
            
            $nombre_archivo = config('app.log_app');
            if($archivo = fopen($nombre_archivo, 'a+')){
                fwrite($archivo, 'ENTRA AKI '.serialize($user).' \n');
            }
            
        }
    
        self::$ipgsbase = $url;
        self::$puertogsbase = $puerto;
        self::$gestgsbase = $gestora;
        self::$usuariogsbase = config('gsbase.user');
        self::$passgsbase = (string) config('gsbase.password');
        self::$apligsbase = $app;
        self::$ejagsbase = $ejercicio;        


    }
    public static function get_conexion_gsBase() {
        // Vamos a considerar 4 usuarios a la vez en gsBase
       // self = new miConexionGsbase(); // Has probado ha usar self ? Debemos intentar no instanciar la clase con NEW 
               
        if (is_null(self::$ipgsbase)) {
            self::set_parametros_servidor_gsBase();            
        }

        if(is_null(self::$miconexionGsBase0_count_jobs)){
            self::$miconexionGsBase0_count_jobs = 0;
        }
        if(is_null(self::$miconexionGsBase1_count_jobs)){
            self::$miconexionGsBase1_count_jobs = 0;
        }
        if(is_null(self::$miconexionGsBase2_count_jobs)){
            self::$miconexionGsBase2_count_jobs = 0;
        }
        if(is_null(self::$miconexionGsBase3_count_jobs)){
            self::$miconexionGsBase3_count_jobs = 0;
        }

        
        if (is_null(self::$miconexionGsbase0)) {
            self::$miconexionGsbase0 = new gsbSocket;
            // Abrimos una única conexión reutilizable por petición PHP para evitar agotar licencias de gsBase
            $respu = self::$miconexionGsbase0->Connect(self::$ipgsbase, self::$puertogsbase);
            $respu = self::$miconexionGsbase0->Logon(self::$gestgsbase, self::$usuariogsbase, self::$passgsbase, self::$apligsbase, self::$ejagsbase, "", "");
            self::$miconexionGsBase0_count_jobs += 2;
            self::$miconexionGsBase0_time_jobs = date("Y-m-d H:i:s");
            return self::$miconexionGsbase0;
        }

        self::$miconexionGsBase0_count_jobs++;
        self::$miconexionGsBase0_time_jobs = date("Y-m-d H:i:s");
        return self::$miconexionGsbase0;
    }



}

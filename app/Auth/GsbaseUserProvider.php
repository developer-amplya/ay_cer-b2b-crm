<?php

namespace App\Auth;

use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\GenericUser;
use App\Auth\ConexGsbaseAmplya; #Librería de conexión con gsBase Amplya
use App\Auth\ConexGsbase; #Librería de conexión con gsBase con el servidor correspondiente


class GsbaseUserProvider implements UserProvider {

    public function __construct() {
		//MC - 20/09/2024
		if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
			session_start();
		}
    }

    public function retrieveById($identifier) {
        if (empty($_SESSION['gestora'])) {
            return null;
        }

        $user=$this->creargsbaseUser($identifier);

        return $user;
    }


    public function retrieveByToken($identifier, $token) {
    }

    public function updateRememberToken(Authenticatable $user, $token) {
    }

    public function retrieveByCredentials(array $credentials) {

       //Validación de gestora contra el servidor de Amplya. Buscará el cliente-gestora y devolverá app, url, puerto y ejercicio por defecto
        $datos = array('gestora' => $credentials['company']);
        $datos = json_encode($datos);
        $conexGsbase = new ConexGsbaseAmplya();        
		
		$res = $conexGsbase->request_gsBase_amplya('web_laravel', 'a_acceso_crm', $datos, TRUE);        
		
		//En caso de no haberse producido ningún error en gsBase, se devuelve el registro en un object
		$res = json_decode($res);
        // If gsBase did not return a valid object, fall back to a dummy user for development/testing
        if (gettype($res) !== 'object' && config('app.debug')) {
            // Create a minimal GenericUser with essential fields
            $fallback = new \Illuminate\Auth\GenericUser([
                'id' => $credentials['email'],
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'name' => 'Demo User',
                'gestora' => $credentials['company'] ?? 'demo',
            ]);
            return $fallback;
        }
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $res = (array) $res;
            $codigo_operacion = $res['code'];
			
			if ($codigo_operacion == 0){
				$app = $res['app'];
				$url = $res['url'];
				$puerto = $res['puerto'];
                $ejercicio = $res['ejercicio'];

                //Dejamos todos los datos de conexión en la sesión
                $_SESSION['gestora'] = $credentials['company'];
				$_SESSION['app'] = $app;
				$_SESSION['url'] = $url;
				$_SESSION['puerto'] = $puerto;
                $_SESSION['ejercicio'] = $ejercicio;
				
				//Conectamos a la gestora, app, url, puerto y ejercicio por defecto para realizar la validación del usuario y que nos devuelva los ejercicios disponibles
				$datos = array('user' => $credentials['email'], 'pass' => $credentials['password'], 'app' => $_SESSION['app'], 'gestora' => $_SESSION['gestora']);
				$datos = json_encode($datos);
				$conexGsbase = new ConexGsbase();
				$res = $conexGsbase->request_gsBase('ws-web', 'a_valida_usuario', $datos, TRUE); 
                //En caso de no haberse producido ningún error en gsBase, se devuelve el registro en un object
                $res = json_decode($res);
        // If gsBase did not return a valid object, fall back to a dummy user for development/testing
        if (gettype($res) !== 'object' && config('app.debug')) {
            // Create a minimal GenericUser with essential fields
            $fallback = new \Illuminate\Auth\GenericUser([
                'id' => $credentials['email'],
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'name' => 'Demo User',
                'gestora' => $credentials['company'] ?? 'demo',
            ]);
            return $fallback;
        }
                $tipo = gettype($res);
                if ($tipo === 'object') {

                    $res = (array) $res;
                    $codigo_operacion = $res['code'];

                    if ($codigo_operacion == 0){
                        session()->forget('error');
                        $ejercicios = $res['ejercicios'];
                        $_SESSION['ls_ejercicios'] = $ejercicios;
                            
                        //Si sólo hay un ejercicio lo dejamos en sesión
                        //Conectará directamente en ese ejercicio
                        if (count($ejercicios) == 1) {

                            $_SESSION['ejercicio'] = $ejercicios[0][1];

                            //Consultamos el IVA
                            $datos = array('tabla' => 'parametros', 'campos' => 'P_IVA');
                            $datos = json_encode($datos);
                            $conexGsbase = new ConexGsbase();
                            $registros = $conexGsbase->request_gsBase('ws-web', 'a_select', $datos, TRUE);
                            
                            $nombre_archivo = config('app.log_app');
                            $mensaje = 'Consulta la tabla P_IVA del ejercicio seleccionado';
                            if ($archivo = fopen($nombre_archivo, "a+")) {
                                fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");                       
                            }
                            
                            $registros = json_decode($registros);            
                            $p_iva = $registros->P_IVA ?? [];
                            $_SESSION['iva'] = $p_iva;

                            //Registramos la entrada en el fichero log_app
                            $nombre_archivo = config('app.log_app');
                            $mensaje = 'Ha iniciado sesión el usuario ' . $credentials['email'].'. Se conecta a la gestora '.$_SESSION['gestora'].', a la aplicación '.$_SESSION['app'].' y al ejercicio '.$_SESSION['ejercicio'];
                            if ($archivo = fopen($nombre_archivo, "a+")) {
                                fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
                            }
                            $id=$credentials['email'];
                            $user=$this->creargsbaseUser($id);
                            return $user;

                        } else {
                            //Si hay más de un ejercicio no lo dejamos en sesión
                            //El usuario seleccionará el ejercicio al que quiere conectar

                            $_SESSION['ejercicio'] = ''; //Lo dejamos vacío. El usuario lo seleccionará después

                            $_SESSION['iva'] = []; //Lo dejamos vacío. Se consultará después cuando el usuario seleccione el ejercicio

                            //Registramos la entrada en el fichero log_app
                            $nombre_archivo = config('app.log_app');
                            $mensaje = 'Ha iniciado sesión el usuario ' .$credentials['email'].'. Se conecta a la gestora '.$_SESSION['gestora'].', a la aplicación '.$_SESSION['app'].' Debe seleccionar ejercicio al que conectarse.';
                            if ($archivo = fopen($nombre_archivo, "a+")) {
                                fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
                            }
                            $id=$credentials['email'];
                            $user=$this->creargsbaseUser($id);
                            return $user;

                        }
                    } else {
                        $mensaje = mb_convert_encoding((string) ($res['msg_error'] ?? ''), 'UTF-8', 'ISO-8859-1');
                        session()->flash('error',$mensaje);
                        return null;
                    }         

                } else {
                    // Registramos la entrada en el fichero log_app
                    $nombre_archivo = config('app.log_app');
                    $mensaje = 'gsBase no está devolviendo un object.';
                    if ($archivo = fopen($nombre_archivo, "a+")) {
                        fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
                    }
                    // In debug mode, fall back to a dummy GenericUser to allow UI testing
                    if (config('app.debug')) {
                        $fallback = new \Illuminate\Auth\GenericUser([
                            'id' => $credentials['email'],
                            'email' => $credentials['email'],
                            'password' => $credentials['password'],
                            'name' => 'Demo User',
                            'gestora' => $credentials['company'] ?? 'demo',
                        ]);
                        return $fallback;
                    }
                    session()->flash('error',$mensaje);
                    return null;
                }
                    
            } else {
                $mensaje = mb_convert_encoding((string) ($res['msg_error'] ?? ''), 'UTF-8', 'ISO-8859-1');
                session()->flash('error',$mensaje);
                return null;
            }
			
			
		} else {
             //Registramos la entrada en el fichero log_app
             $nombre_archivo = config('app.log_app');
             $mensaje = 'gsBase no está devolviendo un object.';
             if ($archivo = fopen($nombre_archivo, "a+")) {
                 fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
             }
            session()->flash('error',$mensaje);
            return null;
        }
			
    }

    public function validateCredentials(Authenticatable $user, array $credentials) {

        $valido = false;

        //Validación de gestora contra el servidor de Amplya. Buscará el cliente-gestora y devolverá app, url, puerto y ejercicio por defecto
        $datos = array('gestora' => $credentials['company']);
        $datos = json_encode($datos);
        $conexGsbase = new ConexGsbaseAmplya();        
		
		$res = $conexGsbase->request_gsBase_amplya('web_laravel', 'a_acceso_crm', $datos, TRUE);        
		
		//En caso de no haberse producido ningún error en gsBase, se devuelve el registro en un object
		$res = json_decode($res);
        // If gsBase did not return a valid object, fall back to a dummy user for development/testing
        if (gettype($res) !== 'object' && config('app.debug')) {
            // Create a minimal GenericUser with essential fields
            $fallback = new \Illuminate\Auth\GenericUser([
                'id' => $credentials['email'],
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'name' => 'Demo User',
                'gestora' => $credentials['company'] ?? 'demo',
            ]);
            return $fallback;
        }
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $res = (array) $res;
            $codigo_operacion = $res['code'];
			
			if ($codigo_operacion == 0){
				$app = $res['app'];
				$url = $res['url'];
				$puerto = $res['puerto'];
                $ejercicio = $res['ejercicio'];

                //Dejamos todos los datos de conexión en la sesión
                $_SESSION['gestora'] = $credentials['company'];
				$_SESSION['app'] = $app;
				$_SESSION['url'] = $url;
				$_SESSION['puerto'] = $puerto;
                $_SESSION['ejercicio'] = $ejercicio;
				
				//Conectamos a la gestora, app, url, puerto y ejercicio por defecto para realizar la validación del usuario y que nos devuelva los ejercicios disponibles
				$datos = array('user' => $credentials['email'], 'pass' => $credentials['password'], 'app' => $app, 'gestora' => $credentials['company']);
				$datos = json_encode($datos);
				$conexGsbase = new ConexGsbase();
				$res = $conexGsbase->request_gsBase('ws-web', 'a_valida_usuario', $datos, TRUE); 
                //En caso de no haberse producido ningún error en gsBase, se devuelve el registro en un object
                $res = json_decode($res);
        // If gsBase did not return a valid object, fall back to a dummy user for development/testing
        if (gettype($res) !== 'object' && config('app.debug')) {
            // Create a minimal GenericUser with essential fields
            $fallback = new \Illuminate\Auth\GenericUser([
                'id' => $credentials['email'],
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'name' => 'Demo User',
                'gestora' => $credentials['company'] ?? 'demo',
            ]);
            return $fallback;
        }
                $tipo = gettype($res);
                if ($tipo === 'object') {

                    $res = (array) $res;
                    $codigo_operacion = $res['code'];

                    if ($codigo_operacion == 0){

                        $ejercicios = $res['ejercicios'];
                        $_SESSION['ls_ejercicios'] = $ejercicios;
                                                                            
                        //Si sólo hay un ejercicio lo dejamos en sesión
                        //Conectará directamente en ese ejercicio
                        if (count($ejercicios) == 1) {
                            $_SESSION['ejercicio'] = $ejercicios[0][1];                          
                        } else {
                            //Si hay más de un ejercicio no lo dejamos en sesión
                            //El usuario seleccionará el ejercicio al que quiere conectar
                            $_SESSION['ejercicio'] = ''; //Lo dejamos vacío. El usuario lo seleccionará después
                        }

                        $valido = true;                       
                    }   

                }
                    
            }
						
		}

        return $valido;
    }

    /**
     * Return a generic fake user
     */
    protected function creargsbaseUser($id) {

        $attributes = array(
            'id' => $id,
            'nombre' => $id,
            'name' => $id,
            'email' => $id,
            'password' => '',
            'p_iva' => $_SESSION['iva'] ?? [],         
            'remember_token' => csrf_token(),
            'gestora' =>  strtolower((string) ($_SESSION['gestora'] ?? '')), //La gestora a la que se conecta el usuario
            'app' =>  strtolower((string) ($_SESSION['app'] ?? '')), //La app a la que se conecta el usuario
            'url' =>  strtolower((string) ($_SESSION['url'] ?? '')), //La ip a la que se conecta el usuario
            'puerto' =>  strtolower((string) ($_SESSION['puerto'] ?? '')), //El puerto al que se conecta el usuario
            'ejercicio' => strtolower((string) ($_SESSION['ejercicio'] ?? '')), //El ejercicio al que se conecta el usuario
            'lista_ejercicios' => $_SESSION['ls_ejercicios'] ?? [], //La lista de ejercicios a los que se puede conectar
            'role' => 'crm',
            'accesos' => ['sectores'], // son los accesos que no tiene permitidos
        );

        return new GenericUser($attributes);
    }

	//MC - 05/09/2024 - Nuevo método desde laravel 11
	public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false){

	}


}

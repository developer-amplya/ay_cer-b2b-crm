<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class gestiondocumentosController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    public function verDocumento($entidad, $nombre_archivo) {
        if (("$entidad" != "") && ("$nombre_archivo" != "")) {
            //Construimos la ruta del archivo
            $fichero = base_path() . '/storage/app/documental/eja/' . $entidad . '/' . $nombre_archivo;
            if (file_exists($fichero)) {
                //Se abre el fichero
                return response()->file($fichero);
            } else {
                return 'El fichero no está disponible en estos momentos.';
            }
        }
    }

}

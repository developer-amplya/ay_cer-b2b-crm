<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class proyectosController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Muestra la portada de la sección Proyectos con acceso a sus módulos.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/proyectos');
        return view('layouts.proyectos');
    }
}

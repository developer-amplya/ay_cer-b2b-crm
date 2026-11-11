<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class mapawebController extends Controller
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
        //$request->session()->put('ruta_origen', '/almacenes');
        return view('layouts.mapa_web');
    }
}

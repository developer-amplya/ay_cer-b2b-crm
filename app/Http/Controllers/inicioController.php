<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase
use App\Services\B2bDatos;
use App\Services\ClienteActivo;
use App\Services\DashboardDatos;
use Carbon\Carbon;

class inicioController extends Controller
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
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //MC - 15/11/2024 - Si hay más de un ejercicio, mostraremos al usuario la lista de ejercicios para que seleccione a cuál quiere conectar
        $user = Auth::user();
        $ejercicio = Auth::user()->ejercicio;
        if ($ejercicio == ''){
            //Llamamos a la vista encargada de seleccionar el ejercicio
            return view('auth.select_bd');
        }

        //return view('home');
        return view('layouts.inicio'); //Página de inicio para el usuario autenticado
    }

    /**
     * Datos del panel de inicio (AJAX): ?desde=dd/mm/aaaa&hasta=dd/mm/aaaa; si faltan o no se leen, el mes actual.
     */
    public function datos(Request $request, DashboardDatos $panel, ClienteActivo $activo)
    {
        $desde = B2bDatos::leerFecha((string) $request->query('desde', ''));
        $hasta = B2bDatos::leerFecha((string) $request->query('hasta', ''));
        if (!$desde || !$hasta) {
            $desde = Carbon::today()->startOfMonth();
            $hasta = Carbon::today()->endOfMonth()->startOfDay();
        }

        return response()->json([
            'pedidos' => $panel->pedidosPorEstado($activo->actual(), $desde, $hasta),
            'actividad' => $panel->oportunidadesYVisitas(),
            'desde' => $desde->format('d/m/Y'),
            'hasta' => $hasta->format('d/m/Y'),
            'cliente' => $activo->actual(),
        ]);
    }

    //MC - 15/11/2024 - Tras seleccionar el ejercicio con el que vamos a conectar, se llega aquí
    public function selectbd(Request $request)
    {

        $ejercicio_seleccionado = $request->ejercicio;
        if ($ejercicio_seleccionado != ''){
            $user = Auth::user();
            $user->ejercicio = $ejercicio_seleccionado;
            $_SESSION['ejercicio'] = $ejercicio_seleccionado;

             //Consultamos la tabla parametros para traernos el campo P_IVA
             //*************************************************************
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
            // Si gsBase no responde (p. ej. ejercicio no válido) no reventamos con un 500
            $p_iva = is_object($registros) ? ($registros->P_IVA ?? []) : [];
            $_SESSION['iva'] = $p_iva;
            //*************************************************************

            $nombre_archivo = config('app.log_app');
            $mensaje = 'Selecciona el ejercicio '.$ejercicio_seleccionado;
            if ($archivo = fopen($nombre_archivo, "a+")) {
                fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
            }
            //return $this->index();
            return redirect('/inicio');
        } else {
            dd('ERROR.HAY QUE IMPLEMENTARLO!');
        }

    }

    public function changebd(){

        $user = Auth::user();
        $ls_ejercicios = Auth::user()->lista_ejercicios;
        if ((count($ls_ejercicios) > 1)){
            //Llamamos a la vista encargada de seleccionar el ejercicio
            return view('auth.select_bd');
        } else {
            return redirect()->back();
        }

    }
}

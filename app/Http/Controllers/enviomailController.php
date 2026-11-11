<?php

namespace App\Http\Controllers;

use PDF;
use Mail;
use Illuminate\Http\Request;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase
use Illuminate\Support\Facades\Auth;

class enviomailController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    public function enviar_pdf_email(Request $request, $datos) {

        $htmlString = $datos;

        //Si se trata de una impresión de documentos de venta
        if (preg_match('/CCL/', $datos) == 1) {

            $info_datos = json_decode($datos);
            if (is_object($info_datos) && property_exists($info_datos, 'EMA') && property_exists($info_datos, 'tabla') && property_exists($info_datos, 'ID')) {
                $email = $info_datos->EMA;
                $entidad = $info_datos->tabla;
                $id = $info_datos->ID;

                if ($entidad == 'presupuestos') {
                    $tipo_doc = 'Presupuesto';
                } else if ($entidad == 'pedidos_cl') {
                    $tipo_doc = 'Pedido';
                } else if ($entidad == 'alb-venta') {
                    $tipo_doc = 'Albarán';
                } else if ($entidad == 'facturas-e') {
                    $tipo_doc = 'Factura';
                } else {
					//MC - 12/09/2024 - Cambio mensajes flash
					$message = 'Hubo un problema al enviar el email. Inténtelo otra vez.';
					$request->session()->flash('error', $message);                    
                    return redirect(session()->get('ruta_origen', '/inicio'));
                }

                //Construimos el asunto del email
                $asunto = $tipo_doc . ' Num. ' . $id;

                //Comprobamos que el email sea válido
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    //Realizamos la solicitud a gsBase 
                    $conexGsbase = new ConexGsbase();
                    $htmlString = $conexGsbase->request_gsBase('ws-web', 'a_genera_impresion_html', $datos, TRUE);

                    $view = \View::make('pdf.vista_impresion', compact('htmlString'))->render();
                    $pdf = \App::make('dompdf.wrapper');
                    $pdf->loadHTML($view);

                    $output = $pdf->output();

                    //Creamos un archivo en el directorio temporal con el contenido del pdf
                    $tmp_file = tempnam(sys_get_temp_dir(), "DOC") . ".pdf";
                    file_put_contents($tmp_file, $output);

                    Mail::send('pdf.vista_email', compact('htmlString'), function($message) use ($email, $asunto, $tmp_file) {
                        $message->to($email);
                        $message->subject($asunto);
                        $message->attach($tmp_file);
                    });

                    //Preparamos la información para insertar en histórico de emails
                    $hm_usu = Auth::user()->nombre; //Usuario que realiza el envío
                    $hm_fec = date("d/m/Y"); //Fecha actual
                    $hm_hor = date("H:i"); //Hora actual
                    $hm_de = env("MAIL_USERNAME","aycloud.amp@gmail.com"); //Enviado por - lo leemos de la variable definida en .env
                    $hm_a = array(array('c0' => $email, 'c1' => '')); //Enviado a
                    $hm_asu = $asunto; //Asunto                    
                    $hm_txt = array(array('c0' => 'Muy Sres. nuestros,'), array('c0' =>'adjunto les remitimos documento en pdf.'),array('c0' =>''), array('c0' =>'Reciban un cordial saludo.')); //Texto Envío
                    
                    $nom_fichero = basename($tmp_file);
                            
                    $hm_adj = array(array('c0' => $nom_fichero)); //Archivos adjuntos
                    $hm_ent = $entidad; //Entidad
                    $hm_idx = $id; //Código de documento

                    $datos = array('tabla' => 'hmail', 'HM_USU' => $hm_usu, 'HM_FEC' => $hm_fec, 'HM_HOR' => $hm_hor, 'HM_DE' => $hm_de, 'HM_A' => $hm_a, 'HM_ASU' => $hm_asu, 'HM_TXT' => $hm_txt, 'HM_ADJ' => $hm_adj, 'HM_ENT' => $hm_ent, 'HM_IDX' => $hm_idx);
                    $datos = json_encode($datos);

                    //Realizamos la solicitud a gsBase 
                    $conexGsbase = new ConexGsbase();
                    $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);
 
					//MC - 12/09/2024 - Cambio mensajes flash
					$message = 'Envío de email realizado satisfactoriamente.';
					$request->session()->flash('message', $message);
                    return redirect(session()->get('ruta_origen', '/inicio'));
                }
            }
        }
        
		//MC - 12/09/2024 - Cambio mensajes flash
		$message = 'Hubo un problema al enviar el email. Inténtelo otra vez.';
		$request->session()->flash('error', $message);
        return redirect(session()->get('ruta_origen', '/inicio'));
    }

}

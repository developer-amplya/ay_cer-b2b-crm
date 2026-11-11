<?php

namespace App\Http\Controllers;

use App\Exports\HtmlViewExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class excelController extends Controller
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

    public function guardarHtmlEnSesion(Request $request)
    {
        $data = $request->all();
        $htmlString = $data['htmlString'] ?? '';
        $request->session()->put('excelString', $htmlString);
        return $htmlString;
    }

    public function exportarExcel(Request $request)
    {
        $data = (string) $request->session()->get('excelString', '');

        return Excel::download(new HtmlViewExport($data), 'New file.xls', \Maatwebsite\Excel\Excel::XLS);
    }
}

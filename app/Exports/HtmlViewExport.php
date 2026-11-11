<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class HtmlViewExport implements FromView
{
    public function __construct(protected string $htmlContent)
    {
    }

    public function view(): View
    {
        return view('layouts.excel', ['key' => $this->htmlContent]);
    }
}

<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LegerExport implements FromView, ShouldAutoSize
{
    protected $data;

    // Kita terima data dari Controller lewat constructor
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('exports.leger', [
            'data' => $this->data
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\TransaksiExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Transaksi;

class TransaksiExportController extends Controller
{
    public function exportPDF()
    {
        $data = Transaksi::all();
        $pdf = PDF::loadView('transaksi.pdf', compact('data'));
        return $pdf->download('transaksi.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new TransaksiExport, 'transaksi.xlsx');
    }
}

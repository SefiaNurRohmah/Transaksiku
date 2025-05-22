<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransaksiExport;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $search = $request->input('search');

        // Ambil data pemasukan
        $pemasukan = Pemasukan::select('id', 'judul', 'jumlah', 'tanggal', 'keterangan')
            ->when($tanggalMulai && $tanggalSelesai, fn($q) => $q->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]))
            ->when($search, fn($q) => $q->where('judul', 'like', "%$search%")->orWhere('keterangan', 'like', "%$search%"))
            ->get()
            ->map(function ($item) {
                $item->jenis = 'pemasukan';
                return $item;
            });

        // Ambil data pengeluaran
        $pengeluaran = Pengeluaran::select('id', 'judul', 'jumlah', 'tanggal', 'keterangan')
            ->when($tanggalMulai && $tanggalSelesai, fn($q) => $q->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]))
            ->when($search, fn($q) => $q->where('judul', 'like', "%$search%")->orWhere('keterangan', 'like', "%$search%"))
            ->get()
            ->map(function ($item) {
                $item->jenis = 'pengeluaran';
                return $item;
            });

        $data = $pemasukan->concat($pengeluaran)->sortByDesc('tanggal')->values();
        $total_pemasukan = $pemasukan->sum('jumlah');
        $total_pengeluaran = $pengeluaran->sum('jumlah');
        $saldo = $total_pemasukan - $total_pengeluaran;

        return view('transaksi.index', compact('data', 'total_pemasukan', 'total_pengeluaran', 'saldo', 'tanggalMulai', 'tanggalSelesai', 'search'));
    }

    public function exportPdfGabungan(Request $request)
    {
        $transaksi = $this->getFilteredData($request);

        $pdf = PDF::loadView('transaksi.pdf', ['transaksi' => $transaksi]);
        return $pdf->download('laporan-transaksi.pdf');
    }

    public function exportExcelGabungan(Request $request)
    {
        $transaksi = $this->getFilteredData($request);
        return Excel::download(new TransaksiExport($transaksi), 'laporan-transaksi.xlsx');
    }

    private function getFilteredData(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $search = $request->input('search');

        $pemasukan = Pemasukan::select('judul', 'jumlah', 'tanggal', 'keterangan')
            ->when($tanggalMulai && $tanggalSelesai, fn($q) => $q->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]))
            ->when($search, fn($q) => $q->where('judul', 'like', "%$search%")->orWhere('keterangan', 'like', "%$search%"))
            ->get()
            ->map(function ($item) {
                return [
                    'judul' => $item->judul,
                    'tanggal' => $item->tanggal,
                    'debit' => $item->jumlah,
                    'kredit' => null,
                    'keterangan' => $item->keterangan,
                ];
            });

        $pengeluaran = Pengeluaran::select('judul', 'jumlah', 'tanggal', 'keterangan')
            ->when($tanggalMulai && $tanggalSelesai, fn($q) => $q->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]))
            ->when($search, fn($q) => $q->where('judul', 'like', "%$search%")->orWhere('keterangan', 'like', "%$search%"))
            ->get()
            ->map(function ($item) {
                return [
                    'judul' => $item->judul,
                    'tanggal' => $item->tanggal,
                    'debit' => null,
                    'kredit' => $item->jumlah,
                    'keterangan' => $item->keterangan,
                ];
            });

        return $pemasukan->concat($pengeluaran)->sortByDesc('tanggal')->values();
    }
}

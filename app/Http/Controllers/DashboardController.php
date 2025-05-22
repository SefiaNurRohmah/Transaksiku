<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Dashboard;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $queryPemasukan = Pemasukan::query();
        $queryPengeluaran = Pengeluaran::query();

        if ($tanggalAwal && $tanggalAkhir) {
            $tanggalAkhir = Carbon::parse($tanggalAkhir)->endOfDay();
            $queryPemasukan->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir]);
            $queryPengeluaran->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir]);
        }

        $totalPemasukan = $queryPemasukan->sum('jumlah');
        $totalPengeluaran = $queryPengeluaran->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        if (!$tanggalAwal && !$tanggalAkhir) {
            $tanggal = Carbon::now()->toDateString();

            Dashboard::updateOrCreate(
                ['tanggal' => $tanggal],
                [
                    'total_pemasukan' => $totalPemasukan,
                    'total_pengeluaran' => $totalPengeluaran,
                    'saldo' => $saldo,
                ]
            );
        }

        $startDate = Carbon::now()->subDays(6)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $weeklyData = [];
        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $day = $date->toDateString();
            $pemasukanHari = Pemasukan::whereDate('created_at', $day)->sum('jumlah');
            $pengeluaranHari = Pengeluaran::whereDate('created_at', $day)->sum('jumlah');

            $weeklyData[] = [
                'tanggal' => $date->format('d M'),
                'pemasukan' => $pemasukanHari,
                'pengeluaran' => $pengeluaranHari,
            ];
        }

        $startMonth = Carbon::now()->subMonths(11)->startOfMonth();
        $endMonth = Carbon::now()->endOfMonth();

        $pemasukanBulanan = Pemasukan::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as bulan"),
            DB::raw("SUM(jumlah) as total_pemasukan")
        )
            ->whereBetween('created_at', [$startMonth, $endMonth])
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $pengeluaranBulanan = Pengeluaran::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as bulan"),
            DB::raw("SUM(jumlah) as total_pengeluaran")
        )
            ->whereBetween('created_at', [$startMonth, $endMonth])
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $monthlyData = [];
        for ($i = 0; $i < 12; $i++) {
            $month = $startMonth->copy()->addMonths($i);
            $label = $month->format('Y-m');

            $pemasukan = $pemasukanBulanan->firstWhere('bulan', $label);
            $pengeluaran = $pengeluaranBulanan->firstWhere('bulan', $label);

            $monthlyData[] = [
                'bulan' => $month->format('M Y'),
                'pemasukan' => $pemasukan ? $pemasukan->total_pemasukan : 0,
                'pengeluaran' => $pengeluaran ? $pengeluaran->total_pengeluaran : 0,
            ];
        }

        // Ambil 5 transaksi terbaru dari pemasukan dan pengeluaran
        $latestPemasukan = Pemasukan::latest()->limit(5)->get();
        $latestPengeluaran = Pengeluaran::latest()->limit(5)->get();

        return view('dashboard.dashboard', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'weeklyData',
            'monthlyData',
            'latestPemasukan',
            'latestPengeluaran'
        ));
    }
}

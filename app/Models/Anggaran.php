<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class Anggaran extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'jenis',
        'target',
        'tanggal_mulai',
        'tanggal_selesai',
        'terealisasi',
        'catatan',
    ];

    public function pengeluaranTerkait()
    {
        return Pengeluaran::whereHas('kategori', function ($query) {
            $query->where('nama', $this->kategori);
        })->whereBetween('tanggal', [
            Carbon::parse($this->tanggal_mulai),
            Carbon::parse($this->tanggal_selesai)
        ]);
    }


    public function totalPengeluaran()
    {
        return $this->pengeluaranTerkait()->sum('jumlah');
    }


    public function persentaseRealisasi()
    {
        $realisasi = $this->terealisasi ?? $this->totalPengeluaran();
        return $this->target > 0 ? min(100, round(($realisasi / $this->target) * 100)) : 0;
    }
}

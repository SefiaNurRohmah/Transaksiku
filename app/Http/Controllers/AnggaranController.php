<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggaran;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class AnggaranController extends Controller
{
    public function index()
    {
        $anggarans = Anggaran::orderByDesc('tanggal_mulai')->get();
        return view('anggaran.index', compact('anggarans'));
    }

    public function create()
    {
        return view('anggaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'target' => 'required|numeric',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis' => 'required|in:mingguan,bulanan,tahunan',
            'catatan' => 'nullable',
            'terealisasi' => 'nullable|numeric|min:0',
        ]);

        $data = $request->all();

        if ($request->filled('terealisasi')) {
            $data['terealisasi'] = $request->terealisasi;
        } else {
            $data['terealisasi'] = Pengeluaran::where('kategori_id', $request->kategori)
                ->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->sum('jumlah');
        }

        Anggaran::create($data);

        return redirect()->route('anggaran.index')->with('success', 'Anggaran berhasil ditambahkan.');
    }

    public function edit(Anggaran $anggaran)
    {
        $anggaran->tanggal_mulai = Carbon::parse($anggaran->tanggal_mulai);
        $anggaran->tanggal_selesai = Carbon::parse($anggaran->tanggal_selesai);

        return view('anggaran.edit', compact('anggaran'));
    }

    public function update(Request $request, Anggaran $anggaran)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'target' => 'required|numeric',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis' => 'required|in:mingguan,bulanan,tahunan',
            'catatan' => 'nullable',
            'terealisasi' => 'nullable|numeric|min:0',
        ]);

        $data = $request->all();

        if ($request->filled('terealisasi')) {
            $data['terealisasi'] = $request->terealisasi;
        } else {
            $data['terealisasi'] = Pengeluaran::where('kategori_id', $request->kategori)
                ->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->sum('jumlah');
        }

        $anggaran->update($data);

        return redirect()->route('anggaran.index')->with('success', 'Anggaran berhasil diperbarui.');
    }

    public function destroy(Anggaran $anggaran)
    {
        $anggaran->delete();
        return redirect()->route('anggaran.index')->with('success', 'Anggaran berhasil dihapus.');
    }
}

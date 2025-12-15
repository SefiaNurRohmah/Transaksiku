<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;
use App\Models\Kategori;

class PengeluaranController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');

        $pengeluaran = Pengeluaran::with('kategori')
            ->when($search, function ($query) use ($search) {
                $query->where('judul', 'like', '%' . $search . '%')->orWhere('keterangan', 'like', '%' . $search . '%');
            })
            ->orderByDesc('tanggal')
            ->get();

        $totalPengeluaran = $pengeluaran->sum('jumlah');

        return view('pengeluaran.index', compact('pengeluaran', 'totalPengeluaran'));
    }


    public function create()
    {
        $kategoris = Kategori::all();
        return view('pengeluaran.create', compact('kategoris'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:1000',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        Pengeluaran::create($request->all());

        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }


    public function edit(Pengeluaran $pengeluaran)
    {
        $kategoris = Kategori::all();
        return view('pengeluaran.edit', compact('pengeluaran', 'kategoris'));
    }


    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:1000',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        $pengeluaran->update($request->all());

        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil diperbarui.');
    }


    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}

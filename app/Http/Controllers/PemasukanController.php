<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukan;
use App\Models\Kategori;

class PemasukanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pemasukan = Pemasukan::with('kategori')
            ->when($search, function ($query) use ($search) {
                $query->where('judul', 'like', '%' . $search . '%')->orWhere('keterangan', 'like', '%' . $search . '%');
            })
            ->orderByDesc('tanggal')
            ->get();

        $totalPemasukan = $pemasukan->sum('jumlah');

        return view('pemasukan.index', compact('pemasukan', 'totalPemasukan'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('pemasukan.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'jumlah' => 'required|integer',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        Pemasukan::create($request->all());

        return redirect()->route('pemasukan.index')->with('success', 'Data pemasukan berhasil ditambahkan.');
    }

    public function edit(Pemasukan $pemasukan)
    {
        $kategoris = Kategori::all();
        return view('pemasukan.edit', compact('pemasukan', 'kategoris'));
    }

    public function update(Request $request, Pemasukan $pemasukan)
    {
        $request->validate([
            'judul' => 'required',
            'jumlah' => 'required|integer',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        $pemasukan->update($request->all());

        return redirect()->route('pemasukan.index')->with('success', 'Data pemasukan berhasil diperbarui.');
    }

    public function destroy(Pemasukan $pemasukan)
    {
        $pemasukan->delete();
        return redirect()->route('pemasukan.index')->with('success', 'Data pemasukan berhasil dihapus.');
    }
}

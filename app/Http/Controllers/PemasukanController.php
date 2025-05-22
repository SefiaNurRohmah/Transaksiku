<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukan;

class PemasukanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pemasukan = Pemasukan::when($search, function ($query) use ($search) {
            $query->where('judul', 'like', "%$search%")
                  ->orWhere('keterangan', 'like', "%$search%");
        })->orderByDesc('tanggal')->get();

        return view('pemasukan.index', compact('pemasukan'));
    }

    public function create()
    {
        return view('pemasukan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'jumlah' => 'required|integer',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable'
        ]);

        Pemasukan::create($request->all());
        return redirect()->route('pemasukan.index')->with('success', 'Data pemasukan berhasil ditambahkan.');
    }

    public function edit(Pemasukan $pemasukan)
    {
        return view('pemasukan.edit', compact('pemasukan'));
    }

    public function update(Request $request, Pemasukan $pemasukan)
    {
        $request->validate([
            'judul' => 'required',
            'jumlah' => 'required|integer',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable'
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

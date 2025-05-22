<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;

class PengeluaranController extends Controller
{
    /**
     * Menampilkan daftar pengeluaran dengan fitur pencarian.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pengeluaran = Pengeluaran::query()
            ->when($search, function ($query) use ($search) {
                $query->where('judul', 'like', '%' . $search . '%')
                      ->orWhere('keterangan', 'like', '%' . $search . '%');
            })
            ->orderByDesc('tanggal')
            ->get();

        return view('pengeluaran.index', compact('pengeluaran'));
    }

    /**
     * Menampilkan form untuk menambah data pengeluaran.
     */
    public function create()
    {
        return view('pengeluaran.create');
    }

    /**
     * Menyimpan data pengeluaran yang baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        Pengeluaran::create($request->all());

        return redirect()->route('pengeluaran.index')
                         ->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data pengeluaran.
     */
    public function edit(Pengeluaran $pengeluaran)
    {
        return view('pengeluaran.edit', compact('pengeluaran'));
    }

    /**
     * Memperbarui data pengeluaran yang ada.
     */
    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $pengeluaran->update($request->all());

        return redirect()->route('pengeluaran.index')
                         ->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    /**
     * Menghapus data pengeluaran.
     */
    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()->route('pengeluaran.index')
                         ->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}

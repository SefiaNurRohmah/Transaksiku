<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WishlistController extends Controller
{

    public function index()
    {
        $wishlists = Wishlist::latest()->get();
        return view('wishlist.index', compact('wishlists'));
    }

    public function create()
    {
        return view('wishlist.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'perkiraan_harga' => 'required|integer|min:1',
            'uang_terkumpul' => 'nullable|integer|min:0',
            'target_beli' => 'nullable|date',
            'catatan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('wishlist', 'public');
        }

        Wishlist::create([
            'nama_barang' => $request->nama_barang,
            'perkiraan_harga' => $request->perkiraan_harga,
            'uang_terkumpul' => $request->uang_terkumpul ?? 0,
            'target_beli' => $request->target_beli,
            'catatan' => $request->catatan,
            'gambar' => $path,
        ]);

        return redirect()->route('wishlist.index')->with('success', 'Wishlist berhasil ditambahkan');
    }


    public function edit(Wishlist $wishlist)
    {
        return view('wishlist.edit', compact('wishlist'));
    }


    public function update(Request $request, Wishlist $wishlist)
    {
        $request->validate([
            'nama_barang' => 'required',
            'perkiraan_harga' => 'required|integer|min:1',
            'uang_terkumpul' => 'nullable|integer|min:0',
            'target_beli' => 'nullable|date',
            'catatan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $wishlist->gambar;
        if ($request->hasFile('gambar')) {
            if ($wishlist->gambar) {
                Storage::disk('public')->delete($wishlist->gambar);
            }
            $path = $request->file('gambar')->store('wishlist', 'public');
        }

        $wishlist->update([
            'nama_barang' => $request->nama_barang,
            'perkiraan_harga' => $request->perkiraan_harga,
            'uang_terkumpul' => $request->uang_terkumpul ?? $wishlist->uang_terkumpul,
            'target_beli' => $request->target_beli,
            'catatan' => $request->catatan,
            'gambar' => $path,
        ]);

        return redirect()->route('wishlist.index')->with('success', 'Wishlist berhasil diperbarui');
    }


    public function destroy(Wishlist $wishlist)
    {
        if ($wishlist->gambar) {
            Storage::disk('public')->delete($wishlist->gambar);
        }

        $wishlist->delete();
        return redirect()->route('wishlist.index')->with('success', 'Wishlist berhasil dihapus');
    }
}

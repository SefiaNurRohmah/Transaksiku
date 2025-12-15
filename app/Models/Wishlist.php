<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Wishlist extends Model
{
    protected $table = 'wishlists';

    protected $fillable = ['nama_barang', 'perkiraan_harga', 'uang_terkumpul', 'catatan', 'gambar', 'target_beli'];

    protected $casts = [
        'target_beli' => 'date',
    ];

    public function getTanggalFormattedAttribute(): ?string
    {
        return $this->target_beli ? Carbon::parse($this->target_beli)->format('d M Y') : null;
    }
}

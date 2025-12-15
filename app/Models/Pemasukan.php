<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    use HasFactory;

    protected $table = 'pemasukan';

    protected $fillable = ['judul', 'jumlah', 'tanggal', 'keterangan', 'kategori_id'];

    protected $casts = [
        'tanggal' => 'date', 
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}

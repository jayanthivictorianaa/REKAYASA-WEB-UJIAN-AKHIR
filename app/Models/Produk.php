<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks'; // ⬅️ WAJIB TAMBAH INI
    protected $fillable = ['nama', 'harga', 'kategori_id'];
}

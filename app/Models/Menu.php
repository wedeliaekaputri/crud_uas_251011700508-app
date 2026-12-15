<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'kode_menu',
        'gambar',
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
        'level_pedas',
    ];
}
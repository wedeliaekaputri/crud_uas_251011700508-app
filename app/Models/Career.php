<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor',
        'divisi',
        'posisi',
        'deskripsi',
        'poin_1',
        'poin_2',
        'poin_3',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

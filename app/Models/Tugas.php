<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $fillable = [
        'mata_kuliah',
        'judul_tugas',
        'deskripsi',
        'deadline',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];
}

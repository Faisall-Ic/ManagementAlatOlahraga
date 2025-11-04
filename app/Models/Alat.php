<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $fillable = [
        'nama_alat',
        'status_alat',
        'jumlah_alat',
        'gambar_alat'
    ];
}

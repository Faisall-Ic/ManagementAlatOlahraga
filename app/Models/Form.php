<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $fillable = [
        'nama_pinjam',
        'nama_alat',
        'jumlah_alat',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status_alat'
    ];
}

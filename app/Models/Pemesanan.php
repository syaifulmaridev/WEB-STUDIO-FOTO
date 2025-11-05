<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan'; // pastikan nama tabel sesuai
    protected $fillable = [
        'nama_pemesan',
        'email',
        'no_hp',
        'layanan',
        'tanggal_pemesanan',
        'status',
    ];
}

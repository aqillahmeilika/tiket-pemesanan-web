<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemesananTiket extends Model
{
    use HasFactory;
    
    // Tentukan nama tabel jika berbeda dengan konvensi Laravel
    protected $table = 'pemesanan_tikets'; 

    // Field yang boleh diisi (fillable)
    protected $fillable = [
        'nama_penumpang',
        'alamat_penumpang',
        'kota_tujuan',
        'jumlah_beli',
        'harga_tiket',
        'total_harga',
        'diskon',
        'total_bayar',
    ];
}
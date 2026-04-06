<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PemesananTiket;

class TiketController extends Controller
{
    // Data Harga Tiket
    private $harga_list = [
        'Solo' => 450000,
        'Semarang' => 350000,
        'Yogyakarta' => 400000,
        'Surabaya' => 550000,
    ];

    // Menampilkan Form Input
    public function index()
    {
        return view('tiket.form_input');
    }

    // Memproses data form dan menampilkan output
    public function proses(Request $request)
    {
        // 1. Validasi Data Input
        $request->validate([
            'nama_penumpang' => 'required|string|max:255',
            'alamat_penumpang' => 'required|string',
            'kota_tujuan' => 'required|in:' . implode(',', array_keys($this->harga_list)),
            'jumlah_beli' => 'required|integer|min:1',
        ]);

        // Ambil data
        $kota = $request->input('kota_tujuan');
        $jumlah_beli = (int)$request->input('jumlah_beli');
        $harga_tiket = $this->harga_list[$kota];

        // 2. Perhitungan Sesuai Ketentuan
        // Total Harga: Harga tiket x Jumlah Beli
        $total_harga = $harga_tiket * $jumlah_beli;

        // Ketentuan Diskon
        $diskon = 0;
        if ($jumlah_beli >= 3) {
            // Diskon 10% dari Total Harga.
            $diskon = 0.10 * $total_harga; 
        }

        // Total Bayar: Total Harga – diskon
        $total_bayar = $total_harga - $diskon;
        
        // Pastikan semua nilai adalah integer/bigInteger untuk database
        $data_pemesanan = [
            'nama_penumpang' => $request->input('nama_penumpang'),
            'alamat_penumpang' => $request->input('alamat_penumpang'),
            'kota_tujuan' => $kota,
            'jumlah_beli' => $jumlah_beli,
            'harga_tiket' => $harga_tiket,
            'total_harga' => $total_harga,
            'diskon' => (int)$diskon,
            'total_bayar' => (int)$total_bayar,
        ];
        
        // Opsional: Simpan data ke database
        // PemesananTiket::create($data_pemesanan);

        // Tampilkan halaman output dengan data hasil perhitungan
        return view('tiket.form_output', [
            'data' => $data_pemesanan,
        ]);
    }
}
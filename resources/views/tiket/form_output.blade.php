<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Pemesanan Tiket - Output</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { text-align: center; }
        .form-container { width: 50%; margin: 20px auto; border: 1px solid #ccc; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 5px 0; }
        .label { width: 150px; }
    </style>
</head>
<body>

    <div class="form-container">
        <p>Form output</p>
        <h1>Data Pemesanan Tiket</h1>
        <hr>

        <table>
            <tr>
                <td class="label">Nama Penumpang</td>
                <td>: {{ $data['nama_penumpang'] }}</td>
            </tr>
            <tr>
                <td>Alamat Penumpang</td>
                <td>: {!! nl2br(e($data['alamat_penumpang'])) !!}</td>
            </tr>
            <tr>
                <td>Kota Tujuan</td>
                <td>: {{ $data['kota_tujuan'] }}</td>
            </tr>
            <tr>
                <td>Harga</td>
                <td>: Rp {{ number_format($data['harga_tiket'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Diskon</td>
                <td>: Rp {{ number_format($data['diskon'], 0, ',', '.') }}</td>
            </tr>
            {{-- Menggunakan Total Bayar (sesuai ketentuan soal 4) sebagai Total Harga (sesuai gambar output) --}}
            <tr>
                <td style="color: purple">Total Harga</td> 
                <td style="color: purple">: Rp {{ number_format($data['total_bayar'], 0, ',', '.') }}</td>
            </tr>
        </table>
        
        {{-- Ketentuan 5: Jika klik Kembali, maka akan kembali ke halaman input --}}
        <p><a href="{{ route('tiket.input') }}">-Kembali-</a></p>
        <hr>
    </div>

</body>
</html>
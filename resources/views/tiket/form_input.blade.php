<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Pemesanan Tiket</title>
    <style>
        /* ... (CSS styling dari jawaban sebelumnya) ... */
        body { font-family: Arial, sans-serif; }
        h1 { text-align: center; }
        .form-container { width: 50%; margin: 20px auto; border: 1px solid #ccc; padding: 20px; }
        .row { display: flex; margin-bottom: 10px; }
        .label-col { width: 150px; text-align: right; padding-right: 10px; }
        .input-col { flex-grow: 1; }
        input[type="text"], input[type="number"], select, textarea { width: 100%; padding: 5px; box-sizing: border-box; }
        textarea { height: 80px; }
    </style>
</head>
<body>

    <div class="form-container">
        <p>B. Latihan</p>
        <p>Form input</p>
        <h1>Data Pemesanan Tiket</h1>
        <hr>

        <form method="POST" action="{{ route('tiket.proses') }}">
            @csrf <div class="row">
                <div class="label-col">Masukkan Nama Penumpang</div>
                <div class="input-col">
                    : <input type="text" name="nama_penumpang" value="{{ old('nama_penumpang') }}" required>
                </div>
            </div>

            <div class="row">
                <div class="label-col">Alamat Penumpang</div>
                <div class="input-col">
                    : <textarea name="alamat_penumpang" required>{{ old('alamat_penumpang') }}</textarea>
                </div>
            </div>

            <div class="row">
                <div class="label-col">Kota Tujuan</div>
                <div class="input-col">
                    : 
                    <select name="kota_tujuan" required>
                        <option value="Solo" {{ old('kota_tujuan') == 'Solo' ? 'selected' : '' }}>Solo</option>
                        <option value="Semarang" {{ old('kota_tujuan') == 'Semarang' ? 'selected' : '' }}>Semarang</option>
                        <option value="Yogyakarta" {{ old('kota_tujuan') == 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta</option>
                        <option value="Surabaya" {{ old('kota_tujuan') == 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="label-col">Jumlah Beli</div>
                <div class="input-col">
                    : <input type="number" name="jumlah_beli" min="1" value="{{ old('jumlah_beli') }}" required>
                </div>
            </div>
            
            <br>
            <input type="submit" value="Pesan">
            <input type="reset" value="Batal">
        </form>
        <hr>
        
        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

</body>
</html>
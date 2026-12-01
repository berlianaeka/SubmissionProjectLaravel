<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Barang</title>
</head>
<body>

    <h1>Form Tambah Barang</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barang.store') }}" method="POST">

        @csrf

        <label>Kode Barang</label><br>
        <input type="text"
               name="kode_barang"
               value="{{ old('kode_barang') }}"
               placeholder="Contoh: BRG-001">
        <br><br>

        <label>Nama Barang</label><br>
        <input type="text"
               name="nama_barang"
               value="{{ old('nama_barang') }}">
        <br><br>

        <label>Kategori Barang</label><br>

        <select name="kategori_barang">
            <option value="">-- Pilih Kategori --</option>

            <option value="Elektronik">Elektronik</option>
            <option value="Alat Tulis">Alat Tulis</option>
            <option value="Perabot">Perabot</option>
            <option value="Pakaian">Pakaian</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        <br><br>

        <label>Status</label><br>

        <select name="status">
            <option value="">-- Pilih Status --</option>
            <option value="Aktif">Aktif</option>
            <option value="Tidak Aktif">Tidak Aktif</option>
        </select>

        <br><br>

        <button type="submit">Simpan</button>

        <a href="{{ route('barang.index') }}">Kembali</a>

    </form>

</body>
</html>
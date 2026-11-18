<!DOCTYPE html
<html>
<head>
    <title>Tambah Data Mata Kuliah</title>
</head>
<body>

    <h1>Tambah Data Mata Kuliah</h1>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <form action="{{ route('matakuliah.store') }}" method="POST">
        @csrf

        <label>Kode Mata Kuliah</label>
        <input
            type="text"
            name="kode_matakuliah"
            value="{{ old('kode_matakuliah') }}"
        >

        @error('kode_matakuliah')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Nama Mata Kuliah</label>
        <input
            type="text"
            name="nama_matakuliah"
            value="{{ old('nama_matakuliah') }}"
        >

        @error('nama_matakuliah')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Jumlah SKS</label>
        <input
            type="number"
            name="SKS"
            value="{{ old('SKS') }}"
            min="1"
            max="6"
        >

        @error('SKS')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan</button>

    </form>

</body>
</html>

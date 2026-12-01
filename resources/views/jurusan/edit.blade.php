<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Jurusan</title>
</head>
<body>

    <h1>Edit Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kode Jurusan</label><br>
        <input type="text" name="kode"
            value="{{ old('kode', $jurusan->kode) }}">
        @error('kode')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Nama Jurusan</label><br>
        <input type="text" name="nama"
            value="{{ old('nama', $jurusan->nama) }}">
        @error('nama')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Akreditasi</label><br>
        <select name="akreditasi">
            <option value="">-- Pilih Akreditasi --</option>
            <option value="Unggul"
                {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>
                Unggul
            </option>
            <option value="Akreditasi"
                {{ old('akreditasi', $jurusan->akreditasi) == 'Akreditasi' ? 'selected' : '' }}>
                Akreditasi
            </option>
        </select>
        @error('akreditasi')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Jenjang</label><br>
        <select name="jenjang">
            <option value="">-- Pilih Jenjang --</option>
            <option value="S1"
                {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>
                S1
            </option>
            <option value="S2"
                {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>
                S2
            </option>
            <option value="S3"
                {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>
                S3
            </option>
        </select>
        @error('jenjang')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Keterangan</label><br>
        <input type="text" name="keterangan"
            value="{{ old('keterangan', $jurusan->keterangan) }}">
        @error('keterangan')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('jurusan.index') }}">Batal</a>

    </form>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jurusan</title>
</head>
<body>

    <h1>Data Jurusan</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Jurusan</th>
                <th>Nama Jurusan</th>
                <th>Akreditasi</th>
                <th>Jenjang</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($jurusans as $jurusan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jurusan->kode }}</td>
                    <td>{{ $jurusan->nama }}</td>
                    <td>{{ $jurusan->akreditasi ?? '-' }}</td>
                    <td>{{ $jurusan->jenjang ?? '-' }}</td>
                    <td>{{ $jurusan->keterangan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('jurusan.edit', $jurusan->id) }}">
                            Edit
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data jurusan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Jumlah data: {{ $jurusans->count() }}</p>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Data Jurusan</title>
</head>
<body>

    <h2>Daftar Jurusan</h2>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Jurusan</th>
                <th>Dibuat</th>
                <th>Detail</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($jurusans as $j)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $j->kode }}</td>
                    <td>{{ $j->nama }}</td>
                    <td>{{ $j->created_at->format('d-m-Y H:i') }}</td>
                    <td>
                        <a href="{{ url('/jurusan/' . $j->id) }}">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data jurusan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
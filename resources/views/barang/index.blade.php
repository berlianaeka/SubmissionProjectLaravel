<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
</head>
<body>

    <h1>Data Barang</h1>

    <a href="{{ route('barang.create') }}">
        + Tambah Barang
    </a>

    <br><br>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori Barang</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($barangs as $barang)

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $barang->kode_barang }}</td>

                    <td>{{ $barang->nama_barang }}</td>

                    <td>{{ $barang->kategori_barang }}</td>

                    <td>
                        @if ($barang->status == 'Aktif')

                            <span style="color: green;">
                                Aktif
                            </span>

                        @else

                            <span style="color: red;">
                                Tidak Aktif
                            </span>

                        @endif
                    </td>

                    <td>
                        {{ $barang->created_at->format('d-m-Y H:i') }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6">
                        Belum ada data barang.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <title>Data Peminjaman</title>
        <style>
            body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
            th { background: #f2f2f2; }
        </style>
    </head>
    <body>
        <h2>Data Peminjaman</h2>
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Kelas</th>
                    <th>Barang</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->peminjam?->nama_peminjam }}</td>
                        <td>{{ $item->peminjam?->kelas }}</td>
                        <td>{{ $item->barang?->nama_barang }}</td>
                        <td>{{ $item->tanggal_pinjam?->format('Y-m-d') }}</td>
                        <td>{{ $item->tanggal_kembali?->format('Y-m-d') }}</td>
                        <td>{{ $item->jumlah_pinjam }}</td>
                        <td>{{ $item->status_peminjaman }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <title>Data Peminjam</title>
        <style>
            body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
            th { background: #f2f2f2; }
        </style>
    </head>
    <body>
        <h2>Data Peminjam</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Peminjam</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Nomor HP</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->nama_peminjam }}</td>
                        <td>{{ $item->kelas }}</td>
                        <td>{{ $item->jurusan }}</td>
                        <td>{{ $item->no_hp }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>

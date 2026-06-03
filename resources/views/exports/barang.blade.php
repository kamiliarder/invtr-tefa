<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <title>Data Barang</title>
        <style>
            body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
            th { background: #f2f2f2; }
        </style>
    </head>
    <body>
        <h2>Data Barang</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->kategori_barang }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>{{ $item->kondisi_barang }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>

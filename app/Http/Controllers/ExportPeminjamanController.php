<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportPeminjamanController extends Controller
{
    public function excel(): StreamedResponse
    {
        $items = Peminjaman::with(['peminjam', 'barang'])
            ->orderByDesc('tanggal_pinjam')
            ->get();

        return response()->streamDownload(function () use ($items) {
            $writer = new Writer();
            $writer->openToFile('php://output');

            $writer->addRow(Row::fromValues([
                'Peminjam',
                'Kelas',
                'Barang',
                'Tanggal Pinjam',
                'Tanggal Kembali',
                'Jumlah',
                'Status',
            ]));

            foreach ($items as $item) {
                $writer->addRow(Row::fromValues([
                    $item->peminjam?->nama_peminjam,
                    $item->peminjam?->kelas,
                    $item->barang?->nama_barang,
                    optional($item->tanggal_pinjam)->toDateString(),
                    optional($item->tanggal_kembali)->toDateString(),
                    $item->jumlah_pinjam,
                    $item->status_peminjaman,
                ]));
            }

            $writer->close();
        }, 'peminjaman.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function pdf()
    {
        $items = Peminjaman::with(['peminjam', 'barang'])
            ->orderByDesc('tanggal_pinjam')
            ->get();

        $pdf = Pdf::loadView('exports.peminjaman', [
            'items' => $items,
        ]);

        return $pdf->download('peminjaman.pdf');
    }
}

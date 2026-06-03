<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Barryvdh\DomPDF\Facade\Pdf;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportPeminjamController extends Controller
{
    public function excel(): StreamedResponse
    {
        $items = Peminjam::query()->orderBy('nama_peminjam')->get();

        return response()->streamDownload(function () use ($items) {
            $writer = new Writer();
            $writer->openToFile('php://output');

            $writer->addRow(Row::fromValues([
                'Nama Peminjam',
                'Kelas',
                'Jurusan',
                'Nomor HP',
            ]));

            foreach ($items as $item) {
                $writer->addRow(Row::fromValues([
                    $item->nama_peminjam,
                    $item->kelas,
                    $item->jurusan,
                    $item->no_hp,
                ]));
            }

            $writer->close();
        }, 'peminjam.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function pdf()
    {
        $items = Peminjam::query()->orderBy('nama_peminjam')->get();
        $pdf = Pdf::loadView('exports.peminjam', [
            'items' => $items,
        ]);

        return $pdf->download('peminjam.pdf');
    }
}

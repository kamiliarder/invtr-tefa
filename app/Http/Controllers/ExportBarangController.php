<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportBarangController extends Controller
{
    public function excel(): StreamedResponse
    {
        $items = Barang::query()->orderBy('nama_barang')->get();

        return response()->streamDownload(function () use ($items) {
            $writer = new Writer();
            $writer->openToFile('php://output');

            $writer->addRow(Row::fromValues([
                'Nama Barang',
                'Kategori',
                'Stok',
                'Kondisi',
            ]));

            foreach ($items as $item) {
                $writer->addRow(Row::fromValues([
                    $item->nama_barang,
                    $item->kategori_barang,
                    $item->stok,
                    $item->kondisi_barang,
                ]));
            }

            $writer->close();
        }, 'barang.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function pdf()
    {
        $items = Barang::query()->orderBy('nama_barang')->get();
        $pdf = Pdf::loadView('exports.barang', [
            'items' => $items,
        ]);

        return $pdf->download('barang.pdf');
    }
}

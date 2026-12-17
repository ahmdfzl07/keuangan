<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnvelopeFilterRequest;
use App\Models\Envelope;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnvelopeExportController extends Controller
{
    public function __invoke(EnvelopeFilterRequest $request): StreamedResponse
    {
        $query = Envelope::query()->applyFilters($request->validated());
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Amplop');
        $sheet->fromArray([['No.', 'Nama Tamu', 'Kategori', 'Jumlah / Jenis', 'Waktu Dicatat']], null, 'A1');

        $row = 2;
        foreach ((clone $query)->orderBy('id')->cursor() as $envelope) {
            $sheet->setCellValue('A'.$row, $row - 1);
            $sheet->setCellValueExplicit('B'.$row, $envelope->guest_name, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit(
                'C'.$row,
                Envelope::CATEGORIES[$envelope->guest_category] ?? 'Belum dikategorikan',
                DataType::TYPE_STRING,
            );
            if ($envelope->is_gift) {
                $sheet->setCellValueExplicit('D'.$row, 'Kado', DataType::TYPE_STRING);
            } else {
                $sheet->setCellValue('D'.$row, $envelope->amount);
            }
            $sheet->setCellValue('E'.$row, $envelope->created_at?->format('Y-m-d H:i:s') ?? '');
            $row++;
        }

        $lastDataRow = $row - 1;
        $sheet->setCellValue('A'.$row, 'TOTAL');
        $sheet->setCellValue('D'.$row, (clone $query)->sum('amount'));
        $sheet->getStyle('A'.$row.':E'.$row)->getFont()->setBold(true);

        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '56715C'],
            ],
        ]);
        $sheet->getStyle('D2:D'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->freezePane('A2');

        if ($lastDataRow >= 2) {
            $sheet->setAutoFilter('A1:E'.$lastDataRow);
        }

        foreach (['A' => 8, 'B' => 32, 'C' => 24, 'D' => 20, 'E' => 24] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        return response()->streamDownload(
            static fn () => (new Xlsx($spreadsheet))->save('php://output'),
            'rekap-amplop-'.now()->format('Ymd-His').'.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        );
    }
}

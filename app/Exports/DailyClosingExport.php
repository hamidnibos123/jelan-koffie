<?php

namespace App\Exports;

use App\Models\DailyClosing;
use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DailyClosingExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, WithColumnWidths
{
    private int $rowNumber = 0;

    public function __construct(private readonly DailyClosing $closing)
    {
    }

    public function collection()
    {
        $previousClosing = DailyClosing::query()
            ->where('id', '<', $this->closing->id)
            ->latest('id')
            ->first();

        $periodStart = $previousClosing?->new_day_started_at
            ?? $this->closing->closing_date->copy()->startOfDay();

        return Sale::query()
            ->with('menu')
            ->paid()
            ->where('transaction_date', '>=', $periodStart)
            ->where('transaction_date', '<=', $this->closing->created_at)
            ->oldest('transaction_date')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Waktu Transaksi',
            'Nama Menu',
            'Kategori',
            'Jumlah',
            'Harga Satuan',
            'Total Harga',
        ];
    }

    public function map($sale): array
    {
        $this->rowNumber++;
        $unitPrice = (float) ($sale->unit_price
            ?? ((float) $sale->total_price / max(1, (int) $sale->quantity)));

        return [
            $this->rowNumber,
            $sale->transaction_date->timezone('Asia/Makassar')->format('d/m/Y H:i'),
            $sale->menu?->name ?? 'Menu tidak tersedia',
            $sale->menu?->category ?? '-',
            $sale->quantity,
            $unitPrice,
            (float) $sale->total_price,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '6F4E37']],
        ]);
        $sheet->getStyle('F:G')->getNumberFormat()->setFormatCode('Rp #,##0');
        $sheet->freezePane('A2');

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 20,
            'C' => 25,
            'D' => 15,
            'E' => 10,
            'F' => 18,
            'G' => 18,
        ];
    }

    public function title(): string
    {
        return 'Laporan Hari #' . $this->closing->operating_day;
    }
}

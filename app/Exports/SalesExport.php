<?php

namespace App\Exports;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        private readonly string $startDate,
        private readonly string $endDate,
        private readonly string $category = 'all'
    ) {
    }

    public function collection()
    {
        return Sale::query()
            ->with('menu')
            ->paid()
            ->whereBetween('transaction_date', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay(),
            ])
            ->when(
                $this->category !== 'all',
                fn (Builder $query): Builder => $query->whereHas(
                    'menu',
                    fn (Builder $menuQuery): Builder => $menuQuery->where('category', $this->category)
                )
            )
            ->latest('transaction_date')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tanggal Transaksi',
            'Nama Menu',
            'Kategori',
            'Jumlah',
            'Harga Satuan',
            'Total Harga',
            'Metode Pembayaran',
            'Status Pembayaran',
        ];
    }

    public function map($sale): array
    {
        $unitPrice = (float) ($sale->unit_price
            ?? ((float) $sale->total_price / max(1, (int) $sale->quantity)));

        return [
            $sale->id,
            $sale->transaction_date->timezone('Asia/Makassar')->format('d/m/Y H:i'),
            $sale->menu?->name ?? 'Menu dihapus',
            $sale->menu?->category ?? '-',
            $sale->quantity,
            $unitPrice,
            (float) $sale->total_price,
            $sale->payment_method,
            $sale->payment_status,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:I1')->getFont()->setBold(true);
        $sheet->getStyle('F:G')->getNumberFormat()->setFormatCode('Rp #,##0');
        $sheet->freezePane('A2');
        $sheet->getStyle('A:I')->getAlignment()->setVertical('center');

        foreach (range('A', 'I') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return [];
    }
}

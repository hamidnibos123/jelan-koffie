<?php

namespace App\Exports\Sheets;

use App\Models\Sale;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FinancialSalesSheet implements
    FromCollection,
    ShouldAutoSize,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithTitle
{
    private int $number = 0;

    public function __construct(
        private readonly string $startDate,
        private readonly string $endDate,
        private readonly string $paymentMethod =
            'all'
    ) {
    }

    public function collection()
    {
        return Sale::query()
            ->with('menu')
            ->paid()
            ->whereBetween(
                'transaction_date',
                [
                    Carbon::parse(
                        $this->startDate
                    )->startOfDay(),

                    Carbon::parse(
                        $this->endDate
                    )->endOfDay(),
                ]
            )
            ->when(
                $this->paymentMethod !== 'all',
                fn ($query) =>
                    $query->where(
                        'payment_method',
                        $this->paymentMethod
                    )
            )
            ->oldest('transaction_date')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Waktu Transaksi',
            'Menu',
            'Kategori',
            'Jumlah',
            'Harga Satuan',
            'Total',
            'Metode Pembayaran',
        ];
    }

    public function map($sale): array
    {
        $this->number++;

        $unitPrice = (float) (
            $sale->unit_price
            ?? (
                (float) $sale->total_price
                / max(
                    1,
                    (int) $sale->quantity
                )
            )
        );

        return [
            $this->number,

            $sale->transaction_date
                ->timezone('Asia/Makassar')
                ->format('d/m/Y H:i'),

            $sale->menu?->name
                ?? 'Menu tidak tersedia',

            $sale->menu?->category
                ?? '-',

            $sale->quantity,

            $unitPrice,

            (float) $sale->total_price,

            $sale->payment_method,
        ];
    }

    public function styles(
        Worksheet $sheet
    ): array {
        $sheet->getStyle('A1:H1')
            ->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                ],

                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => [
                        'rgb' => '6F4E37',
                    ],
                ],
            ]);

        $sheet->getStyle('F:G')
            ->getNumberFormat()
            ->setFormatCode(
                '"Rp" #,##0'
            );

        $sheet->freezePane('A2');

        return [];
    }

    public function title(): string
    {
        return 'Penjualan';
    }
}
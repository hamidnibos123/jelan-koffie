<?php

namespace App\Exports\Sheets;

use App\Models\Purchase;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FinancialPurchasesSheet implements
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
        return Purchase::query()
            ->with('createdBy')
            ->paid()
            ->whereBetween(
                'purchase_date',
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
            ->oldest('purchase_date')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Waktu Pembelian',
            'Barang',
            'Supplier',
            'Jumlah',
            'Satuan',
            'Harga Satuan',
            'Total',
            'Metode Pembayaran',
            'Dicatat Oleh',
        ];
    }

    public function map($purchase): array
    {
        $this->number++;

        return [
            $this->number,

            $purchase->purchase_date
                ->timezone('Asia/Makassar')
                ->format('d/m/Y H:i'),

            $purchase->item_name,

            $purchase->supplier_name,

            (float) $purchase->quantity,

            $purchase->unit,

            (float) $purchase->unit_price,

            (float) $purchase->total_price,

            $purchase->payment_method,

            $purchase->createdBy?->name
                ?? '-',
        ];
    }

    public function styles(
        Worksheet $sheet
    ): array {
        $sheet->getStyle('A1:J1')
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
                        'rgb' => '8B4513',
                    ],
                ],
            ]);

        $sheet->getStyle('G:H')
            ->getNumberFormat()
            ->setFormatCode(
                '"Rp" #,##0'
            );

        $sheet->freezePane('A2');

        return [];
    }

    public function title(): string
    {
        return 'Pembelian';
    }
}
<?php

namespace App\Exports\Sheets;

use App\Models\DailyClosing;
use App\Models\Purchase;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DailyClosingPurchasesSheet implements
    FromCollection,
    ShouldAutoSize,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithTitle
{
    private int $number = 0;

    public function __construct(
        private readonly DailyClosing $closing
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
                    DailyClosing::periodStartFor(
                        $this->closing
                    ),

                    $this->closing->created_at,
                ]
            )
            ->orderBy('purchase_date')
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Waktu',
            'Barang/Bahan',
            'Supplier',
            'Jumlah',
            'Satuan',
            'Harga Satuan',
            'Total',
            'Metode Pembayaran',
            'Status Pembayaran',
            'Dicatat Oleh',
            'Catatan',
        ];
    }

    public function map($purchase): array
    {
        $this->number++;

        return [
            $this->number,

            $purchase->purchase_date
                ->timezone('Asia/Makassar')
                ->format('d/m/Y'),

            $purchase->purchase_date
                ->timezone('Asia/Makassar')
                ->format('H:i'),

            $purchase->item_name,

            $purchase->supplier_name,

            (float) $purchase->quantity,

            $purchase->unit,

            (float) $purchase->unit_price,

            (float) $purchase->total_price,

            $this->paymentMethodLabel(
                $purchase->payment_method
            ),

            $this->paymentStatusLabel(
                $purchase->payment_status
            ),

            $purchase->createdBy?->name
            ?? '-',

            $purchase->notes
            ?? '-',
        ];
    }

    public function styles(
        Worksheet $sheet
    ): array {
        $sheet->getStyle('A1:M1')
            ->getFont()
            ->setBold(true)
            ->getColor()
            ->setRGB('FFFFFF');

        $sheet->getStyle('A1:M1')
            ->getFill()
            ->setFillType(
                Fill::FILL_SOLID
            )
            ->getStartColor()
            ->setRGB('BE123C');

        $sheet->getStyle('H:I')
            ->getNumberFormat()
            ->setFormatCode(
                '"Rp" #,##0'
            );

        $sheet->getStyle('A:M')
            ->getAlignment()
            ->setVertical(
                Alignment::VERTICAL_CENTER
            );

        $sheet->getStyle('A:M')
            ->getAlignment()
            ->setWrapText(true);

        $sheet->freezePane('A2');

        $sheet->setAutoFilter('A1:M1');

        return [];
    }

    public function title(): string
    {
        return 'Pembelian';
    }

    private function paymentMethodLabel(
        ?string $method
    ): string {
        return match ($method) {
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'debit' => 'Kartu Debit',
            'credit' => 'Kartu Kredit',
            'e-wallet' => 'E-Wallet',
            'transfer' => 'Transfer Bank',
            default => ucfirst(
                str_replace(
                    '-',
                    ' ',
                    $method ?? '-'
                )
            ),
        };
    }

    private function paymentStatusLabel(
        ?string $status
    ): string {
        return match ($status) {
            'paid' => 'Lunas',
            'pending' => 'Pending',
            'cancelled' => 'Dibatalkan',
            default => ucfirst(
                $status ?? '-'
            ),
        };
    }
}
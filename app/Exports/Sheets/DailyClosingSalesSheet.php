<?php

namespace App\Exports\Sheets;

use App\Models\DailyClosing;
use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DailyClosingSalesSheet implements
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
        return Sale::query()
            ->with([
                'menu',
                'transaction',
            ])
            ->paid()
            ->whereBetween(
                'transaction_date',
                [
                    DailyClosing::periodStartFor(
                        $this->closing
                    ),

                    $this->closing->created_at,
                ]
            )
            ->orderBy('transaction_date')
            ->orderBy('transaction_id')
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor Nota',
            'Tanggal',
            'Waktu',
            'Menu',
            'Kategori',
            'Jumlah',
            'Harga Satuan',
            'Subtotal',
            'Metode Pembayaran',
            'Status Pembayaran',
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

        $invoiceNumber =
            $sale->transaction?->invoice_number
            ?? 'LEGACY-'
                . str_pad(
                    (string) $sale->id,
                    8,
                    '0',
                    STR_PAD_LEFT
                );

        return [
            $this->number,

            $invoiceNumber,

            $sale->transaction_date
                ->timezone('Asia/Makassar')
                ->format('d/m/Y'),

            $sale->transaction_date
                ->timezone('Asia/Makassar')
                ->format('H:i'),

            $sale->menu?->name
            ?? 'Menu tidak tersedia',

            $sale->menu?->category
            ?? '-',

            (int) $sale->quantity,

            $unitPrice,

            (float) $sale->total_price,

            $this->paymentMethodLabel(
                $sale->payment_method
            ),

            $this->paymentStatusLabel(
                $sale->payment_status
            ),
        ];
    }

    public function styles(
        Worksheet $sheet
    ): array {
        $sheet->getStyle('A1:K1')
            ->getFont()
            ->setBold(true)
            ->getColor()
            ->setRGB('FFFFFF');

        $sheet->getStyle('A1:K1')
            ->getFill()
            ->setFillType(
                Fill::FILL_SOLID
            )
            ->getStartColor()
            ->setRGB('6F4E37');

        $sheet->getStyle('H:I')
            ->getNumberFormat()
            ->setFormatCode(
                '"Rp" #,##0'
            );

        $sheet->getStyle('A:K')
            ->getAlignment()
            ->setVertical(
                Alignment::VERTICAL_CENTER
            );

        $sheet->getStyle('A:K')
            ->getAlignment()
            ->setWrapText(true);

        $sheet->freezePane('A2');

        $sheet->setAutoFilter('A1:K1');

        return [];
    }

    public function title(): string
    {
        return 'Penjualan';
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
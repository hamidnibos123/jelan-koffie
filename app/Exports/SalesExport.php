<?php

namespace App\Exports;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize
{
    private int $number = 0;

    public function __construct(
        private readonly string $startDate,
        private readonly string $endDate,
        private readonly string $category = 'all'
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
                    Carbon::parse(
                        $this->startDate,
                        'Asia/Makassar'
                    )->startOfDay(),

                    Carbon::parse(
                        $this->endDate,
                        'Asia/Makassar'
                    )->endOfDay(),
                ]
            )
            ->when(
                $this->category !== 'all',
                fn (Builder $query): Builder =>
                    $query->whereHas(
                        'menu',
                        fn (
                            Builder $menuQuery
                        ): Builder =>
                            $menuQuery->where(
                                'category',
                                $this->category
                            )
                    )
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
            'Tanggal Transaksi',
            'Nama Menu',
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
                /
                max(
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
                ->format('d/m/Y H:i'),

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
                        'rgb' => '6F4E37',
                    ],
                ],
            ]);

        $sheet->getStyle('G:H')
            ->getNumberFormat()
            ->setFormatCode(
                '"Rp" #,##0'
            );

        $sheet->getStyle('A:J')
            ->getAlignment()
            ->setVertical('center');

        $sheet->freezePane('A2');

        return [];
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
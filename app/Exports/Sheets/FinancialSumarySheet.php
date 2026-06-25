<?php

namespace App\Exports\Sheets;

use App\Models\Purchase;
use App\Models\Sale;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FinancialSummarySheet implements
    FromArray,
    ShouldAutoSize,
    WithStyles,
    WithTitle
{
    public function __construct(
        private readonly string $startDate,
        private readonly string $endDate,
        private readonly string $paymentMethod =
            'all'
    ) {
    }

    public function array(): array
    {
        $start = Carbon::parse(
            $this->startDate
        )->startOfDay();

        $end = Carbon::parse(
            $this->endDate
        )->endOfDay();

        $salesQuery = Sale::query()
            ->paid()
            ->whereBetween(
                'transaction_date',
                [$start, $end]
            )
            ->when(
                $this->paymentMethod !== 'all',
                fn ($query) =>
                    $query->where(
                        'payment_method',
                        $this->paymentMethod
                    )
            );

        $purchaseQuery = Purchase::query()
            ->paid()
            ->whereBetween(
                'purchase_date',
                [$start, $end]
            )
            ->when(
                $this->paymentMethod !== 'all',
                fn ($query) =>
                    $query->where(
                        'payment_method',
                        $this->paymentMethod
                    )
            );

        $totalRevenue = (float) (
            clone $salesQuery
        )->sum('total_price');

        $cashRevenue = (float) (
            clone $salesQuery
        )
            ->where(
                'payment_method',
                'cash'
            )
            ->sum('total_price');

        $totalPurchases = (float) (
            clone $purchaseQuery
        )->sum('total_price');

        $cashPurchases = (float) (
            clone $purchaseQuery
        )
            ->where(
                'payment_method',
                'cash'
            )
            ->sum('total_price');

        return [
            [
                'LAPORAN KEUANGAN JELANG KOFFIE',
                '',
            ],

            [
                'Periode',
                Carbon::parse(
                    $this->startDate
                )->format('d/m/Y')
                . ' - '
                . Carbon::parse(
                    $this->endDate
                )->format('d/m/Y'),
            ],

            [
                'Metode Pembayaran',
                $this->paymentMethodLabel(),
            ],

            ['', ''],

            ['RINGKASAN', 'NILAI'],

            [
                'Total Pendapatan',
                $totalRevenue,
            ],

            [
                'Pendapatan Tunai',
                $cashRevenue,
            ],

            [
                'Pendapatan Non-Tunai',
                $totalRevenue
                - $cashRevenue,
            ],

            [
                'Total Pembelian',
                $totalPurchases,
            ],

            [
                'Pembelian Tunai',
                $cashPurchases,
            ],

            [
                'Pembelian Non-Tunai',
                $totalPurchases
                - $cashPurchases,
            ],

            [
                'Selisih Pendapatan & Pembelian',
                $totalRevenue
                - $totalPurchases,
            ],

            [
                'Arus Kas Tunai',
                $cashRevenue
                - $cashPurchases,
            ],

            [
                'Jumlah Transaksi',
                (clone $salesQuery)->count(),
            ],

            [
                'Jumlah Item Terjual',
                (int) (
                    clone $salesQuery
                )->sum('quantity'),
            ],

            [
                'Jumlah Catatan Pembelian',
                (clone $purchaseQuery)->count(),
            ],
        ];
    }

    public function styles(
        Worksheet $sheet
    ): array {
        $sheet->getStyle('A1:B1')
            ->getFont()
            ->setBold(true)
            ->setSize(15);

        $sheet->getStyle('A5:B5')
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

        $sheet->getStyle('B6:B13')
            ->getNumberFormat()
            ->setFormatCode(
                '"Rp" #,##0'
            );

        $sheet->getStyle('A1:B16')
            ->getAlignment()
            ->setVertical('center');

        return [];
    }

    public function title(): string
    {
        return 'Ringkasan';
    }

    private function paymentMethodLabel(): string
    {
        return match (
            $this->paymentMethod
        ) {
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'transfer' => 'Transfer Bank',
            'debit' => 'Kartu Debit',
            'credit' => 'Kartu Kredit',
            'e-wallet' => 'E-Wallet',
            default => 'Semua Metode',
        };
    }
}
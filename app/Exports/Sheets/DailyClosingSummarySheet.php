<?php

namespace App\Exports\Sheets;

use App\Models\DailyClosing;
use App\Models\Purchase;
use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DailyClosingSummarySheet implements
    FromArray,
    ShouldAutoSize,
    WithStyles,
    WithTitle
{
    public function __construct(
        private readonly DailyClosing $closing
    ) {
    }

    public function array(): array
    {
        $this->closing->loadMissing('closedBy');

        $periodStart = DailyClosing::periodStartFor(
            $this->closing
        );

        $periodEnd = $this->closing->created_at;

        $salesQuery = Sale::query()
            ->paid()
            ->whereBetween(
                'transaction_date',
                [
                    $periodStart,
                    $periodEnd,
                ]
            );

        $purchaseQuery = Purchase::query()
            ->paid()
            ->whereBetween(
                'purchase_date',
                [
                    $periodStart,
                    $periodEnd,
                ]
            );

        $transactionCount = (clone $salesQuery)
            ->whereNotNull('transaction_id')
            ->distinct()
            ->count('transaction_id');

        $legacyTransactionCount = (clone $salesQuery)
            ->whereNull('transaction_id')
            ->count();

        $totalTransactions =
            (int) $transactionCount
            + (int) $legacyTransactionCount;

        $totalItems = (int) (
            clone $salesQuery
        )->sum('quantity');

        $totalPurchaseRecords = (int) (
            clone $purchaseQuery
        )->count();

        $totalRevenue = (float) (
            $this->closing->total_revenue
            ?? 0
        );

        $cashRevenue = (float) (
            $this->closing->cash_revenue
            ?? 0
        );

        $totalPurchases = (float) (
            $this->closing->total_purchases
            ?? 0
        );

        $cashPurchases = (float) (
            $this->closing->cash_purchases
            ?? 0
        );

        $difference =
            $totalRevenue
            - $totalPurchases;

        $netCashFlow = (float) (
            $this->closing->net_cash_flow
            ?? (
                $cashRevenue
                - $cashPurchases
            )
        );

        return [
            [
                'LAPORAN PENUTUPAN KAS HARIAN',
                '',
            ],

            [
                'Jelang Koffie Dashboard',
                '',
            ],

            ['', ''],

            [
                'Hari Operasional',
                '#'
                . $this->closing->operating_day,
            ],

            [
                'Tanggal Closing',
                $this->closing->closing_date
                    ->timezone('Asia/Makassar')
                    ->format('d/m/Y'),
            ],

            [
                'Waktu Closing',
                $this->closing->created_at
                    ->timezone('Asia/Makassar')
                    ->format('d/m/Y H:i:s')
                . ' WITA',
            ],

            [
                'Awal Periode',
                $periodStart
                    ->copy()
                    ->timezone('Asia/Makassar')
                    ->format('d/m/Y H:i:s')
                . ' WITA',
            ],

            [
                'Ditutup Oleh',
                $this->closing->closedBy?->name
                ?? '-',
            ],

            [
                'Catatan',
                $this->closing->notes
                ?: '-',
            ],

            ['', ''],

            [
                'RINGKASAN KEUANGAN',
                'NILAI',
            ],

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
                $difference,
            ],

            [
                'Arus Kas Tunai',
                $netCashFlow,
            ],

            ['', ''],

            [
                'RINGKASAN AKTIVITAS',
                'JUMLAH',
            ],

            [
                'Jumlah Nota Transaksi',
                $totalTransactions,
            ],

            [
                'Jumlah Item Terjual',
                $totalItems,
            ],

            [
                'Jumlah Detail Menu',
                (clone $salesQuery)->count(),
            ],

            [
                'Jumlah Catatan Pembelian',
                $totalPurchaseRecords,
            ],

            ['', ''],

            [
                'Keterangan',
                'Jumlah transaksi dihitung berdasarkan nomor nota unik. Selisih pendapatan dan pembelian bukan laba bersih.',
            ],
        ];
    }

    public function styles(
        Worksheet $sheet
    ): array {
        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:B2');

        $sheet->getStyle('A1:B1')
            ->getFont()
            ->setBold(true)
            ->setSize(16)
            ->getColor()
            ->setRGB('6F4E37');

        $sheet->getStyle('A2:B2')
            ->getFont()
            ->setBold(true)
            ->setSize(11);

        foreach (['A11:B11', 'A21:B21'] as $range) {
            $sheet->getStyle($range)
                ->getFont()
                ->setBold(true)
                ->getColor()
                ->setRGB('FFFFFF');

            $sheet->getStyle($range)
                ->getFill()
                ->setFillType(
                    Fill::FILL_SOLID
                )
                ->getStartColor()
                ->setRGB('6F4E37');
        }

        $sheet->getStyle('B12:B19')
            ->getNumberFormat()
            ->setFormatCode(
                '"Rp" #,##0'
            );

        $sheet->getStyle('A1:B28')
            ->getAlignment()
            ->setVertical(
                Alignment::VERTICAL_CENTER
            );

        $sheet->getStyle('A1:B28')
            ->getAlignment()
            ->setWrapText(true);

        $sheet->getColumnDimension('A')
            ->setWidth(38);

        $sheet->getColumnDimension('B')
            ->setWidth(65);

        $sheet->freezePane('A11');

        return [];
    }

    public function title(): string
    {
        return 'Ringkasan';
    }
}
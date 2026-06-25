<?php

namespace App\Filament\Widgets;

use App\Models\DailyClosing;
use App\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Collection;

class DailyStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = null;

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getStats(): array
    {
        $summary = Sale::getTodaySummary();

        $isClosed = DailyClosing::isCurrentlyClosed();

        $sales = $isClosed
            ? collect()
            : Sale::query()
                ->paid()
                ->where(
                    'transaction_date',
                    '>=',
                    Sale::currentOperatingPeriodStart()
                )
                ->get([
                    'id',
                    'transaction_id',
                    'transaction_date',
                    'quantity',
                    'total_price',
                ]);

        return [
            Stat::make(
                'Pendapatan Periode Aktif',
                'Rp ' . number_format(
                    $summary['total_revenue'],
                    0,
                    ',',
                    '.'
                )
            )
                ->description(
                    $isClosed
                        ? 'Kas sedang ditutup'
                        : 'Kas sedang aktif'
                )
                ->descriptionIcon(
                    $isClosed
                        ? 'heroicon-m-lock-closed'
                        : 'heroicon-m-check-circle'
                )
                ->color(
                    $isClosed
                        ? 'danger'
                        : 'success'
                )
                ->chart(
                    $this->hourlyTrend(
                        $sales,
                        'total_price'
                    )
                )
                ->extraAttributes([
                    'class' => $isClosed
                        ? 'stat-card-danger'
                        : 'stat-card-success',
                ]),

            Stat::make(
                'Transaksi Periode Aktif',
                number_format(
                    $summary['total_transactions']
                )
            )
                ->description(
                    'Jumlah nota transaksi lunas'
                )
                ->descriptionIcon(
                    'heroicon-m-receipt-percent'
                )
                ->color('info')
                ->chart(
                    $this->hourlyTrend(
                        $sales,
                        'transactions'
                    )
                )
                ->extraAttributes([
                    'class' => 'stat-card-info',
                ]),

            Stat::make(
                'Barang Terjual',
                number_format(
                    $summary['total_items']
                )
            )
                ->description(
                    'Total kuantitas seluruh item'
                )
                ->descriptionIcon(
                    'heroicon-m-shopping-bag'
                )
                ->color('warning')
                ->chart(
                    $this->hourlyTrend(
                        $sales,
                        'quantity'
                    )
                )
                ->extraAttributes([
                    'class' => 'stat-card-warning',
                ]),
        ];
    }

    private function hourlyTrend(
        Collection $sales,
        string $metric
    ): array {
        $now = now('Asia/Makassar');

        $hours = collect(
            range(7, 0)
        )->map(
            fn (int $offset) =>
                $now
                    ->copy()
                    ->subHours($offset)
                    ->startOfHour()
        );

        $hours->push(
            $now->copy()->startOfHour()
        );

        return $hours
            ->map(
                function ($hour) use (
                    $sales,
                    $metric
                ): float|int {
                    $bucket = $sales->filter(
                        fn (Sale $sale): bool =>
                            $sale->transaction_date
                                ->copy()
                                ->timezone(
                                    'Asia/Makassar'
                                )
                                ->between(
                                    $hour,
                                    $hour
                                        ->copy()
                                        ->endOfHour()
                                )
                    );

                    return match ($metric) {
                        'transactions' =>
                            $this->countTransactions(
                                $bucket
                            ),

                        'quantity' =>
                            (int) $bucket
                                ->sum('quantity'),

                        default =>
                            (float) $bucket
                                ->sum('total_price'),
                    };
                }
            )
            ->values()
            ->all();
    }

    private function countTransactions(
        Collection $sales
    ): int {
        $transactionCount = $sales
            ->whereNotNull('transaction_id')
            ->pluck('transaction_id')
            ->unique()
            ->count();

        $legacyTransactionCount = $sales
            ->whereNull('transaction_id')
            ->count();

        return $transactionCount
            + $legacyTransactionCount;
    }
}   
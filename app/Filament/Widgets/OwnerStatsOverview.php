<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;

class OwnerStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = true;

    public ?string $filterType = 'date';

    public ?string $filterDate = null;

    public ?int $filterMonth = null;

    public ?int $filterYear = null;

    public static function canView(): bool
    {
        return auth()->user()?->isOwner() ?? false;
    }

    public function mount(): void
    {
        $now = now('Asia/Makassar');

        $this->filterDate =
            $now->toDateString();

        $this->filterMonth =
            $now->month;

        $this->filterYear =
            $now->year;
    }

    #[On('filter-updated')]
    public function updateFilter(
        string $type,
        ?string $date,
        ?int $month,
        ?int $year
    ): void {
        $this->filterType = $type;
        $this->filterDate = $date;
        $this->filterMonth = $month;
        $this->filterYear = $year;
    }

    protected function getStats(): array
    {
        [$start, $end] = $this->getRange();

        $sales = Sale::query()
            ->paid()
            ->whereBetween(
                'transaction_date',
                [
                    $start,
                    $end,
                ]
            )
            ->get([
                'id',
                'transaction_id',
                'transaction_date',
                'quantity',
                'total_price',
            ]);

        $label = $this->getFilterLabel();

        $totalRevenue = (float) $sales
            ->sum('total_price');

        $totalTransactions =
            $this->countTransactions(
                $sales
            );

        $totalItems = (int) $sales
            ->sum('quantity');

        return [
            Stat::make(
                "Pendapatan {$label}",
                'Rp ' . number_format(
                    $totalRevenue,
                    0,
                    ',',
                    '.'
                )
            )
                ->description(
                    'Total pendapatan transaksi lunas'
                )
                ->descriptionIcon(
                    'heroicon-m-arrow-trending-up'
                )
                ->color('success')
                ->chart(
                    $this->buildTrend(
                        $sales,
                        'total_price'
                    )
                )
                ->extraAttributes([
                    'class' =>
                        'stat-card-success',
                ]),

            Stat::make(
                "Transaksi {$label}",
                number_format(
                    $totalTransactions
                )
            )
                ->description(
                    'Jumlah nota transaksi berhasil'
                )
                ->descriptionIcon(
                    'heroicon-m-shopping-cart'
                )
                ->color('info')
                ->chart(
                    $this->buildTrend(
                        $sales,
                        'transactions'
                    )
                )
                ->extraAttributes([
                    'class' =>
                        'stat-card-info',
                ]),

            Stat::make(
                "Barang Terjual {$label}",
                number_format(
                    $totalItems
                )
            )
                ->description(
                    'Total kuantitas seluruh item'
                )
                ->descriptionIcon(
                    'heroicon-m-cube'
                )
                ->color('warning')
                ->chart(
                    $this->buildTrend(
                        $sales,
                        'quantity'
                    )
                )
                ->extraAttributes([
                    'class' =>
                        'stat-card-warning',
                ]),
        ];
    }

    private function getRange(): array
    {
        $timezone = 'Asia/Makassar';

        $year = (int) (
            $this->filterYear
            ?? now($timezone)->year
        );

        $month = (int) (
            $this->filterMonth
            ?? now($timezone)->month
        );

        return match ($this->filterType) {
            'month' => [
                Carbon::create(
                    $year,
                    $month,
                    1,
                    0,
                    0,
                    0,
                    $timezone
                )->startOfMonth(),

                Carbon::create(
                    $year,
                    $month,
                    1,
                    0,
                    0,
                    0,
                    $timezone
                )->endOfMonth(),
            ],

            'year' => [
                Carbon::create(
                    $year,
                    1,
                    1,
                    0,
                    0,
                    0,
                    $timezone
                )->startOfYear(),

                Carbon::create(
                    $year,
                    1,
                    1,
                    0,
                    0,
                    0,
                    $timezone
                )->endOfYear(),
            ],

            default => [
                Carbon::parse(
                    $this->filterDate
                        ?: now($timezone),
                    $timezone
                )->startOfDay(),

                Carbon::parse(
                    $this->filterDate
                        ?: now($timezone),
                    $timezone
                )->endOfDay(),
            ],
        };
    }

    private function buildTrend(
        Collection $sales,
        string $metric
    ): array {
        $grouped = $sales->groupBy(
            function (Sale $sale): string {
                $date = $sale
                    ->transaction_date
                    ->copy()
                    ->timezone(
                        'Asia/Makassar'
                    );

                return match (
                    $this->filterType
                ) {
                    'month' =>
                        $date->format('Y-m-d'),

                    'year' =>
                        $date->format('Y-m'),

                    default =>
                        $date->format('H'),
                };
            }
        );

        $keys = match (
            $this->filterType
        ) {
            'month' =>
                collect(
                    range(
                        1,
                        Carbon::create(
                            (int) $this->filterYear,
                            (int) $this->filterMonth,
                            1,
                            0,
                            0,
                            0,
                            'Asia/Makassar'
                        )->daysInMonth
                    )
                )->map(
                    fn (int $day): string =>
                        Carbon::create(
                            (int) $this->filterYear,
                            (int) $this->filterMonth,
                            $day,
                            0,
                            0,
                            0,
                            'Asia/Makassar'
                        )->format('Y-m-d')
                ),

            'year' =>
                collect(
                    range(1, 12)
                )->map(
                    fn (int $month): string =>
                        sprintf(
                            '%04d-%02d',
                            (int) $this->filterYear,
                            $month
                        )
                ),

            default =>
                collect(
                    range(0, 23)
                )->map(
                    fn (int $hour): string =>
                        sprintf(
                            '%02d',
                            $hour
                        )
                ),
        };

        return $keys
            ->map(
                function (
                    string $key
                ) use (
                    $grouped,
                    $metric
                ): float|int {
                    $bucket = $grouped->get(
                        $key,
                        collect()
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

    private function getFilterLabel(): string
    {
        $timezone = 'Asia/Makassar';

        return match (
            $this->filterType
        ) {
            'month' =>
                Carbon::create(
                    (int) $this->filterYear,
                    (int) $this->filterMonth,
                    1,
                    0,
                    0,
                    0,
                    $timezone
                )
                    ->locale('id')
                    ->isoFormat('MMMM Y'),

            'year' =>
                (string) $this->filterYear,

            default =>
                Carbon::parse(
                    $this->filterDate
                        ?: now($timezone),
                    $timezone
                )
                    ->locale('id')
                    ->isoFormat('D MMM Y'),
        };
    }
}
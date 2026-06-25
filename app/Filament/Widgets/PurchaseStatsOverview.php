<?php

namespace App\Filament\Widgets;

use App\Models\Purchase;
use App\Models\Sale;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use App\Models\DailyClosing;

class PurchaseStatsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan =
        'full';

    protected static bool $isLazy = true;

    public ?string $filterType = 'date';

    public ?string $filterDate = null;

    public ?int $filterMonth = null;

    public ?int $filterYear = null;

   public static function canView(): bool
{
    $user = auth()->user();

    return $user
        && ($user->isAdmin() || $user->isOwner());
}

    public function mount(): void
{
    $this->filterType = 'date';
    $this->filterDate = now()
        ->timezone('Asia/Makassar')
        ->toDateString();

    $this->filterMonth = now()
        ->timezone('Asia/Makassar')
        ->month;

    $this->filterYear = now()
        ->timezone('Asia/Makassar')
        ->year;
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
                [$start, $end]
            )
            ->get([
                'transaction_date',
                'total_price',
            ]);

        $purchases = Purchase::query()
            ->paid()
            ->whereBetween(
                'purchase_date',
                [$start, $end]
            )
            ->get([
                'purchase_date',
                'total_price',
            ]);

        $revenue = (float) $sales->sum(
            'total_price'
        );

        $expense = (float) $purchases->sum(
            'total_price'
        );

        $estimatedProfit =
            $revenue - $expense;

        $margin = $revenue > 0
            ? (
                $estimatedProfit
                / $revenue
            ) * 100
            : 0;

        $salesTrend = $this->buildTrend(
            $sales,
            'transaction_date'
        );

        $purchaseTrend = $this->buildTrend(
            $purchases,
            'purchase_date'
        );

        $profitTrend = collect($salesTrend)
            ->map(
                fn (
                    float|int $value,
                    int $index
                ): float =>
                    (float) $value
                    -
                    (float) (
                        $purchaseTrend[$index]
                        ?? 0
                    )
            )
            ->all();

        return [
           Stat::make(
    auth()->user()?->isAdmin()
        ? 'Pengeluaran Hari Ini'
        : 'Pembelian Bahan',
    'Rp ' . number_format(
        $expense,
        0,
        ',',
        '.'
    )
)
                ->description(
                    'Total pembelian berstatus lunas'
                )
                ->descriptionIcon(
                    'heroicon-m-arrow-trending-down'
                )
                ->color('danger')
                ->chart($purchaseTrend)
                ->extraAttributes([
                    'class' => 'stat-card-danger',
                ]),

      Stat::make(
    'Selisih Pendapatan & Pembelian',
    'Rp ' . number_format(
        $estimatedProfit,
        0,
        ',',
        '.'
    )
)
             ->description(
    'Pendapatan dikurangi pembelian lunas pada periode yang sama'
)
                ->descriptionIcon(
                    $estimatedProfit >= 0
                        ? 'heroicon-m-arrow-trending-up'
                        : 'heroicon-m-arrow-trending-down'
                )
                ->color(
                    $estimatedProfit >= 0
                        ? 'success'
                        : 'danger'
                )
                ->chart($profitTrend)
                ->extraAttributes([
                    'class' =>
                        $estimatedProfit >= 0
                            ? 'stat-card-success'
                            : 'stat-card-danger',
                ]),

          Stat::make(
    'Rasio Selisih Sementara',
    number_format(
        $margin,
        1,
        ',',
        '.'
    ) . '%'
)
                ->description(
    'Bukan laba bersih karena belum menghitung stok dan biaya lain'
)
                ->descriptionIcon(
                    'heroicon-m-calculator'
                )
                ->color(
                    $margin >= 20
                        ? 'success'
                        : (
                            $margin >= 0
                                ? 'warning'
                                : 'danger'
                        )
                )
                ->chart($profitTrend)
                ->extraAttributes([
                    'class' => 'stat-card-info',
                ]),
        ];
    }

  private function getRange(): array
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard Admin
    |--------------------------------------------------------------------------
    |
    | Admin menggunakan periode kas aktif agar sama dengan kartu pendapatan
    | pada dashboard.
    |
    */

    if (auth()->user()?->isAdmin()) {
        $lastClosing = DailyClosing::query()
            ->latest('id')
            ->first();

        $start = $lastClosing?->created_at
            ? $lastClosing->created_at->copy()
            : now('Asia/Makassar')->startOfDay();

        $end = now('Asia/Makassar');

        return [$start, $end];
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard Owner
    |--------------------------------------------------------------------------
    |
    | Owner tetap menggunakan filter tanggal, bulan, atau tahun.
    |
    */

    return match ($this->filterType) {
        'month' => [
            Carbon::create(
                (int) $this->filterYear,
                (int) $this->filterMonth,
                1,
                0,
                0,
                0,
                'Asia/Makassar'
            )->startOfMonth(),

            Carbon::create(
                (int) $this->filterYear,
                (int) $this->filterMonth,
                1,
                0,
                0,
                0,
                'Asia/Makassar'
            )->endOfMonth(),
        ],

        'year' => [
            Carbon::create(
                (int) $this->filterYear,
                1,
                1,
                0,
                0,
                0,
                'Asia/Makassar'
            )->startOfYear(),

            Carbon::create(
                (int) $this->filterYear,
                1,
                1,
                0,
                0,
                0,
                'Asia/Makassar'
            )->endOfYear(),
        ],

        default => [
            Carbon::parse(
                $this->filterDate ?: now('Asia/Makassar'),
                'Asia/Makassar'
            )->startOfDay(),

            Carbon::parse(
                $this->filterDate ?: now('Asia/Makassar'),
                'Asia/Makassar'
            )->endOfDay(),
        ],
    };
}
    private function buildTrend(
        Collection $records,
        string $dateColumn
    ): array {
        $grouped = $records->groupBy(
            function ($record) use (
                $dateColumn
            ): string {
                $date = Carbon::parse(
                    $record->{$dateColumn}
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

        $keys = match ($this->filterType) {
            'month' => collect(
                range(
                    1,
                    Carbon::create(
                        (int) $this->filterYear,
                        (int) $this->filterMonth,
                        1
                    )->daysInMonth
                )
            )->map(
                fn (int $day): string =>
                    Carbon::create(
                        (int) $this->filterYear,
                        (int) $this->filterMonth,
                        $day
                    )->format('Y-m-d')
            ),

            'year' => collect(
                range(1, 12)
            )->map(
                fn (int $month): string =>
                    sprintf(
                        '%04d-%02d',
                        (int) $this->filterYear,
                        $month
                    )
            ),

            default => collect(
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
                fn (string $key): float =>
                    (float) $grouped
                        ->get(
                            $key,
                            collect()
                        )
                        ->sum(
                            'total_price'
                        )
            )
            ->values()
            ->all();
    }
}
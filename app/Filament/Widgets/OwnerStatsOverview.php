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
protected int|string|array $columnSpan = 'full';
    public ?int $filterYear = null;

    public static function canView(): bool
    {
        return auth()->user()?->isOwner() ?? false;
    }

    public function mount(): void
    {
        $this->filterDate = now()->toDateString();
        $this->filterMonth = now()->month;
        $this->filterYear = now()->year;
    }

    #[On('filter-updated')]
    public function updateFilter(string $type, ?string $date, ?int $month, ?int $year): void
    {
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
            ->whereBetween('transaction_date', [$start, $end])
            ->get(['transaction_date', 'quantity', 'total_price']);

        $label = $this->getFilterLabel();

        return [
            Stat::make("Pendapatan {$label}", 'Rp ' . number_format($sales->sum('total_price'), 0, ',', '.'))
                ->description('Total transaksi berstatus lunas')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart($this->buildTrend($sales, 'total_price'))
                ->extraAttributes(['class' => 'stat-card-success']),

            Stat::make("Transaksi {$label}", number_format($sales->count()))
                ->description('Jumlah baris transaksi berhasil')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info')
                ->chart($this->buildTrend($sales, 'transactions'))
                ->extraAttributes(['class' => 'stat-card-info']),

            Stat::make("Barang Terjual {$label}", number_format($sales->sum('quantity')))
                ->description('Total kuantitas produk')
                ->descriptionIcon('heroicon-m-cube')
                ->color('warning')
                ->chart($this->buildTrend($sales, 'quantity'))
                ->extraAttributes(['class' => 'stat-card-warning']),
        ];
    }

    private function getRange(): array
    {
        return match ($this->filterType) {
            'month' => [
                Carbon::create((int) $this->filterYear, (int) $this->filterMonth, 1)->startOfMonth(),
                Carbon::create((int) $this->filterYear, (int) $this->filterMonth, 1)->endOfMonth(),
            ],
            'year' => [
                Carbon::create((int) $this->filterYear, 1, 1)->startOfYear(),
                Carbon::create((int) $this->filterYear, 1, 1)->endOfYear(),
            ],
            default => [
                Carbon::parse($this->filterDate ?: now())->startOfDay(),
                Carbon::parse($this->filterDate ?: now())->endOfDay(),
            ],
        };
    }

    private function buildTrend(Collection $sales, string $metric): array
    {
        $grouped = $sales->groupBy(function (Sale $sale): string {
            return match ($this->filterType) {
                'month' => $sale->transaction_date->format('Y-m-d'),
                'year' => $sale->transaction_date->format('Y-m'),
                default => $sale->transaction_date->format('H'),
            };
        });

        $keys = match ($this->filterType) {
            'month' => collect(range(1, Carbon::create((int) $this->filterYear, (int) $this->filterMonth, 1)->daysInMonth))
                ->map(fn (int $day): string => Carbon::create((int) $this->filterYear, (int) $this->filterMonth, $day)->format('Y-m-d')),
            'year' => collect(range(1, 12))
                ->map(fn (int $month): string => sprintf('%04d-%02d', (int) $this->filterYear, $month)),
            default => collect(range(0, 23))->map(fn (int $hour): string => sprintf('%02d', $hour)),
        };

        return $keys->map(function (string $key) use ($grouped, $metric): float|int {
            $bucket = $grouped->get($key, collect());

            return match ($metric) {
                'transactions' => $bucket->count(),
                'quantity' => (int) $bucket->sum('quantity'),
                default => (float) $bucket->sum('total_price'),
            };
        })->values()->all();
    }

    private function getFilterLabel(): string
    {
        return match ($this->filterType) {
            'month' => Carbon::create((int) $this->filterYear, (int) $this->filterMonth, 1)->locale('id')->isoFormat('MMMM Y'),
            'year' => (string) $this->filterYear,
            default => Carbon::parse($this->filterDate ?: now())->locale('id')->isoFormat('D MMM Y'),
        };
    }
}

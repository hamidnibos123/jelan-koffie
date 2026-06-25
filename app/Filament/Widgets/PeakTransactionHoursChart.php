<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Livewire\Attributes\On;

class PeakTransactionHoursChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Jam Transaksi';

    protected static ?string $description = 'Jumlah transaksi lunas pada setiap jam operasional.';

    protected static string $color = 'warning';

    protected static ?int $sort = 5;
protected int|string|array $columnSpan = [
    'md' => 2,
    'xl' => 4,
];

protected static ?string $maxHeight = '310px';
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

    protected function getData(): array
    {
        [$start, $end] = $this->range();
        $hourly = Sale::query()
            ->paid()
            ->whereBetween('transaction_date', [$start, $end])
            ->get(['transaction_date'])
            ->groupBy(fn (Sale $sale): int => (int) $sale->transaction_date->format('H'))
            ->map->count();

        $hours = collect(range(0, 23));

        return [
            'datasets' => [[
                'label' => 'Transaksi',
                'data' => $hours->map(fn (int $hour): int => (int) ($hourly[$hour] ?? 0))->all(),
                'backgroundColor' => 'rgba(200, 149, 108, 0.72)',
                'borderColor' => 'rgba(111, 78, 55, 1)',
                'borderWidth' => 1,
                'borderRadius' => 7,
                'borderSkipped' => false,
            ]],
            'labels' => $hours->map(fn (int $hour): string => sprintf('%02d:00', $hour))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => ['display' => false],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                ],
                'x' => [
                    'grid' => ['display' => false],
                ],
            ],
        ];
    }

    private function range(): array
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
}

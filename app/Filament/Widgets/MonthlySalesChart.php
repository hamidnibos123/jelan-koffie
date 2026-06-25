<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;

class MonthlySalesChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Pendapatan';

    protected static ?string $description = 'Pergerakan pendapatan sesuai periode filter.';

    protected static string $color = 'info';

    protected static ?int $sort = 4;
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
        return match ($this->filterType) {
            'month' => $this->dailyData(),
            'year' => $this->monthlyData(),
            default => $this->hourlyData(),
        };
    }

    private function hourlyData(): array
    {
        $date = Carbon::parse($this->filterDate ?: now());
        $sales = $this->salesBetween($date->copy()->startOfDay(), $date->copy()->endOfDay());
        $grouped = $sales->groupBy(fn (Sale $sale): int => (int) $sale->transaction_date->format('H'));
        $labels = collect(range(0, 23))->map(fn (int $hour): string => sprintf('%02d:00', $hour));
        $data = collect(range(0, 23))->map(fn (int $hour): float => (float) $grouped->get($hour, collect())->sum('total_price'));

        return $this->dataset('Pendapatan per jam', $labels->all(), $data->all());
    }

    private function dailyData(): array
    {
        $month = Carbon::create((int) $this->filterYear, (int) $this->filterMonth, 1);
        $sales = $this->salesBetween($month->copy()->startOfMonth(), $month->copy()->endOfMonth());
        $grouped = $sales->groupBy(fn (Sale $sale): int => $sale->transaction_date->day);
        $days = collect(range(1, $month->daysInMonth));

        return $this->dataset(
            'Pendapatan per hari',
            $days->map(fn (int $day): string => sprintf('%02d', $day))->all(),
            $days->map(fn (int $day): float => (float) $grouped->get($day, collect())->sum('total_price'))->all()
        );
    }

    private function monthlyData(): array
    {
        $year = (int) $this->filterYear;
        $sales = $this->salesBetween(
            Carbon::create($year, 1, 1)->startOfYear(),
            Carbon::create($year, 1, 1)->endOfYear()
        );
        $grouped = $sales->groupBy(fn (Sale $sale): int => $sale->transaction_date->month);
        $months = collect(range(1, 12));

        return $this->dataset(
            'Pendapatan per bulan',
            $months->map(fn (int $month): string => Carbon::create($year, $month, 1)->locale('id')->isoFormat('MMM'))->all(),
            $months->map(fn (int $month): float => (float) $grouped->get($month, collect())->sum('total_price'))->all()
        );
    }

    private function salesBetween(Carbon $start, Carbon $end): Collection
    {
        return Sale::query()
            ->paid()
            ->whereBetween('transaction_date', [$start, $end])
            ->get(['transaction_date', 'total_price']);
    }

    private function dataset(string $label, array $labels, array $data): array
    {
        return [
            'datasets' => [[
                'label' => $label,
                'data' => $data,
                'borderColor' => 'rgba(111, 78, 55, 1)',
                'backgroundColor' => 'rgba(200, 149, 108, 0.18)',
                'fill' => true,
                'tension' => 0.38,
                'pointRadius' => 2,
                'pointHoverRadius' => 5,
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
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
                ],
            ],
        ];
    }
}

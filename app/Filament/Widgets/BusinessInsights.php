<?php

namespace App\Filament\Widgets;

use App\Models\DailyClosing;
use App\Models\Sale;
use Carbon\Carbon;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class BusinessInsights extends Widget
{
    protected static string $view = 'filament.widgets.business-insights';

    protected static ?int $sort = 99;

    protected int|string|array $columnSpan = 'full';
    private const HISTORY_MONTHS = 6;

    private const HISTORY_WEEKS = 8;

    private const Z_THRESHOLD = 1.96;

    private const MIN_PEAK_TRANSACTIONS = 5;

    private const MIN_TREND_UNIT_INCREASE = 3;

    public ?string $filterType = 'date';

    public ?string $filterDate = null;

    public ?int $filterMonth = null;

    public ?int $filterYear = null;

    public function mount(): void
    {
        $this->filterDate = now()->toDateString();
        $this->filterMonth = now()->month;
        $this->filterYear = now()->year;
    }

    #[On('filter-updated')]
    public function updateFilter(
        string $type,
        ?string $date,
        ?int $month,
        ?int $year
    ): void {
        $this->filterType = in_array($type, ['date', 'month', 'year'], true)
            ? $type
            : 'date';
        $this->filterDate = $date ?: now()->toDateString();
        $this->filterMonth = $month ?: now()->month;
        $this->filterYear = $year ?: now()->year;
    }

   public static function canView(): bool
{
    return false;
}
//  public static function canView(): bool
//     {
//         return Auth::user()?->isOwner() ?? false;
//     }

    public function getInsights(): array
    {
        return collect([
            $this->getClosingNoteInsight(),
            $this->getRevenueInsight(),
            $this->getProductTrendInsight(),
            $this->getWeeklyPerformanceInsight(),
            $this->getPeakHourInsight(),
            $this->getDailyPatternInsight(),
        ])->filter()->values()->all();
    }

    private function filteredSalesQuery(): Builder
    {
        [$start, $end] = $this->filterRange();

        return Sale::query()
            ->paid()
            ->whereBetween('transaction_date', [$start, $end]);
    }

    private function filterRange(): array
    {
        return match ($this->filterType) {
            'date' => [
                $this->safeFilterDate()->startOfDay(),
                $this->safeFilterDate()->endOfDay(),
            ],
            'month' => [
                Carbon::create($this->safeFilterYear(), $this->safeFilterMonth(), 1)->startOfMonth(),
                Carbon::create($this->safeFilterYear(), $this->safeFilterMonth(), 1)->endOfMonth(),
            ],
            'year' => [
                Carbon::create($this->safeFilterYear(), 1, 1)->startOfYear(),
                Carbon::create($this->safeFilterYear(), 1, 1)->endOfYear(),
            ],
            default => [now()->startOfDay(), now()->endOfDay()],
        };
    }

    private function dailyPatternRange(): array
    {
        if ($this->filterType === 'date') {
            $date = $this->safeFilterDate();

            return [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()];
        }

        return $this->filterRange();
    }

    private function referenceDate(): Carbon
    {
        $reference = match ($this->filterType) {
            'date' => $this->safeFilterDate()->endOfDay(),
            'month' => Carbon::create(
                $this->safeFilterYear(),
                $this->safeFilterMonth(),
                1
            )->endOfMonth(),
            'year' => Carbon::create($this->safeFilterYear(), 12, 31)->endOfDay(),
            default => now(),
        };

        return $reference->isFuture() ? now() : $reference;
    }

    private function safeFilterDate(): Carbon
    {
        try {
            return Carbon::parse($this->filterDate ?: now()->toDateString());
        } catch (\Throwable) {
            return now();
        }
    }

    private function safeFilterMonth(): int
    {
        return min(max((int) ($this->filterMonth ?: now()->month), 1), 12);
    }

    private function safeFilterYear(): int
    {
        return min(max((int) ($this->filterYear ?: now()->year), 2000), 2100);
    }

    private function calculateMean(array $values): float
    {
        return $values === [] ? 0.0 : array_sum($values) / count($values);
    }

    private function calculateStandardDeviation(array $values): float
    {
        if (count($values) <= 1) {
            return 0.0;
        }

        $mean = $this->calculateMean($values);
        $sumSquaredDifferences = array_sum(array_map(
            fn (float $value): float => ($value - $mean) ** 2,
            $values
        ));

        return sqrt($sumSquaredDifferences / (count($values) - 1));
    }

    private function calculateZScore(float $value, float $mean, float $standardDeviation): float
    {
        return $standardDeviation > 0
            ? ($value - $mean) / $standardDeviation
            : 0.0;
    }

    private function buildComparableMonthlyPeriods(int $historicalMonths): array
    {
        $referenceDate = $this->referenceDate();
        $periods = [];

        for ($offset = $historicalMonths; $offset >= 0; $offset--) {
            $month = $referenceDate->copy()->subMonthsNoOverflow($offset);
            $comparisonDay = min($referenceDate->day, $month->daysInMonth);

            $periods[] = [
                'key' => $month->format('Y-m'),
                'start' => $month->copy()->startOfMonth()->startOfDay(),
                'end' => $month->copy()
                    ->day($comparisonDay)
                    ->setTime(
                        $referenceDate->hour,
                        $referenceDate->minute,
                        $referenceDate->second
                    ),
            ];
        }

        return $periods;
    }

    private function buildComparableWeeklyPeriods(int $historicalWeeks): array
    {
        $referenceDate = $this->referenceDate();
        $currentWeekStart = $referenceDate->copy()->startOfWeek();
        $elapsedSeconds = $currentWeekStart->diffInSeconds($referenceDate);
        $periods = [];

        for ($offset = $historicalWeeks; $offset >= 0; $offset--) {
            $start = $currentWeekStart->copy()->subWeeks($offset);

            $periods[] = [
                'key' => $start->format('Y-m-d'),
                'start' => $start,
                'end' => $start->copy()->addSeconds($elapsedSeconds),
            ];
        }

        return $periods;
    }

    private function loadSalesForPeriods(array $periods, array $columns): Collection
    {
        $firstPeriod = $periods[0];
        $lastPeriod = $periods[array_key_last($periods)];

        return Sale::query()
            ->paid()
            ->whereBetween('transaction_date', [
                $firstPeriod['start'],
                $lastPeriod['end'],
            ])
            ->get($columns);
    }

    private function periodTotals(Collection $sales, array $periods, string $column): array
    {
        return collect($periods)
            ->map(function (array $period) use ($sales, $column): float {
                return (float) $sales
                    ->filter(fn (Sale $sale): bool => $sale->transaction_date->between(
                        $period['start'],
                        $period['end']
                    ))
                    ->sum($column);
            })
            ->values()
            ->all();
    }

    private function getRevenueInsight(): ?array
    {
        $periods = $this->buildComparableMonthlyPeriods(self::HISTORY_MONTHS);
        $sales = $this->loadSalesForPeriods($periods, ['transaction_date', 'total_price']);
        $series = $this->periodTotals($sales, $periods, 'total_price');
        $historicalSales = array_slice($series, 0, -1);
        $currentSales = (float) end($series);

        if (count(array_filter($historicalSales, fn (float $value): bool => $value > 0)) < 3) {
            return null;
        }

        $mean = $this->calculateMean($historicalSales);
        $standardDeviation = $this->calculateStandardDeviation($historicalSales);
        $monthLabel = $this->referenceDate()->locale('id')->isoFormat('MMMM Y');

        if ($standardDeviation <= 0.0) {
            if ($currentSales === $mean) {
                return [
                    'type' => 'info',
                    'title' => 'Pendapatan Stabil',
                    'message' => "Pendapatan {$monthLabel} sebesar Rp " . number_format($currentSales, 0, ',', '.') . ' sama dengan pola historis yang stabil.',
                    'recommendation' => 'Pertahankan konsistensi operasional dan kualitas pelayanan.',
                ];
            }

            $isGrowing = $currentSales > $mean;

            return [
                'type' => $isGrowing ? 'success' : 'warning',
                'title' => $isGrowing ? 'Pendapatan Bulanan Meningkat' : 'Pendapatan Bulanan Menurun',
                'message' => "Pendapatan {$monthLabel} sebesar Rp " . number_format($currentSales, 0, ',', '.') . ($isGrowing ? ' lebih tinggi' : ' lebih rendah') . ' daripada nilai historis yang stabil.',
                'recommendation' => $isGrowing
                    ? 'Pertahankan strategi yang memberikan hasil positif.'
                    : 'Evaluasi promosi, harga, stok, dan kondisi operasional.',
            ];
        }

        $zScore = $this->calculateZScore($currentSales, $mean, $standardDeviation);

        if ($zScore > self::Z_THRESHOLD) {
            return [
                'type' => 'success',
                'title' => 'Pendapatan Bulanan Meningkat',
                'message' => "Pendapatan {$monthLabel} sebesar Rp " . number_format($currentSales, 0, ',', '.') . ' berada di atas pola historis pada rentang hari yang sama.',
                'recommendation' => 'Pertahankan strategi yang berjalan dan pastikan stok tetap memadai.',
            ];
        }

        if ($zScore < -self::Z_THRESHOLD) {
            return [
                'type' => 'warning',
                'title' => 'Pendapatan Bulanan Menurun',
                'message' => "Pendapatan {$monthLabel} sebesar Rp " . number_format($currentSales, 0, ',', '.') . ' berada di bawah pola historis pada rentang hari yang sama.',
                'recommendation' => 'Evaluasi promosi, harga, ketersediaan menu, dan aktivitas operasional.',
            ];
        }

        return [
            'type' => 'info',
            'title' => 'Pendapatan Masih Stabil',
            'message' => "Pendapatan {$monthLabel} sebesar Rp " . number_format($currentSales, 0, ',', '.') . ' masih berada dalam rentang pola historis.',
            'recommendation' => 'Lanjutkan pemantauan dan pertahankan konsistensi operasional.',
        ];
    }

    private function getProductTrendInsight(): ?array
    {
        $periods = $this->buildComparableMonthlyPeriods(self::HISTORY_MONTHS);
        $sales = Sale::query()
            ->with('menu:id,name')
            ->paid()
            ->whereNotNull('menu_id')
            ->whereBetween('transaction_date', [
                $periods[0]['start'],
                $periods[array_key_last($periods)]['end'],
            ])
            ->get(['menu_id', 'transaction_date', 'quantity']);

        $bestTrend = null;

        foreach ($sales->groupBy('menu_id') as $menuId => $menuSales) {
            $series = $this->periodTotals($menuSales, $periods, 'quantity');
            $historicalSales = array_slice($series, 0, -1);
            $currentSales = (float) end($series);

            if (count(array_filter($historicalSales, fn (float $value): bool => $value > 0)) < 3) {
                continue;
            }

            $mean = $this->calculateMean($historicalSales);
            $standardDeviation = $this->calculateStandardDeviation($historicalSales);

            if ($standardDeviation > 0) {
                $score = $this->calculateZScore($currentSales, $mean, $standardDeviation);
                $qualifies = $score > self::Z_THRESHOLD;
            } else {
                $minimumIncrease = max(self::MIN_TREND_UNIT_INCREASE, $mean * 0.20);
                $qualifies = ($currentSales - $mean) >= $minimumIncrease;
                $score = $qualifies ? PHP_FLOAT_MAX : 0.0;
            }

            if (! $qualifies || ($bestTrend !== null && $score <= $bestTrend['score'])) {
                continue;
            }

            $bestTrend = [
                'menu_name' => $menuSales->first()?->menu?->name ?? 'Menu',
                'current_sales' => (int) round($currentSales),
                'score' => $score,
            ];
        }

        if (! $bestTrend) {
            return null;
        }

        return [
            'type' => 'info',
            'title' => 'Menu Sedang Tren',
            'message' => sprintf(
                '%s terjual %d unit dan meningkat jauh di atas pola historis pada rentang hari yang sama.',
                $bestTrend['menu_name'],
                $bestTrend['current_sales']
            ),
            'recommendation' => 'Pastikan bahan baku tersedia dan pertimbangkan menonjolkan menu ini pada promosi.',
        ];
    }

    private function getWeeklyPerformanceInsight(): ?array
    {
        $periods = $this->buildComparableWeeklyPeriods(self::HISTORY_WEEKS);
        $sales = $this->loadSalesForPeriods($periods, ['transaction_date', 'total_price']);
        $series = $this->periodTotals($sales, $periods, 'total_price');
        $historicalSales = array_slice($series, 0, -1);
        $currentSales = (float) end($series);

        if (count(array_filter($historicalSales, fn (float $value): bool => $value > 0)) < 3) {
            return null;
        }

        $mean = $this->calculateMean($historicalSales);
        $standardDeviation = $this->calculateStandardDeviation($historicalSales);
        $isSignificantDrop = $standardDeviation > 0
            ? $this->calculateZScore($currentSales, $mean, $standardDeviation) < -self::Z_THRESHOLD
            : $currentSales < $mean;

        if (! $isSignificantDrop) {
            return null;
        }

        return [
            'type' => 'danger',
            'title' => 'Penjualan Mingguan Menurun',
            'message' => 'Pendapatan minggu berjalan sebesar Rp ' . number_format($currentSales, 0, ',', '.') . ' berada di bawah pola historis pada durasi minggu yang sama.',
            'recommendation' => 'Periksa menu, harga, pelayanan, stok, dan aktivitas promosi.',
        ];
    }

    private function getPeakHourInsight(): ?array
    {
        $peakHour = $this->filteredSalesQuery()
            ->get(['id', 'transaction_date'])
            ->groupBy(fn (Sale $sale): int => (int) $sale->transaction_date->format('H'))
            ->map->count()
            ->sortDesc()
            ->first();

        if (! $peakHour || $peakHour < self::MIN_PEAK_TRANSACTIONS) {
            return null;
        }

        $hourlyCounts = $this->filteredSalesQuery()
            ->get(['id', 'transaction_date'])
            ->groupBy(fn (Sale $sale): int => (int) $sale->transaction_date->format('H'))
            ->map->count()
            ->sortDesc();
        $startHour = (int) $hourlyCounts->keys()->first();

        return [
            'type' => 'success',
            'title' => 'Jam Puncak Operasional',
            'message' => sprintf(
                'Pukul %02d:00–%02d:00 merupakan jam tersibuk dengan %d transaksi.',
                $startHour,
                ($startHour + 1) % 24,
                $hourlyCounts->first()
            ),
            'recommendation' => 'Pastikan jumlah staf, bahan baku, dan kesiapan pelayanan mencukupi pada jam ini.',
        ];
    }

    private function getDailyPatternInsight(): ?array
    {
        [$start, $end] = $this->dailyPatternRange();

        $dailyTotals = Sale::query()
            ->paid()
            ->whereBetween('transaction_date', [$start, $end])
            ->get(['transaction_date', 'total_price'])
            ->groupBy(fn (Sale $sale): string => $sale->transaction_date->toDateString())
            ->map(fn (Collection $sales): array => [
                'day_number' => $sales->first()->transaction_date->dayOfWeek,
                'total' => (float) $sales->sum('total_price'),
            ]);

        $averages = $dailyTotals
            ->groupBy('day_number')
            ->map(fn (Collection $days): float => (float) $days->avg('total'))
            ->sortDesc();

        if ($averages->count() < 2) {
            return null;
        }

        $dayNames = [
            Carbon::SUNDAY => 'Minggu',
            Carbon::MONDAY => 'Senin',
            Carbon::TUESDAY => 'Selasa',
            Carbon::WEDNESDAY => 'Rabu',
            Carbon::THURSDAY => 'Kamis',
            Carbon::FRIDAY => 'Jumat',
            Carbon::SATURDAY => 'Sabtu',
        ];

        $bestDayNumber = (int) $averages->keys()->first();
        $worstDayNumber = (int) $averages->keys()->last();

        return [
            'type' => 'info',
            'title' => 'Pola Penjualan Harian',
            'message' => sprintf(
                '%s memiliki rata-rata pendapatan harian tertinggi sebesar Rp %s. %s memiliki rata-rata terendah.',
                $dayNames[$bestDayNumber],
                number_format((float) $averages->first(), 0, ',', '.'),
                $dayNames[$worstDayNumber]
            ),
            'recommendation' => "Pertimbangkan promosi khusus pada hari {$dayNames[$worstDayNumber]} untuk meningkatkan kunjungan.",
        ];
    }

    private function getClosingNoteInsight(): ?array
    {
        $referenceDate = $this->referenceDate();
        $lastClosing = DailyClosing::query()
            ->whereDate('closing_date', $referenceDate->toDateString())
            ->whereNotNull('notes')
            ->where('notes', '!=', '')
            ->latest('id')
            ->first();

        if (! $lastClosing) {
            return null;
        }

        return [
            'type' => 'closing_note',
            'title' => 'Pesan Admin',
            'message' => $lastClosing->notes,
            'recommendation' => sprintf(
                'Hari operasional #%s • %s',
                $lastClosing->operating_day,
                $lastClosing->closing_date->locale('id')->isoFormat('D MMMM Y')
            ),
        ];
    }
}

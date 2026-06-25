<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

class BestSellingMenuChart extends ChartWidget
{
    protected static ?string $heading = '10 Menu Terlaris';

    protected static ?string $description =
        'Peringkat menu berdasarkan jumlah item yang terjual sesuai periode filter.';

    protected static string $color = 'success';
protected int|string|array $columnSpan = [
    'md' => 2,
    'xl' => 4,
];

protected static ?string $maxHeight = '310px';
    protected static ?int $sort = 3;

    protected static bool $isLazy = true;


    /*
    |--------------------------------------------------------------------------
    | Nama tabel, kolom, dan alias
    |--------------------------------------------------------------------------
    */

    private const TABLE_MENUS = 'menus';

    private const COL_SALE_MENU_ID = 'sales.menu_id';

    private const COL_MENU_ID = 'menus.id';

    private const COL_MENU_NAME = 'menus.name';

    private const COL_PAYMENT_STATUS = 'sales.payment_status';

    private const COL_TRANSACTION_DATE = 'sales.transaction_date';

    private const COL_QUANTITY = 'sales.quantity';

    private const ALIAS_TOTAL_SOLD = 'total_sold';

    /*
    |--------------------------------------------------------------------------
    | Filter dashboard
    |--------------------------------------------------------------------------
    */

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

    public static function canView(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        return $user?->isOwner() ?? false;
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

    /*
    |--------------------------------------------------------------------------
    | Data grafik
    |--------------------------------------------------------------------------
    */

    protected function getData(): array
    {
        $query = Sale::query()
            ->where(self::COL_PAYMENT_STATUS, 'paid');

        match ($this->filterType) {
            'date' => $query->whereDate(
                self::COL_TRANSACTION_DATE,
                $this->filterDate
            ),

            'month' => $query
                ->whereMonth(
                    self::COL_TRANSACTION_DATE,
                    $this->filterMonth
                )
                ->whereYear(
                    self::COL_TRANSACTION_DATE,
                    $this->filterYear
                ),

            'year' => $query->whereYear(
                self::COL_TRANSACTION_DATE,
                $this->filterYear
            ),

            default => $query->whereDate(
                self::COL_TRANSACTION_DATE,
                now()->toDateString()
            ),
        };

        $bestSelling = $query
            ->join(
                self::TABLE_MENUS,
                self::COL_SALE_MENU_ID,
                '=',
                self::COL_MENU_ID
            )
            ->select([
                self::COL_MENU_NAME,
                DB::raw(
                    'SUM(' . self::COL_QUANTITY . ') AS ' .
                    self::ALIAS_TOTAL_SOLD
                ),
            ])
            ->groupBy(
                self::COL_MENU_ID,
                self::COL_MENU_NAME
            )
            ->orderByDesc(self::ALIAS_TOTAL_SOLD)
            ->limit(10)
            ->get();

        $labels = [];
        $data = [];

        foreach ($bestSelling as $sale) {
            $labels[] = (string) $sale->getAttribute('name');

            $data[] = (int) $sale->getAttribute(
                self::ALIAS_TOTAL_SOLD
            );
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Terjual',

                    'data' => $data,

                    'backgroundColor' => 'rgba(34, 197, 94, 0.75)',

                    'borderColor' => 'rgba(34, 197, 94, 1)',

                    'hoverBackgroundColor' => 'rgba(34, 197, 94, 0.9)',

                    'hoverBorderColor' => 'rgba(22, 163, 74, 1)',

                    'borderWidth' => 1,

                    'borderRadius' => 7,

                    'borderSkipped' => false,

                    'maxBarThickness' => 48,
                ],
            ],

            'labels' => $labels,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Jenis dan tampilan grafik
    |--------------------------------------------------------------------------
    */

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,

            'maintainAspectRatio' => false,

            'interaction' => [
                'mode' => 'index',
                'intersect' => false,
            ],

            'plugins' => [
                'legend' => [
                    'display' => false,
                ],

                'tooltip' => [
                    'displayColors' => false,

                    'backgroundColor' => 'rgba(17, 24, 39, 0.95)',

                    'titleColor' => '#ffffff',

                    'bodyColor' => '#ffffff',

                    'padding' => 12,

                    'cornerRadius' => 8,
                ],
            ],

            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],

                    'ticks' => [
                        'autoSkip' => false,

                        'maxRotation' => 40,

                        'minRotation' => 40,

                        'font' => [
                            'size' => 11,
                        ],
                    ],
                ],

                'y' => [
                    'beginAtZero' => true,

                    'grid' => [
                        'color' => 'rgba(148, 163, 184, 0.15)',
                    ],

                    'ticks' => [
                        'precision' => 0,

                        'font' => [
                            'size' => 11,
                        ],
                    ],
                ],
            ],
        ];
    }
}
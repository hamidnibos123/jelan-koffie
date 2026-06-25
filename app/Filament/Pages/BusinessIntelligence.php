<?php

namespace App\Filament\Pages;

use App\Models\DailyClosing;
use App\Models\Purchase;
use App\Models\Sale;
use App\Services\BiPresentationBuilder;
use App\Services\BiTrendAnalyzer;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Throwable;

class BusinessIntelligence extends Page implements HasForms
{
    use InteractsWithForms;

    private const TIMEZONE = 'Asia/Makassar';

    /**
     * Ambang perubahan yang dianggap cukup berarti.
     *
     * Nilai ini adalah aturan bisnis yang dapat diubah
     * sesuai hasil validasi dengan Owner.
     */
    private const SIGNIFICANT_GROWTH = 10.0;

    /**
     * Perubahan rasio pembelian dalam satuan percentage point.
     */
    private const PURCHASE_RATIO_THRESHOLD = 5.0;

    protected static ?string $title =
        'Business Intelligence Center';

    protected static ?string $navigationLabel =
        'Business Intelligence';

    protected static ?string $navigationIcon =
        'heroicon-o-sparkles';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug =
        'business-intelligence';

    protected static string $view =
        'filament.pages.business-intelligence';

    public ?array $data = [];

    public array $analysis = [];

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user !== null
            && $user->isOwner();
    }

    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();

        return $user !== null
            && $user->isOwner();
    }

    public function mount(): void
    {
        $now = now(self::TIMEZONE);

        $this->form->fill([
            'filter_type' => 'month',
            'filter_date' => $now->toDateString(),
            'filter_month' => $now->month,
            'filter_year' => $now->year,
            'start_date' => $now
                ->copy()
                ->startOfMonth()
                ->toDateString(),
            'end_date' => $now
                ->copy()
                ->endOfMonth()
                ->toDateString(),
        ]);

        $this->refreshAnalysis();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(
                    'Periode Analisis'
                )
                    ->description(
                        'Pilih periode yang akan dianalisis dan dibandingkan dengan periode sebelumnya.'
                    )
                    ->icon('heroicon-o-funnel')
                    ->schema([
                        Forms\Components\Select::make(
                            'filter_type'
                        )
                            ->label('Jenis Periode')
                            ->options([
                                'date' => 'Harian',
                                'month' => 'Bulanan',
                                'year' => 'Tahunan',
                                'range' => 'Rentang Tanggal',
                            ])
                            ->default('month')
                            ->required()
                            ->native(false)
                            ->live(),

                        Forms\Components\DatePicker::make(
                            'filter_date'
                        )
                            ->label('Tanggal')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->visible(
                                fn (callable $get): bool => $get('filter_type') === 'date'
                            )
                            ->required(
                                fn (callable $get): bool => $get('filter_type') === 'date'
                            ),

                        Forms\Components\Select::make(
                            'filter_month'
                        )
                            ->label('Bulan')
                            ->options(
                                self::monthOptions()
                            )
                            ->native(false)
                            ->searchable()
                            ->visible(
                                fn (callable $get): bool => $get('filter_type') === 'month'
                            )
                            ->required(
                                fn (callable $get): bool => $get('filter_type') === 'month'
                            ),

                        Forms\Components\Select::make(
                            'filter_year'
                        )
                            ->label('Tahun')
                            ->options(
                                self::yearOptions()
                            )
                            ->native(false)
                            ->searchable()
                            ->visible(
                                fn (callable $get): bool => in_array(
                                    $get('filter_type'),
                                    [
                                        'month',
                                        'year',
                                    ],
                                    true
                                )
                            )
                            ->required(
                                fn (callable $get): bool => in_array(
                                    $get('filter_type'),
                                    [
                                        'month',
                                        'year',
                                    ],
                                    true
                                )
                            ),

                        Forms\Components\DatePicker::make(
                            'start_date'
                        )
                            ->label('Tanggal Mulai')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->visible(
                                fn (callable $get): bool => $get('filter_type') === 'range'
                            )
                            ->required(
                                fn (callable $get): bool => $get('filter_type') === 'range'
                            ),

                        Forms\Components\DatePicker::make(
                            'end_date'
                        )
                            ->label('Tanggal Akhir')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->visible(
                                fn (callable $get): bool => $get('filter_type') === 'range'
                            )
                            ->required(
                                fn (callable $get): bool => $get('filter_type') === 'range'
                            )
                            ->afterOrEqual('start_date'),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 3,
                    ]),
            ])
            ->statePath('data');
    }

    public function refreshAnalysis(): void
    {
        try {
            $filters = $this->form->getState();

            $this->analysis =
                $this->buildAnalysis($filters);
        } catch (Throwable $exception) {
            report($exception);

            $this->analysis = [];

            Notification::make()
                ->danger()
                ->title('Analisis gagal dimuat')
                ->body(
                    app()->isLocal()
                        ? $exception->getMessage()
                        : 'Terjadi kesalahan ketika memproses data Business Intelligence.'
                )
                ->persistent()
                ->send();
        }
    }

    public function exportPdf()
    {
        try {
            /*
             * Ambil filter terbaru dari form agar laporan PDF
             * selalu sesuai dengan periode yang sedang dipilih.
             */
            $filters = $this->form->getState();

            $analysis = $this->buildAnalysis(
                $filters
            );

            if (empty($analysis)) {
                Notification::make()
                    ->warning()
                    ->title('Analisis belum tersedia')
                    ->body(
                        'Proses analisis terlebih dahulu sebelum mengunduh laporan.'
                    )
                    ->send();

                return null;
            }

            /*
             * Samakan data halaman dengan data yang diekspor.
             */
            $this->analysis = $analysis;

            $generatedAt = now(
                self::TIMEZONE
            );

            $pdf = Pdf::loadView(
                'reports.business-intelligence-pdf',
                [
                    'analysis' => $analysis,

                    'generatedAt' => $generatedAt,

                    'generatedBy' => Auth::user()?->name
    ?? 'Owner',
                ]
            )->setPaper(
                'a4',
                'landscape'
            );

            $filename = sprintf(
                'laporan-business-intelligence-%s.pdf',
                $generatedAt->format(
                    'Y-m-d-His'
                )
            );

            return response()->streamDownload(
                fn () => print $pdf->output(),
                $filename
            );
        } catch (Throwable $exception) {
            report($exception);

            Notification::make()
                ->danger()
                ->title('Laporan BI gagal dibuat')
                ->body(
                    app()->isLocal()
                        ? $exception->getMessage()
                        : 'Terjadi kesalahan ketika membuat laporan Business Intelligence.'
                )
                ->persistent()
                ->send();

            return null;
        }
    }

    private function buildAnalysis(
        array $filters
    ): array {
        [
            $periodStart,
            $periodEnd,
        ] = $this->resolveRange($filters);

        [
            $previousStart,
            $previousEnd,
        ] = $this->resolvePreviousRange(
            $filters,
            $periodStart,
            $periodEnd
        );

        $isMonthToDate = $this->isCurrentMonthFilter(
            $filters
        );

        $comparisonInfo = $this->buildComparisonInfo(
            $filters,
            $isMonthToDate
        );

        $currentSales = $this->getSales(
            $periodStart,
            $periodEnd
        );

        $trendAnalysis = app(
            BiTrendAnalyzer::class
        )->analyze(
            $currentSales,
            $periodStart,
            $periodEnd
        );

        $previousSales = $this->getSales(
            $previousStart,
            $previousEnd
        );

        $currentPurchases = $this->getPurchases(
            $periodStart,
            $periodEnd
        );

        $previousPurchases = $this->getPurchases(
            $previousStart,
            $previousEnd
        );

        $currentMetrics = $this->buildMetrics(
            $currentSales,
            $currentPurchases
        );

        $previousMetrics = $this->buildMetrics(
            $previousSales,
            $previousPurchases
        );

        $menuPerformance =
            $this->buildMenuPerformance(
                $currentSales
            );

        $heatmap = $this->buildHeatmap(
            $currentSales
        );

        $insights = $this->buildInsights(
            currentMetrics: $currentMetrics,
            previousMetrics: $previousMetrics,
            menuPerformance: $menuPerformance,
            heatmap: $heatmap,
            periodStart: $periodStart,
            periodEnd: $periodEnd
        );

        $presentation = app(
            BiPresentationBuilder::class
        )->build(
            currentMetrics: $currentMetrics,
            previousMetrics: $previousMetrics,
            menuPerformance: $menuPerformance,
            heatmap: $heatmap,
            trendAnalysis: $trendAnalysis,
            insights: $insights
        );

        return [
            'period' => [
                'label' => $this->buildPeriodLabel(
                    $filters,
                    $periodStart,
                    $periodEnd
                ),

                'start' => $periodStart->format(
                    'd/m/Y H:i'
                ),

                'end' => $periodEnd->format(
                    'd/m/Y H:i'
                ),

                'previous_label' => sprintf(
                    '%s sampai %s',
                    $previousStart->format(
                        'd/m/Y'
                    ),
                    $previousEnd->format(
                        'd/m/Y'
                    )
                ),

                'is_month_to_date' => $isMonthToDate,

                'comparison_mode' => $comparisonInfo['mode'],

                'comparison_note' => $comparisonInfo['note'],
            ],

            'kpis' => $this->buildKpis(
                $currentMetrics,
                $previousMetrics
            ),

            'current_metrics' => $currentMetrics,

            'previous_metrics' => $previousMetrics,

            'trend_analysis' => $trendAnalysis,

            'decision_summary' => $presentation['decision_summary'],

            'supporting_data' => $presentation['supporting_data'],

            'data_readiness' => $presentation['data_readiness'],

            'insights' => $insights,

            'menu_performance' => $menuPerformance,

            'menu_matrix_counts' => collect($menuPerformance)
                ->countBy('matrix')
                ->all(),

            'heatmap' => $heatmap,

            'methods' => [
                [
                    'name' => 'Perbandingan Periode',

                    'purpose' => 'Mengukur pertumbuhan pendapatan, transaksi, item, pembelian, dan nilai rata-rata transaksi.',

                    'formula' => '(Nilai sekarang - nilai sebelumnya) ÷ nilai sebelumnya × 100%',
                ],

                [
                    'name' => 'Analisis Pareto / ABC',

                    'purpose' => 'Menentukan menu yang memberikan kontribusi terbesar terhadap pendapatan.',

                    'formula' => 'A: sekitar 80% kontribusi, B: sekitar 15% berikutnya, C: kontribusi sisanya.',
                ],

                [
                    'name' => 'Matriks Performa Menu',

                    'purpose' => 'Mengelompokkan menu berdasarkan jumlah terjual dan kontribusi pendapatan.',

                    'formula' => 'Perbandingan jumlah dan pendapatan menu terhadap median seluruh menu.',
                ],

                [
                    'name' => 'Distribusi Waktu Transaksi',

                    'purpose' => 'Mendeteksi hari dan jam dengan aktivitas transaksi tertinggi.',

                    'formula' => 'Jumlah nomor nota unik untuk setiap kombinasi hari dan jam.',
                ],
            ],
        ];
    }

    private function buildMetrics(
        Collection $sales,
        Collection $purchases
    ): array {
        $revenue = (float) $sales->sum(
            'total_price'
        );

        $transactions =
            $this->countTransactions(
                $sales
            );

        $items = (int) $sales->sum(
            'quantity'
        );

        $totalPurchases = (float) $purchases
            ->sum('total_price');

        $cashRevenue = (float) $sales
            ->where(
                'payment_method',
                'cash'
            )
            ->sum('total_price');

        $cashPurchases = (float) $purchases
            ->where(
                'payment_method',
                'cash'
            )
            ->sum('total_price');

        $averageTransaction = $transactions > 0
            ? $revenue / $transactions
            : 0;

        $purchaseRatio = $revenue > 0
            ? (
                $totalPurchases
                / $revenue
            ) * 100
            : 0;

        return [
            'revenue' => $revenue,

            'transactions' => $transactions,

            'items' => $items,

            'purchases' => $totalPurchases,

            'cash_revenue' => $cashRevenue,

            'cash_purchases' => $cashPurchases,

            'net_cash_flow' => $cashRevenue
                - $cashPurchases,

            'revenue_purchase_difference' => $revenue
                - $totalPurchases,

            'average_transaction' => $averageTransaction,

            'purchase_ratio' => $purchaseRatio,

            'detail_rows' => $sales->count(),

            'purchase_records' => $purchases->count(),
        ];
    }

    private function buildKpis(
        array $current,
        array $previous
    ): array {
        return [
            [
                'label' => 'Total Pendapatan',

                'value' => 'Rp '
                    .number_format(
                        $current['revenue'],
                        0,
                        ',',
                        '.'
                    ),

                'growth' => $this->calculateGrowth(
                    $current['revenue'],
                    $previous['revenue']
                ),

                'description' => 'Total subtotal seluruh item yang telah dibayar.',

                'icon' => 'heroicon-o-banknotes',

                'color' => '#10b981',

                'soft_color' => 'rgba(16, 185, 129, 0.12)',
            ],

            [
                'label' => 'Jumlah Nota',

                'value' => number_format(
                    $current['transactions']
                ),

                'growth' => $this->calculateGrowth(
                    $current['transactions'],
                    $previous['transactions']
                ),

                'description' => 'Dihitung berdasarkan nomor nota transaksi yang unik.',

                'icon' => 'heroicon-o-receipt-percent',

                'color' => '#3b82f6',

                'soft_color' => 'rgba(59, 130, 246, 0.12)',
            ],

            [
                'label' => 'Item Terjual',

                'value' => number_format(
                    $current['items']
                ),

                'growth' => $this->calculateGrowth(
                    $current['items'],
                    $previous['items']
                ),

                'description' => 'Total kuantitas seluruh menu yang terjual.',

                'icon' => 'heroicon-o-shopping-bag',

                'color' => '#f59e0b',

                'soft_color' => 'rgba(245, 158, 11, 0.12)',
            ],

            [
                'label' => 'Total Pembelian',

                'value' => 'Rp '
                .number_format(
                    $current['purchases'],
                    0,
                    ',',
                    '.'
                ),

                'growth' => $this->calculateGrowth(
                    $current['purchases'],
                    $previous['purchases']
                ),

                'description' => 'Total pembelian bahan dan kebutuhan operasional.',

                'icon' => 'heroicon-o-shopping-cart',

                'color' => '#f43f5e',

                'soft_color' => 'rgba(244, 63, 94, 0.12)',
            ],

            [
                'label' => 'Rata-rata Nilai Nota',

                'value' => 'Rp '
                .number_format(
                    $current[
                        'average_transaction'
                    ],
                    0,
                    ',',
                    '.'
                ),

                'growth' => $this->calculateGrowth(
                    $current[
                        'average_transaction'
                    ],
                    $previous[
                        'average_transaction'
                    ]
                ),

                'description' => 'Rata-rata pendapatan yang dihasilkan setiap nota.',

                'icon' => 'heroicon-o-calculator',

                'color' => '#8b5cf6',

                'soft_color' => 'rgba(139, 92, 246, 0.12)',
            ],

            [
                'label' => 'Rasio Pembelian',

                'value' => number_format(
                    $current['purchase_ratio'],
                    1,
                    ',',
                    '.'
                )
                .'%',

                'growth' => null,

                'comparison' => sprintf(
                    '%s%.1f poin dibanding periode sebelumnya',
                    (
                        $current['purchase_ratio']
                        - $previous['purchase_ratio']
                    ) >= 0
                        ? '+'
                        : '',
                    $current['purchase_ratio']
                    - $previous['purchase_ratio']
                ),

                'description' => 'Perbandingan total pembelian terhadap pendapatan.',

                'icon' => 'heroicon-o-scale',

                'color' => '#06b6d4',

                'soft_color' => 'rgba(6, 182, 212, 0.12)',
            ],
        ];
    }

    private function buildInsights(
        array $currentMetrics,
        array $previousMetrics,
        array $menuPerformance,
        array $heatmap,
        Carbon $periodStart,
        Carbon $periodEnd
    ): array {
        $insights = [];

        $revenueGrowth =
            $this->calculateGrowth(
                $currentMetrics['revenue'],
                $previousMetrics['revenue']
            );

        if ($revenueGrowth === null) {
            $insights[] = [
                'type' => 'info',

                'title' => 'Data Pembanding Pendapatan Belum Tersedia',

                'finding' => sprintf(
                    'Pendapatan periode ini tercatat sebesar Rp %s.',
                    number_format(
                        $currentMetrics['revenue'],
                        0,
                        ',',
                        '.'
                    )
                ),

                'evidence' => 'Periode sebelumnya belum memiliki nilai pendapatan yang dapat digunakan sebagai pembanding.',

                'interpretation' => 'Sistem belum dapat menyimpulkan kenaikan atau penurunan pendapatan secara persentase.',

                'recommendation' => 'Kumpulkan data secara konsisten agar analisis tren pendapatan menjadi lebih kuat.',

                'method' => [
                'name' => 'Perbandingan Periode',

                'formula' => '(Pendapatan sekarang - sebelumnya) ÷ sebelumnya × 100%',

                'result' => 'Belum dapat dihitung',
                ],
            ];
        } elseif (
            $revenueGrowth
            <= -self::SIGNIFICANT_GROWTH
        ) {
            $insights[] = [
                'type' => 'danger',

                'title' => 'Pendapatan Mengalami Penurunan',

                'finding' => sprintf(
                    'Pendapatan turun %.1f%% dibanding periode sebelumnya.',
                    abs($revenueGrowth)
                ),

                'evidence' => sprintf(
                    'Pendapatan saat ini Rp %s, sedangkan periode sebelumnya Rp %s.',
                    number_format(
                        $currentMetrics['revenue'],
                        0,
                        ',',
                        '.'
                    ),
                    number_format(
                        $previousMetrics['revenue'],
                        0,
                        ',',
                        '.'
                    )
                ),

                'interpretation' => 'Penurunan telah melewati ambang perubahan berarti sebesar 10%.',

                'recommendation' => 'Evaluasi menu yang menurun, jam operasional, ketersediaan produk, harga, dan aktivitas promosi.',

                'method' => [
                'name' => 'Perbandingan Periode',

                'formula' => '(Saat ini - sebelumnya) ÷ sebelumnya × 100%',

                'result' => number_format(
                    $revenueGrowth,
                    1,
                    ',',
                    '.'
                )
                    .'%',
                ],
            ];
        } elseif (
            $revenueGrowth
            >= self::SIGNIFICANT_GROWTH
        ) {
            $insights[] = [
                'type' => 'success',

                'title' => 'Pendapatan Mengalami Pertumbuhan',

                'finding' => sprintf(
                    'Pendapatan meningkat %.1f%% dibanding periode sebelumnya.',
                    $revenueGrowth
                ),

                'evidence' => sprintf(
                    'Pendapatan bertambah dari Rp %s menjadi Rp %s.',
                    number_format(
                        $previousMetrics['revenue'],
                        0,
                        ',',
                        '.'
                    ),
                    number_format(
                        $currentMetrics['revenue'],
                        0,
                        ',',
                        '.'
                    )
                ),

                'interpretation' => 'Pertumbuhan telah melewati ambang perubahan berarti sebesar 10%.',

                'recommendation' => 'Pertahankan strategi yang memberikan hasil positif dan pastikan stok menu unggulan tetap tersedia.',

                'method' => [
                'name' => 'Perbandingan Periode',

                'formula' => '(Saat ini - sebelumnya) ÷ sebelumnya × 100%',

                'result' => '+'
                    .number_format(
                        $revenueGrowth,
                        1,
                        ',',
                        '.'
                    )
                    .'%',
                ],
            ];
        } else {
            $insights[] = [
                'type' => 'info',

                'title' => 'Pendapatan Relatif Stabil',

                'finding' => sprintf(
                    'Perubahan pendapatan sebesar %s%.1f%%.',
                    $revenueGrowth >= 0
                        ? '+'
                        : '',
                    $revenueGrowth
                ),

                'evidence' => sprintf(
                    'Pendapatan periode ini sebesar Rp %s.',
                    number_format(
                        $currentMetrics['revenue'],
                        0,
                        ',',
                        '.'
                    )
                ),

                'interpretation' => 'Perubahan belum melewati ambang perubahan berarti sebesar 10%.',

                'recommendation' => 'Pertahankan konsistensi operasional sambil memantau perubahan pada periode berikutnya.',

                'method' => [
                'name' => 'Perbandingan Periode',

                'formula' => '(Saat ini - sebelumnya) ÷ sebelumnya × 100%',

                'result' => number_format(
                    $revenueGrowth,
                    1,
                    ',',
                    '.'
                )
                    .'%',
                ],
            ];
        }

        $averageGrowth =
            $this->calculateGrowth(
                $currentMetrics[
                    'average_transaction'
                ],
                $previousMetrics[
                    'average_transaction'
                ]
            );

        if ($averageGrowth !== null) {
            $insights[] = [
                'type' => $averageGrowth >= 0
                        ? 'opportunity'
                        : 'warning',

                'title' => $averageGrowth >= 0
                        ? 'Nilai Rata-rata Nota Meningkat'
                        : 'Nilai Rata-rata Nota Menurun',

                'finding' => sprintf(
                    'Rata-rata nilai nota saat ini Rp %s.',
                    number_format(
                        $currentMetrics[
                            'average_transaction'
                        ],
                        0,
                        ',',
                        '.'
                    )
                ),

                'evidence' => sprintf(
                    'Terjadi perubahan %s%.1f%% dibanding rata-rata Rp %s pada periode sebelumnya.',
                    $averageGrowth >= 0
                        ? '+'
                        : '',
                    $averageGrowth,
                    number_format(
                        $previousMetrics[
                            'average_transaction'
                        ],
                        0,
                        ',',
                        '.'
                    )
                ),

                'interpretation' => $averageGrowth >= 0
                        ? 'Pelanggan rata-rata membelanjakan nilai yang lebih besar pada setiap nota.'
                        : 'Nilai belanja pelanggan pada setiap nota mengalami penurunan.',

                'recommendation' => $averageGrowth >= 0
                        ? 'Pertimbangkan mempertahankan bundling dan rekomendasi menu yang efektif.'
                        : 'Pertimbangkan paket bundling, upselling, atau rekomendasi menu tambahan.',

                'method' => [
                'name' => 'Average Transaction Value',

                'formula' => 'Total pendapatan ÷ jumlah nota',

                'result' => 'Rp '
                    .number_format(
                        $currentMetrics[
                            'average_transaction'
                        ],
                        0,
                        ',',
                        '.'
                    ),
                ],
            ];
        }

        if (! empty($menuPerformance)) {
            $topMenu = $menuPerformance[0];

            $insights[] = [
                'type' => 'opportunity',

                'title' => 'Menu dengan Kontribusi Tertinggi',

                'finding' => sprintf(
                    '%s menjadi menu dengan pendapatan tertinggi.',
                    $topMenu['name']
                ),

                'evidence' => sprintf(
                    'Menu tersebut menghasilkan Rp %s dari %d item dan berkontribusi %.1f%% terhadap pendapatan.',
                    number_format(
                        $topMenu['revenue'],
                        0,
                        ',',
                        '.'
                    ),
                    $topMenu['quantity'],
                    $topMenu['contribution']
                ),

                'interpretation' => sprintf(
                    'Menu termasuk kelompok ABC %s dan kategori performa %s.',
                    $topMenu['abc'],
                    $topMenu['matrix']
                ),

                'recommendation' => 'Jaga ketersediaan bahan, kualitas rasa, dan tampilkan menu ini pada area promosi utama.',

                'method' => [
                'name' => 'Pareto / ABC',

                'formula' => 'Pendapatan menu ÷ total pendapatan × 100%',

                'result' => sprintf(
                    'Kontribusi %.1f%% • Kelas %s',
                    $topMenu['contribution'],
                    $topMenu['abc']
                ),
                ],
            ];
        }

        if (
            ! empty($heatmap['peak'])
            && $heatmap['peak']['transactions'] > 0
        ) {
            $peak = $heatmap['peak'];

            $insights[] = [
                'type' => 'success',

                'title' => 'Jam Puncak Operasional',

                'finding' => sprintf(
                    '%s pukul %02d:00–%02d:00 merupakan periode transaksi tersibuk.',
                    $peak['day_name'],
                    $peak['hour'],
                    ($peak['hour'] + 1) % 24
                ),

                'evidence' => sprintf(
                    'Terdapat %d nota transaksi pada kombinasi hari dan jam tersebut.',
                    $peak['transactions']
                ),

                'interpretation' => 'Permintaan pelanggan paling tinggi terjadi pada rentang waktu tersebut.',

                'recommendation' => 'Pastikan staf, bahan baku, dan kesiapan pelayanan lebih optimal menjelang jam puncak.',

                'method' => [
                'name' => 'Distribusi Hari dan Jam',

                'formula' => 'Jumlah nomor nota unik per hari dan jam',

                'result' => sprintf(
                    '%d nota',
                    $peak['transactions']
                ),
                ],
            ];
        }

        $ratioDifference =
            $currentMetrics['purchase_ratio']
            - $previousMetrics['purchase_ratio'];

        $insights[] = [
            'type' => $ratioDifference
                    > self::PURCHASE_RATIO_THRESHOLD
                    ? 'warning'
                    : (
                        $ratioDifference
                            < -self::PURCHASE_RATIO_THRESHOLD
                            ? 'success'
                            : 'info'
                    ),

            'title' => 'Rasio Pembelian terhadap Pendapatan',

            'finding' => sprintf(
                'Pembelian setara dengan %.1f%% dari pendapatan periode ini.',
                $currentMetrics['purchase_ratio']
            ),

            'evidence' => sprintf(
                'Total pembelian Rp %s dan pendapatan Rp %s.',
                number_format(
                    $currentMetrics['purchases'],
                    0,
                    ',',
                    '.'
                ),
                number_format(
                    $currentMetrics['revenue'],
                    0,
                    ',',
                    '.'
                )
            ),

            'interpretation' => sprintf(
                'Rasio berubah %s%.1f poin dari periode sebelumnya.',
                $ratioDifference >= 0
                    ? '+'
                    : '',
                $ratioDifference
            ),

            'recommendation' => $ratioDifference
                    > self::PURCHASE_RATIO_THRESHOLD
                    ? 'Periksa kenaikan harga bahan, volume pembelian, dan efisiensi penggunaan bahan.'
                    : 'Pertahankan pencatatan pembelian dan pantau perubahan rasio secara berkala.',

            'method' => [
            'name' => 'Purchase-to-Revenue Ratio',

            'formula' => 'Total pembelian ÷ total pendapatan × 100%',

            'result' => number_format(
                $currentMetrics[
                    'purchase_ratio'
                ],
                1,
                ',',
                '.'
            )
                .'%',
            ],
        ];

        $closing = DailyClosing::query()
            ->whereBetween(
                'created_at',
                [
                    $periodStart,
                    $periodEnd,
                ]
            )
            ->whereNotNull('notes')
            ->where('notes', '!=', '')
            ->latest('created_at')
            ->first();

        if ($closing) {
            $insights[] = [
                'type' => 'closing_note',

                'title' => 'Catatan Operasional Admin',

                'finding' => $closing->notes,

                'evidence' => sprintf(
                    'Disampaikan pada closing hari operasional #%s tanggal %s.',
                    $closing->operating_day,
                    $closing->created_at
                        ->timezone(
                            self::TIMEZONE
                        )
                        ->format(
                            'd/m/Y H:i'
                        )
                ),

                'interpretation' => 'Catatan admin memberikan konteks operasional yang tidak selalu terlihat langsung dari angka.',

                'recommendation' => 'Gunakan catatan ini sebagai bahan pendukung ketika mengevaluasi perubahan indikator bisnis.',

                'method' => [
                'name' => 'Informasi Kualitatif',

                'formula' => 'Catatan penutupan kas oleh Admin',

                'result' => 'Hari operasional #'
                    .$closing->operating_day,
                ],
            ];
        }

        return $insights;
    }

    private function buildMenuPerformance(
        Collection $sales
    ): array {
        if ($sales->isEmpty()) {
            return [];
        }

        $totalRevenue = (float) $sales->sum(
            'total_price'
        );

        $menus = $sales
            ->groupBy('menu_id')
            ->map(
                function (
                    Collection $rows
                ) use (
                    $totalRevenue
                ): array {
                    $first = $rows->first();

                    $revenue = (float) $rows->sum(
                        'total_price'
                    );

                    $quantity = (int) $rows->sum(
                        'quantity'
                    );

                    return [
                        'menu_id' => $first->menu_id,

                        'name' => $first->menu?->name
                            ?? 'Menu tidak tersedia',

                        'category' => $first->menu?->category
                            ?? '-',

                        'quantity' => $quantity,

                        'revenue' => $revenue,

                        'transactions' => $this->countTransactions(
                            $rows
                        ),

                        'contribution' => $totalRevenue > 0
                                ? (
                                    $revenue
                                    / $totalRevenue
                                ) * 100
                                : 0,
                    ];
                }
            )
            ->sortByDesc('revenue')
            ->values();

        $quantityMedian = $this->median(
            $menus->pluck('quantity')->all()
        );

        $revenueMedian = $this->median(
            $menus->pluck('revenue')->all()
        );

        $cumulativeContribution = 0.0;

        return $menus
            ->map(
                function (
                    array $menu
                ) use (
                    $quantityMedian,
                    $revenueMedian,
                    &$cumulativeContribution
                ): array {
                    $beforeContribution =
                        $cumulativeContribution;

                    $cumulativeContribution +=
                        $menu['contribution'];

                    $abc = match (true) {
                        $beforeContribution < 80 => 'A',

                        $beforeContribution < 95 => 'B',

                        default => 'C',
                    };

                    $matrix = match (true) {
                        $menu['quantity']
                            >= $quantityMedian
                            && $menu['revenue']
                            >= $revenueMedian => 'Bintang',

                        $menu['quantity']
                            >= $quantityMedian
                            && $menu['revenue']
                            < $revenueMedian => 'Populer',

                        $menu['quantity']
                            < $quantityMedian
                            && $menu['revenue']
                            >= $revenueMedian => 'Potensial',

                        default => 'Kurang Diminati',
                    };

                    return [
                        ...$menu,

                        'abc' => $abc,

                        'cumulative_contribution' => min(
                            100,
                            $cumulativeContribution
                        ),

                        'matrix' => $matrix,
                    ];
                }
            )
            ->values()
            ->all();
    }

    private function buildHeatmap(
        Collection $sales
    ): array {
        $hours = range(8, 23);

        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $buckets = [];

        foreach ($sales as $sale) {
            $transactionDate =
                $sale->transaction_date
                    ->copy()
                    ->timezone(
                        self::TIMEZONE
                    );

            $dayNumber =
                $transactionDate
                    ->dayOfWeekIso;

            $hour = $transactionDate->hour;

            if (
                $hour < 8
                || $hour > 23
            ) {
                continue;
            }

            $transactionKey =
                $sale->transaction_id
                    ? 'transaction-'
                        .$sale->transaction_id
                    : 'legacy-'
                        .$sale->id;

            $buckets[
                $dayNumber
            ][
                $hour
            ][
                $transactionKey
            ] = true;
        }

        $maximum = 0;

        $peak = [
            'day_number' => null,
            'day_name' => null,
            'hour' => null,
            'transactions' => 0,
        ];

        $days = [];

        foreach ($dayNames as $dayNumber => $dayName) {
            $cells = [];

            foreach ($hours as $hour) {
                $count = isset(
                    $buckets[$dayNumber][$hour]
                )
                    ? count(
                        $buckets[
                            $dayNumber
                        ][
                            $hour
                        ]
                    )
                    : 0;

                $maximum = max(
                    $maximum,
                    $count
                );

                if (
                    $count
                    > $peak['transactions']
                ) {
                    $peak = [
                        'day_number' => $dayNumber,

                        'day_name' => $dayName,

                        'hour' => $hour,

                        'transactions' => $count,
                    ];
                }

                $cells[] = [
                    'hour' => $hour,
                    'count' => $count,
                ];
            }

            $days[] = [
                'number' => $dayNumber,
                'name' => $dayName,
                'cells' => $cells,
            ];
        }

        return [
            'hours' => $hours,
            'days' => $days,
            'max' => $maximum,
            'peak' => $peak,
        ];
    }

    private function getSales(
        Carbon $start,
        Carbon $end
    ): Collection {
        return Sale::query()
            ->with('menu')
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
                'menu_id',
                'transaction_date',
                'quantity',
                'unit_price',
                'total_price',
                'payment_method',
                'payment_status',
            ]);
    }

    private function getPurchases(
        Carbon $start,
        Carbon $end
    ): Collection {
        return Purchase::query()
            ->paid()
            ->whereBetween(
                'purchase_date',
                [
                    $start,
                    $end,
                ]
            )
            ->get([
                'id',
                'purchase_date',
                'item_name',
                'supplier_name',
                'quantity',
                'unit',
                'unit_price',
                'total_price',
                'payment_method',
                'payment_status',
            ]);
    }

    private function countTransactions(
        Collection $sales
    ): int {
        $transactionCount = $sales
            ->whereNotNull('transaction_id')
            ->pluck('transaction_id')
            ->unique()
            ->count();

        $legacyCount = $sales
            ->whereNull('transaction_id')
            ->count();

        return $transactionCount
            + $legacyCount;
    }

    private function calculateGrowth(
        float|int $current,
        float|int $previous
    ): ?float {
        if ((float) $previous === 0.0) {
            return (float) $current === 0.0
                ? 0.0
                : null;
        }

        return (
            (
                (float) $current
                - (float) $previous
            )
            / (float) $previous
        ) * 100;
    }

    private function median(
        array $values
    ): float {
        if ($values === []) {
            return 0;
        }

        sort($values);

        $count = count($values);

        $middle = intdiv(
            $count,
            2
        );

        if ($count % 2 !== 0) {
            return (float) $values[$middle];
        }

        return (
            (float) $values[
                $middle - 1
            ]
            + (float) $values[$middle]
        ) / 2;
    }

    private function isCurrentMonthFilter(
        array $filters
    ): bool {
        if (
            ($filters['filter_type'] ?? 'month')
            !== 'month'
        ) {
            return false;
        }

        $now = now(self::TIMEZONE);

        $selectedMonth = (int) (
            $filters['filter_month']
            ?? $now->month
        );

        $selectedYear = (int) (
            $filters['filter_year']
            ?? $now->year
        );

        return $selectedMonth === $now->month
            && $selectedYear === $now->year;
    }

    private function resolveRange(
        array $filters
    ): array {
        $type = $filters[
            'filter_type'
        ] ?? 'month';

        $now = now(self::TIMEZONE);

        return match ($type) {
            'date' => [
                Carbon::parse(
                    $filters['filter_date']
                        ?? $now,
                    self::TIMEZONE
                )->startOfDay(),

                Carbon::parse(
                    $filters['filter_date']
                        ?? $now,
                    self::TIMEZONE
                )->endOfDay(),
            ],

            'year' => [
                Carbon::create(
                    (int) (
                        $filters['filter_year']
                        ?? $now->year
                    ),
                    1,
                    1,
                    0,
                    0,
                    0,
                    self::TIMEZONE
                )->startOfYear(),

                Carbon::create(
                    (int) (
                        $filters['filter_year']
                        ?? $now->year
                    ),
                    1,
                    1,
                    0,
                    0,
                    0,
                    self::TIMEZONE
                )->endOfYear(),
            ],

            'range' => $this->resolveCustomRange(
                $filters,
                $now
            ),

            default => $this->resolveMonthRange(
                $filters,
                $now
            ),
        };
    }

    private function resolveMonthRange(
        array $filters,
        Carbon $now
    ): array {
        $selectedYear = (int) (
            $filters['filter_year']
            ?? $now->year
        );

        $selectedMonth = (int) (
            $filters['filter_month']
            ?? $now->month
        );

        $selectedDate = Carbon::create(
            $selectedYear,
            $selectedMonth,
            1,
            0,
            0,
            0,
            self::TIMEZONE
        );

        $start = $selectedDate
            ->copy()
            ->startOfMonth();

        /*
         * Bulan berjalan hanya dianalisis sampai hari ini.
         * Contoh: 1-15 Juli 2026.
         */
        if ($this->isCurrentMonthFilter($filters)) {
            return [
                $start,
                $now->copy()->endOfDay(),
            ];
        }

        /*
         * Bulan yang sudah selesai menggunakan
         * satu bulan penuh.
         */
        return [
            $start,
            $selectedDate
                ->copy()
                ->endOfMonth(),
        ];
    }

    private function resolveCustomRange(
        array $filters,
        Carbon $now
    ): array {
        $start = Carbon::parse(
            $filters['start_date']
                ?? $now
                    ->copy()
                    ->startOfMonth(),
            self::TIMEZONE
        )->startOfDay();

        $end = Carbon::parse(
            $filters['end_date']
                ?? $now
                    ->copy()
                    ->endOfMonth(),
            self::TIMEZONE
        )->endOfDay();

        if ($start->greaterThan($end)) {
            return [
                $end->copy()->startOfDay(),
                $start->copy()->endOfDay(),
            ];
        }

        return [
            $start,
            $end,
        ];
    }

    private function resolvePreviousRange(
        array $filters,
        Carbon $start,
        Carbon $end
    ): array {
        $type = $filters[
            'filter_type'
        ] ?? 'month';

        return match ($type) {
            'date' => [
                $start
                    ->copy()
                    ->subDay()
                    ->startOfDay(),

                $start
                    ->copy()
                    ->subDay()
                    ->endOfDay(),
            ],

            'year' => [
                $start
                    ->copy()
                    ->subYear()
                    ->startOfYear(),

                $start
                    ->copy()
                    ->subYear()
                    ->endOfYear(),
            ],

            'month' => $this->resolvePreviousMonthRange(
                $filters,
                $start,
                $end
            ),

            default => $this->previousCustomRange(
                $start,
                $end
            ),
        };
    }

    private function resolvePreviousMonthRange(
        array $filters,
        Carbon $start,
        Carbon $end
    ): array {
        $previousStart = $start
            ->copy()
            ->subMonthNoOverflow()
            ->startOfMonth();

        /*
         * Bulan yang sudah selesai dibandingkan
         * dengan satu bulan penuh sebelumnya.
         */
        if (! $this->isCurrentMonthFilter($filters)) {
            return [
                $previousStart,
                $previousStart
                    ->copy()
                    ->endOfMonth(),
            ];
        }

        /*
         * Bulan berjalan dibandingkan dengan
         * nomor tanggal yang sama pada bulan sebelumnya.
         */
        $comparisonDay = min(
            $end->day,
            $previousStart->daysInMonth
        );

        $previousEnd = $previousStart
            ->copy()
            ->day($comparisonDay)
            ->endOfDay();

        return [
            $previousStart,
            $previousEnd,
        ];
    }

    private function previousCustomRange(
        Carbon $start,
        Carbon $end
    ): array {
        $durationInSeconds =
            $start->diffInSeconds($end);

        $previousEnd = $start
            ->copy()
            ->subSecond();

        $previousStart = $previousEnd
            ->copy()
            ->subSeconds(
                $durationInSeconds
            );

        return [
            $previousStart,
            $previousEnd,
        ];
    }

    private function buildComparisonInfo(
        array $filters,
        bool $isMonthToDate
    ): array {
        $filterType = $filters[
            'filter_type'
        ] ?? 'month';

        return match ($filterType) {
            'date' => [
                'mode' => 'Perbandingan harian',

                'note' => 'Tanggal yang dipilih dibandingkan dengan satu hari sebelumnya.',
            ],

            'year' => [
                'mode' => 'Perbandingan tahunan',

                'note' => 'Tahun yang dipilih dibandingkan dengan satu tahun sebelumnya.',
            ],

            'range' => [
                'mode' => 'Perbandingan rentang setara',

                'note' => 'Rentang tanggal yang dipilih dibandingkan dengan rentang sebelumnya yang memiliki durasi sama.',
            ],

            default => $isMonthToDate
                ? [
                    'mode' => 'Perbandingan Month-to-Date',

                    'note' => 'Bulan berjalan dibandingkan dengan jumlah hari yang sama pada bulan sebelumnya.',
                ]
                : [
                    'mode' => 'Perbandingan bulanan penuh',

                    'note' => 'Bulan penuh dibandingkan dengan bulan penuh sebelumnya.',
                ],
        };
    }

    private function buildPeriodLabel(
        array $filters,
        Carbon $start,
        Carbon $end
    ): string {
        $type = $filters[
            'filter_type'
        ] ?? 'month';

        return match ($type) {
            'date' => $start
                ->copy()
                ->locale('id')
                ->isoFormat(
                    'dddd, D MMMM Y'
                ),

            'month' => $this->buildMonthPeriodLabel(
                $filters,
                $start,
                $end
            ),

            'year' => $start->format('Y'),

            default => sprintf(
                '%s sampai %s',
                $start->format('d/m/Y'),
                $end->format('d/m/Y')
            ),
        };
    }

    private function buildMonthPeriodLabel(
        array $filters,
        Carbon $start,
        Carbon $end
    ): string {
        $monthLabel = $start
            ->copy()
            ->locale('id')
            ->isoFormat('MMMM Y');

        if (! $this->isCurrentMonthFilter($filters)) {
            return $monthLabel;
        }

        return sprintf(
            '%s — Month-to-Date (%s–%s)',
            $monthLabel,
            $start
                ->copy()
                ->locale('id')
                ->isoFormat('D MMMM'),
            $end
                ->copy()
                ->locale('id')
                ->isoFormat('D MMMM')
        );
    }

    private static function monthOptions(): array
    {
        $months = [];

        for (
            $month = 1;
            $month <= 12;
            $month++
        ) {
            $months[$month] =
                Carbon::create(
                    2026,
                    $month,
                    1,
                    0,
                    0,
                    0,
                    self::TIMEZONE
                )
                    ->locale('id')
                    ->translatedFormat('F');
        }

        return $months;
    }

    private static function yearOptions(): array
    {
        $currentYear =
            now(self::TIMEZONE)->year;

        $years = [];

        foreach (
            range(
                $currentYear,
                $currentYear - 10
            ) as $year
        ) {
            $years[$year] =
                (string) $year;
        }

        return $years;
    }
}

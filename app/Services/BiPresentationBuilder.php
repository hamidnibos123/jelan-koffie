<?php

namespace App\Services;

class BiPresentationBuilder
{
    private const SIGNIFICANT_CHANGE = 10.0;

    private const PURCHASE_RATIO_THRESHOLD = 5.0;

    public function build(
        array $currentMetrics,
        array $previousMetrics,
        array $menuPerformance,
        array $heatmap,
        array $trendAnalysis,
        array $insights
    ): array {
        return [
            'decision_summary' => $this->buildDecisionSummary(
                $currentMetrics,
                $previousMetrics,
                $menuPerformance,
                $heatmap,
                $insights
            ),

            'supporting_data' => $this->buildSupportingData(
                $currentMetrics,
                $previousMetrics,
                $menuPerformance,
                $heatmap,
                $trendAnalysis
            ),

            'data_readiness' => $this->buildDataReadiness(
                $currentMetrics,
                $previousMetrics,
                $menuPerformance,
                $heatmap,
                $trendAnalysis
            ),
        ];
    }

    private function buildDecisionSummary(
        array $current,
        array $previous,
        array $menuPerformance,
        array $heatmap,
        array $insights
    ): array {
        $revenueGrowth = $this->calculateGrowth(
            $current['revenue'] ?? 0,
            $previous['revenue'] ?? 0
        );

        $condition = $this->resolveBusinessCondition(
            $current,
            $revenueGrowth
        );

        $priorityInsight = collect($insights)->first(
            fn (array $insight): bool => in_array(
                $insight['type'] ?? null,
                [
                    'danger',
                    'warning',
                ],
                true
            )
        );

        $opportunityInsight = collect($insights)->first(
            fn (array $insight): bool => in_array(
                $insight['type'] ?? null,
                [
                    'opportunity',
                    'success',
                ],
                true
            )
        );

        $topMenu = collect($menuPerformance)->first(
            fn (array $menu): bool =>
                ($menu['matrix'] ?? null) === 'Bintang'
        ) ?? ($menuPerformance[0] ?? null);

        $peak = $heatmap['peak'] ?? [];

        $mainInsight = $priorityInsight
            ?? $opportunityInsight
            ?? ($insights[0] ?? null);

        return [
            'condition' => [
                'label' => 'Kondisi Bisnis',
                'value' => $condition['value'],
                'description' => $condition['description'],
                'tone' => $condition['tone'],
                'icon' => $condition['icon'],
            ],

            'priority' => [
                'label' => 'Prioritas Perhatian',

                'value' => $priorityInsight['title']
                    ?? 'Tidak Ada Isu Kritis',

                'description' => $priorityInsight['finding']
                    ?? 'Indikator utama belum menunjukkan kondisi yang membutuhkan perhatian khusus.',

                'tone' => match (
                    $priorityInsight['type'] ?? null
                ) {
                    'danger' => 'danger',
                    'warning' => 'warning',
                    default => 'success',
                },

                'icon' => $priorityInsight
                    ? 'heroicon-o-exclamation-triangle'
                    : 'heroicon-o-check-circle',
            ],

            'opportunity' => [
                'label' => 'Peluang Utama',

                'value' => $topMenu['name']
                    ?? 'Belum Tersedia',

                'description' => $topMenu
                    ? sprintf(
                        '%s menghasilkan pendapatan Rp %s dan berkontribusi %.1f%%.',
                        $topMenu['name'],
                        number_format(
                            $topMenu['revenue'] ?? 0,
                            0,
                            ',',
                            '.'
                        ),
                        $topMenu['contribution'] ?? 0
                    )
                    : 'Belum terdapat data menu yang cukup untuk menentukan peluang utama.',

                'tone' => $topMenu
                    ? 'opportunity'
                    : 'neutral',

                'icon' => 'heroicon-o-sparkles',
            ],

            'strategic_time' => [
                'label' => 'Waktu Strategis',

                'value' => (
                    ($peak['transactions'] ?? 0) > 0
                )
                    ? sprintf(
                        '%s, %02d:00–%02d:00',
                        $peak['day_name'],
                        $peak['hour'],
                        ($peak['hour'] + 1) % 24
                    )
                    : 'Belum Tersedia',

                'description' => (
                    ($peak['transactions'] ?? 0) > 0
                )
                    ? sprintf(
                        'Terdapat %d nota pada kombinasi hari dan jam paling ramai.',
                        $peak['transactions']
                    )
                    : 'Belum terdapat transaksi yang cukup untuk menentukan waktu strategis.',

                'tone' => (
                    ($peak['transactions'] ?? 0) > 0
                )
                    ? 'info'
                    : 'neutral',

                'icon' => 'heroicon-o-clock',
            ],

            'recommendation' => [
                'label' => 'Rekomendasi Utama',

                'value' => $mainInsight['recommendation']
                    ?? 'Pertahankan konsistensi pencatatan transaksi dan pembelian.',

                'description' => $mainInsight
                    ? 'Rekomendasi dipilih berdasarkan insight dengan tingkat prioritas tertinggi.'
                    : 'Rekomendasi lebih spesifik akan tersedia setelah data operasional mencukupi.',

                'tone' => match (
                    $mainInsight['type'] ?? null
                ) {
                    'danger' => 'danger',
                    'warning' => 'warning',
                    'opportunity' => 'opportunity',
                    'success' => 'success',
                    default => 'info',
                },

                'icon' => 'heroicon-o-light-bulb',
            ],
        ];
    }

    private function buildSupportingData(
        array $current,
        array $previous,
        array $menuPerformance,
        array $heatmap,
        array $trendAnalysis
    ): array {
        $revenueGrowth = $this->calculateGrowth(
            $current['revenue'] ?? 0,
            $previous['revenue'] ?? 0
        );

        $transactionGrowth = $this->calculateGrowth(
            $current['transactions'] ?? 0,
            $previous['transactions'] ?? 0
        );

        $currentPurchaseRatio = (float) (
            $current['purchase_ratio'] ?? 0
        );

        $previousPurchaseRatio = (float) (
            $previous['purchase_ratio'] ?? 0
        );

        $topMenu = $menuPerformance[0] ?? null;

        $peak = $heatmap['peak'] ?? [];

        $forecast = $trendAnalysis['forecast'] ?? [];

        return [
            [
                'title' => 'Perbandingan Pendapatan',

                'description' =>
                    'Menjelaskan sumber kesimpulan pertumbuhan atau penurunan pendapatan.',

                'rows' => [
                    [
                        'label' => 'Pendapatan saat ini',
                        'value' => $this->money(
                            $current['revenue'] ?? 0
                        ),
                    ],

                    [
                        'label' => 'Pendapatan sebelumnya',
                        'value' => $this->money(
                            $previous['revenue'] ?? 0
                        ),
                    ],

                    [
                        'label' => 'Selisih',
                        'value' => $this->signedMoney(
                            ($current['revenue'] ?? 0)
                            - ($previous['revenue'] ?? 0)
                        ),
                    ],

                    [
                        'label' => 'Persentase perubahan',
                        'value' => $this->formatGrowth(
                            $revenueGrowth
                        ),
                    ],
                ],

                'formula' =>
                    '(Pendapatan sekarang - pendapatan sebelumnya) ÷ pendapatan sebelumnya × 100%',

                'result' => $this->formatGrowth(
                    $revenueGrowth
                ),
            ],

            [
                'title' => 'Perbandingan Jumlah Nota',

                'description' =>
                    'Jumlah transaksi dihitung berdasarkan nomor nota unik.',

                'rows' => [
                    [
                        'label' => 'Nota saat ini',
                        'value' => number_format(
                            $current['transactions'] ?? 0,
                            0,
                            ',',
                            '.'
                        ),
                    ],

                    [
                        'label' => 'Nota sebelumnya',
                        'value' => number_format(
                            $previous['transactions'] ?? 0,
                            0,
                            ',',
                            '.'
                        ),
                    ],

                    [
                        'label' => 'Selisih nota',
                        'value' => $this->signedNumber(
                            ($current['transactions'] ?? 0)
                            - ($previous['transactions'] ?? 0)
                        ),
                    ],

                    [
                        'label' => 'Persentase perubahan',
                        'value' => $this->formatGrowth(
                            $transactionGrowth
                        ),
                    ],
                ],

                'formula' =>
                    '(Nota sekarang - nota sebelumnya) ÷ nota sebelumnya × 100%',

                'result' => $this->formatGrowth(
                    $transactionGrowth
                ),
            ],

            [
                'title' => 'Rasio Pembelian terhadap Pendapatan',

                'description' =>
                    'Membandingkan nilai pembelian dengan pendapatan pada periode yang sama.',

                'rows' => [
                    [
                        'label' => 'Total pembelian',
                        'value' => $this->money(
                            $current['purchases'] ?? 0
                        ),
                    ],

                    [
                        'label' => 'Total pendapatan',
                        'value' => $this->money(
                            $current['revenue'] ?? 0
                        ),
                    ],

                    [
                        'label' => 'Rasio saat ini',
                        'value' => number_format(
                            $currentPurchaseRatio,
                            1,
                            ',',
                            '.'
                        ) . '%',
                    ],

                    [
                        'label' => 'Perubahan rasio',
                        'value' => $this->signedDecimal(
                            $currentPurchaseRatio
                            - $previousPurchaseRatio
                        ) . ' poin',
                    ],
                ],

                'formula' =>
                    'Total pembelian ÷ total pendapatan × 100%',

                'result' => number_format(
                    $currentPurchaseRatio,
                    1,
                    ',',
                    '.'
                ) . '%',
            ],

            [
                'title' => 'Menu dengan Kontribusi Tertinggi',

                'description' =>
                    'Menu diurutkan berdasarkan pendapatan yang dihasilkan.',

                'rows' => [
                    [
                        'label' => 'Nama menu',
                        'value' => $topMenu['name']
                            ?? 'Belum tersedia',
                    ],

                    [
                        'label' => 'Item terjual',
                        'value' => number_format(
                            $topMenu['quantity'] ?? 0,
                            0,
                            ',',
                            '.'
                        ),
                    ],

                    [
                        'label' => 'Pendapatan menu',
                        'value' => $this->money(
                            $topMenu['revenue'] ?? 0
                        ),
                    ],

                    [
                        'label' => 'Kontribusi',
                        'value' => number_format(
                            $topMenu['contribution'] ?? 0,
                            1,
                            ',',
                            '.'
                        ) . '%',
                    ],

                    [
                        'label' => 'Klasifikasi',
                        'value' => $topMenu
                            ? sprintf(
                                'ABC %s • %s',
                                $topMenu['abc'],
                                $topMenu['matrix']
                            )
                            : 'Belum tersedia',
                    ],
                ],

                'formula' =>
                    'Pendapatan menu ÷ total pendapatan × 100%',

                'result' => $topMenu
                    ? sprintf(
                        '%s • %.1f%%',
                        $topMenu['name'],
                        $topMenu['contribution']
                    )
                    : 'Belum tersedia',
            ],

            [
                'title' => 'Jam Puncak Operasional',

                'description' =>
                    'Menampilkan kombinasi hari dan jam dengan jumlah nota terbanyak.',

                'rows' => [
                    [
                        'label' => 'Hari',
                        'value' => $peak['day_name']
                            ?? 'Belum tersedia',
                    ],

                    [
                        'label' => 'Rentang waktu',
                        'value' => isset($peak['hour'])
                            ? sprintf(
                                '%02d:00–%02d:00 WITA',
                                $peak['hour'],
                                ($peak['hour'] + 1) % 24
                            )
                            : 'Belum tersedia',
                    ],

                    [
                        'label' => 'Jumlah nota',
                        'value' => number_format(
                            $peak['transactions'] ?? 0,
                            0,
                            ',',
                            '.'
                        ),
                    ],
                ],

                'formula' =>
                    'Jumlah nomor nota unik pada setiap kombinasi hari dan jam',

                'result' => ($peak['transactions'] ?? 0) > 0
                    ? sprintf(
                        '%s pukul %02d:00 • %d nota',
                        $peak['day_name'],
                        $peak['hour'],
                        $peak['transactions']
                    )
                    : 'Belum tersedia',
            ],

            [
                'title' => 'Analisis Statistik dan Proyeksi',

                'description' =>
                    'Menjelaskan jumlah data dan hasil metode statistik yang digunakan.',

                'rows' => [
                    [
                        'label' => 'Jumlah periode',
                        'value' => number_format(
                            $trendAnalysis['total_points'] ?? 0,
                            0,
                            ',',
                            '.'
                        ),
                    ],

                    [
                        'label' => 'Periode memiliki transaksi',
                        'value' => number_format(
                            $trendAnalysis['non_zero_points'] ?? 0,
                            0,
                            ',',
                            '.'
                        ),
                    ],

                    [
                        'label' => 'Jendela Moving Average',
                        'value' => number_format(
                            $trendAnalysis[
                                'moving_average_window'
                            ] ?? 0,
                            0,
                            ',',
                            '.'
                        ) . ' periode',
                    ],

                    [
                        'label' => 'Anomali terdeteksi',
                        'value' => number_format(
                            $trendAnalysis['anomaly_count'] ?? 0,
                            0,
                            ',',
                            '.'
                        ),
                    ],

                    [
                        'label' => 'Status proyeksi',
                        'value' => ($forecast['available'] ?? false)
                            ? sprintf(
                                '%s • R² %s',
                                $forecast['reliability']
                                    ?? 'Tersedia',
                                number_format(
                                    $forecast['r_squared'] ?? 0,
                                    2,
                                    ',',
                                    '.'
                                )
                            )
                            : 'Belum tersedia',
                    ],
                ],

                'formula' =>
                    'Moving Average, Rolling Z-Score, dan Regresi Linear Y = a + bX',

                'result' => ($forecast['available'] ?? false)
                    ? $this->money(
                        $forecast['next_value'] ?? 0
                    )
                    : 'Data belum mencukupi',
            ],
        ];
    }

    private function buildDataReadiness(
        array $current,
        array $previous,
        array $menuPerformance,
        array $heatmap,
        array $trendAnalysis
    ): array {
        $totalPoints = (int) (
            $trendAnalysis['total_points'] ?? 0
        );

        $nonZeroPoints = (int) (
            $trendAnalysis['non_zero_points'] ?? 0
        );

        $movingAverageWindow = (int) (
            $trendAnalysis['moving_average_window'] ?? 0
        );

        $forecastAvailable = (bool) (
            $trendAnalysis['forecast']['available'] ?? false
        );

        $hasPreviousData = (
            ($previous['revenue'] ?? 0) > 0
            || ($previous['transactions'] ?? 0) > 0
            || ($previous['purchases'] ?? 0) > 0
        );

        $methods = [
            [
                'name' => 'Perbandingan Periode',
                'available' => $hasPreviousData,
                'requirement' =>
                    'Periode sebelumnya memiliki data transaksi atau pembelian.',
                'status_text' => $hasPreviousData
                    ? 'Data pembanding tersedia.'
                    : 'Periode sebelumnya belum memiliki data.',
            ],

            [
                'name' => 'Moving Average',
                'available' =>
                    $totalPoints > $movingAverageWindow
                    && $nonZeroPoints > 0,

                'requirement' =>
                    "Minimal lebih dari {$movingAverageWindow} periode.",

                'status_text' =>
                    "{$totalPoints} periode tersedia, {$nonZeroPoints} memiliki transaksi.",
            ],

            [
                'name' => 'Rolling Z-Score',
                'available' =>
                    $totalPoints > $movingAverageWindow
                    && $nonZeroPoints >= 2,

                'requirement' =>
                    'Memerlukan beberapa periode historis dengan variasi data.',

                'status_text' => number_format(
                    $trendAnalysis['anomaly_count'] ?? 0,
                    0,
                    ',',
                    '.'
                ) . ' anomali terdeteksi.',
            ],

            [
                'name' => 'Regresi Linear',
                'available' => $forecastAvailable,
                'requirement' =>
                    'Minimal 7 periode dan sedikitnya 4 periode memiliki transaksi.',
                'status_text' => $forecastAvailable
                    ? sprintf(
                        'Proyeksi tersedia dengan R² %s.',
                        number_format(
                            $trendAnalysis['forecast']['r_squared']
                                ?? 0,
                            2,
                            ',',
                            '.'
                        )
                    )
                    : (
                        $trendAnalysis['forecast']['message']
                        ?? 'Data belum mencukupi.'
                    ),
            ],

            [
                'name' => 'Pareto / ABC Menu',
                'available' =>
                    ! empty($menuPerformance)
                    && ($current['revenue'] ?? 0) > 0,

                'requirement' =>
                    'Terdapat transaksi menu dan nilai pendapatan.',

                'status_text' => count($menuPerformance)
                    . ' menu dianalisis.',
            ],

            [
                'name' => 'Heatmap Hari dan Jam',
                'available' =>
                    (
                        $heatmap['peak']['transactions']
                        ?? 0
                    ) > 0,

                'requirement' =>
                    'Terdapat data tanggal dan waktu transaksi.',

                'status_text' => (
                    $heatmap['peak']['transactions']
                    ?? 0
                ) > 0
                    ? sprintf(
                        'Puncak: %s pukul %02d:00.',
                        $heatmap['peak']['day_name'],
                        $heatmap['peak']['hour']
                    )
                    : 'Jam puncak belum dapat ditentukan.',
            ],
        ];

        $availableCount = collect($methods)
            ->where('available', true)
            ->count();

        $totalMethods = count($methods);

        $score = $totalMethods > 0
            ? (int) round(
                ($availableCount / $totalMethods) * 100
            )
            : 0;

        $status = match (true) {
            $score >= 80 => [
                'code' => 'good',
                'label' => 'Data Memadai',
                'description' =>
                    'Sebagian besar metode analisis dapat digunakan dengan data yang tersedia.',
            ],

            $score >= 50 => [
                'code' => 'limited',
                'label' => 'Data Cukup dengan Keterbatasan',
                'description' =>
                    'Beberapa metode sudah dapat digunakan, tetapi hasil tertentu perlu ditafsirkan dengan hati-hati.',
            ],

            default => [
                'code' => 'insufficient',
                'label' => 'Data Belum Memadai',
                'description' =>
                    'Data historis perlu ditambah sebelum seluruh metode dapat menghasilkan analisis yang kuat.',
            ],
        };

        return [
            ...$status,

            'score' => $score,

            'available_methods' => $availableCount,

            'total_methods' => $totalMethods,

            'total_points' => $totalPoints,

            'non_zero_points' => $nonZeroPoints,

            'methods' => $methods,
        ];
    }

    private function resolveBusinessCondition(
        array $current,
        ?float $revenueGrowth
    ): array {
        if (
            ($current['transactions'] ?? 0) <= 0
            && ($current['revenue'] ?? 0) <= 0
        ) {
            return [
                'value' => 'Belum Ada Aktivitas',
                'description' =>
                    'Belum terdapat transaksi lunas pada periode analisis.',
                'tone' => 'neutral',
                'icon' => 'heroicon-o-minus-circle',
            ];
        }

        if ($revenueGrowth === null) {
            return [
                'value' => 'Data Pembanding Terbatas',
                'description' =>
                    'Aktivitas bisnis tersedia, tetapi periode sebelumnya belum memiliki pendapatan.',
                'tone' => 'info',
                'icon' => 'heroicon-o-information-circle',
            ];
        }

        if ($revenueGrowth >= self::SIGNIFICANT_CHANGE) {
            return [
                'value' => 'Bertumbuh',
                'description' => sprintf(
                    'Pendapatan meningkat %.1f%% dibanding periode sebelumnya.',
                    $revenueGrowth
                ),
                'tone' => 'success',
                'icon' => 'heroicon-o-arrow-trending-up',
            ];
        }

        if ($revenueGrowth <= -self::SIGNIFICANT_CHANGE) {
            return [
                'value' => 'Menurun',
                'description' => sprintf(
                    'Pendapatan menurun %.1f%% dibanding periode sebelumnya.',
                    abs($revenueGrowth)
                ),
                'tone' => 'danger',
                'icon' => 'heroicon-o-arrow-trending-down',
            ];
        }

        return [
            'value' => 'Relatif Stabil',
            'description' => sprintf(
                'Perubahan pendapatan sebesar %s%.1f%% dan belum melewati ambang 10%%.',
                $revenueGrowth >= 0 ? '+' : '',
                $revenueGrowth
            ),
            'tone' => 'info',
            'icon' => 'heroicon-o-arrows-right-left',
        ];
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

    private function formatGrowth(
        ?float $growth
    ): string {
        if ($growth === null) {
            return 'Belum dapat dihitung';
        }

        return sprintf(
            '%s%s%%',
            $growth > 0 ? '+' : '',
            number_format(
                $growth,
                1,
                ',',
                '.'
            )
        );
    }

    private function money(
        float|int $value
    ): string {
        return 'Rp ' . number_format(
            $value,
            0,
            ',',
            '.'
        );
    }

    private function signedMoney(
        float|int $value
    ): string {
        return sprintf(
            '%sRp %s',
            $value > 0 ? '+' : (
                $value < 0 ? '-' : ''
            ),
            number_format(
                abs($value),
                0,
                ',',
                '.'
            )
        );
    }

    private function signedNumber(
        float|int $value
    ): string {
        return sprintf(
            '%s%s',
            $value > 0 ? '+' : '',
            number_format(
                $value,
                0,
                ',',
                '.'
            )
        );
    }

    private function signedDecimal(
        float $value
    ): string {
        return sprintf(
            '%s%s',
            $value > 0 ? '+' : '',
            number_format(
                $value,
                1,
                ',',
                '.'
            )
        );
    }
}
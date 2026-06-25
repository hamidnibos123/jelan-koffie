<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class BiTrendAnalyzer
{
    private const TIMEZONE = 'Asia/Makassar';

    /**
     * Menganalisis tren pendapatan berdasarkan data penjualan.
     */
    public function analyze(
        Collection $sales,
        Carbon $periodStart,
        Carbon $periodEnd
    ): array {
        $granularity = $this->resolveGranularity(
            $periodStart,
            $periodEnd
        );

        $movingAverageWindow = match ($granularity) {
            'hourly' => 4,
            'monthly' => 3,
            default => 7,
        };

        $buckets = $this->buildBuckets(
            $periodStart,
            $periodEnd,
            $granularity
        );

        $groupedSales = $this->groupSales(
            $sales,
            $granularity
        );

        $points = $buckets
            ->map(function (Carbon $bucket) use (
                $groupedSales,
                $granularity
            ): array {
                $key = $this->bucketKey(
                    $bucket,
                    $granularity
                );

                $bucketData = $groupedSales[$key] ?? [
                    'revenue' => 0,
                    'transactions' => [],
                    'items' => 0,
                ];

                return [
                    'key' => $key,

                    'date' => $bucket->toIso8601String(),

                    'label' => $this->bucketLabel(
                        $bucket,
                        $granularity
                    ),

                    'revenue' => (float) (
                        $bucketData['revenue'] ?? 0
                    ),

                    'transactions' => count(
                        $bucketData['transactions'] ?? []
                    ),

                    'items' => (int) (
                        $bucketData['items'] ?? 0
                    ),
                ];
            })
            ->values();

        $revenueValues = $points
            ->pluck('revenue')
            ->map(
                fn ($value): float => (float) $value
            )
            ->all();

        $movingAverages = $this->calculateMovingAverage(
            $revenueValues,
            $movingAverageWindow
        );

        $zScores = $this->calculateRollingZScores(
            $revenueValues,
            $movingAverageWindow
        );

        $points = $points
            ->map(function (
                array $point,
                int $index
            ) use (
                $movingAverages,
                $zScores
            ): array {
                $zScore = $zScores[$index] ?? null;

                return [
                    ...$point,

                    'moving_average' =>
                        $movingAverages[$index] ?? null,

                    'z_score' => $zScore,

                    'anomaly_status' =>
                        $this->classifyZScore(
                            $zScore
                        ),
                ];
            })
            ->values();

        $forecast = $this->buildForecast(
            $points,
            $granularity,
            $movingAverageWindow
        );

        $anomalies = $points
            ->filter(
                fn (array $point): bool =>
                    $point['z_score'] !== null
                    && abs(
                        (float) $point['z_score']
                    ) >= 2
            )
            ->sortByDesc(
                fn (array $point): float =>
                    abs(
                        (float) $point['z_score']
                    )
            )
            ->values()
            ->take(10)
            ->all();

        $nonZeroPoints = $points
            ->where('revenue', '>', 0)
            ->count();

        $quality = $this->buildDataQuality(
            totalPoints: $points->count(),
            nonZeroPoints: $nonZeroPoints,
            requiredPoints:
                $movingAverageWindow + 1
        );

        $latestPoint = $points->last();

        return [
            'granularity' => $granularity,

            'granularity_label' => match ($granularity) {
                'hourly' => 'Per Jam',
                'monthly' => 'Per Bulan',
                default => 'Per Hari',
            },

            'moving_average_window' =>
                $movingAverageWindow,

            'moving_average_label' =>
                "Moving Average {$movingAverageWindow} Periode",

            'points' => $points->all(),

            'anomalies' => $anomalies,

            'anomaly_count' =>
                count($anomalies),

            'latest_z_score' =>
                $latestPoint['z_score'] ?? null,

            'latest_status' =>
                $latestPoint['anomaly_status']
                ?? 'Belum Tersedia',

            'average_revenue' =>
                $points->isNotEmpty()
                    ? (float) $points->avg('revenue')
                    : 0,

            'maximum_revenue' =>
                $points->isNotEmpty()
                    ? (float) $points->max('revenue')
                    : 0,

            'total_points' =>
                $points->count(),

            'non_zero_points' =>
                $nonZeroPoints,

            'data_quality' => $quality,

            'forecast' => $forecast,

            'chart' => $this->buildChart(
                $points,
                $forecast['points'] ?? []
            ),

            'methodology' => [
                'moving_average' => [
                    'name' => 'Moving Average',

                    'formula' =>
                        'MA = jumlah nilai pada n periode sebelumnya ÷ n',

                    'window' =>
                        $movingAverageWindow,

                    'purpose' =>
                        'Menghaluskan fluktuasi data agar arah tren lebih mudah diamati.',
                ],

                'z_score' => [
                    'name' => 'Rolling Z-Score',

                    'formula' =>
                        'Z = (nilai saat ini - rata-rata sebelumnya) ÷ standar deviasi',

                    'threshold' =>
                        '|Z| ≥ 2',

                    'purpose' =>
                        'Mendeteksi pendapatan yang menyimpang secara signifikan dari pola sebelumnya.',
                ],

                'regression' => [
                    'name' =>
                        'Regresi Linear Sederhana',

                    'formula' =>
                        'Y = a + bX',

                    'purpose' =>
                        'Menghasilkan proyeksi tren berdasarkan pola historis pada periode terpilih.',
                ],
            ],
        ];
    }

    private function groupSales(
        Collection $sales,
        string $granularity
    ): array {
        $grouped = [];

        foreach ($sales as $sale) {
            if (! $sale->transaction_date) {
                continue;
            }

            $transactionDate = $sale
                ->transaction_date
                ->copy()
                ->timezone(self::TIMEZONE);

            $key = $this->bucketKey(
                $transactionDate,
                $granularity
            );

            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'revenue' => 0,
                    'transactions' => [],
                    'items' => 0,
                ];
            }

            $transactionKey =
                $sale->transaction_id
                    ? 'transaction-'
                        . $sale->transaction_id
                    : 'legacy-'
                        . $sale->id;

            $grouped[$key]['revenue'] +=
                (float) $sale->total_price;

            $grouped[$key]['transactions'][
                $transactionKey
            ] = true;

            $grouped[$key]['items'] +=
                (int) $sale->quantity;
        }

        return $grouped;
    }

    private function calculateMovingAverage(
        array $values,
        int $window
    ): array {
        $movingAverages = [];

        foreach ($values as $index => $value) {
            if ($index < $window) {
                $movingAverages[$index] = null;

                continue;
            }

            $previousValues = array_slice(
                $values,
                $index - $window,
                $window
            );

            $movingAverages[$index] =
                array_sum($previousValues)
                / count($previousValues);
        }

        return $movingAverages;
    }

    private function calculateRollingZScores(
        array $values,
        int $window
    ): array {
        $zScores = [];

        foreach ($values as $index => $value) {
            if ($index < $window) {
                $zScores[$index] = null;

                continue;
            }

            $previousValues = array_slice(
                $values,
                $index - $window,
                $window
            );

            $mean = array_sum($previousValues)
                / count($previousValues);

            $variance = array_sum(
                array_map(
                    fn (float|int $previousValue): float =>
                        (
                            (float) $previousValue
                            - $mean
                        ) ** 2,
                    $previousValues
                )
            ) / count($previousValues);

            $standardDeviation = sqrt(
                $variance
            );

            if ($standardDeviation <= 0) {
                $zScores[$index] = 0.0;

                continue;
            }

            $zScores[$index] = (
                (float) $value
                - $mean
            ) / $standardDeviation;
        }

        return $zScores;
    }

    private function buildForecast(
        Collection $points,
        string $granularity,
        int $minimumWindow
    ): array {
        $values = $points
            ->pluck('revenue')
            ->map(
                fn ($value): float =>
                    (float) $value
            )
            ->values()
            ->all();

        $minimumPoints = max(
            7,
            $minimumWindow + 1
        );

        $nonZeroPoints = collect($values)
            ->filter(
                fn (float $value): bool =>
                    $value > 0
            )
            ->count();

        if (
            count($values) < $minimumPoints
            || $nonZeroPoints < 4
        ) {
            return [
                'available' => false,

                'message' =>
                    "Proyeksi membutuhkan minimal {$minimumPoints} periode dan sedikitnya 4 periode yang memiliki transaksi.",

                'points' => [],

                'slope' => 0,

                'intercept' => 0,

                'r_squared' => null,

                'reliability' =>
                    'Data belum cukup',
            ];
        }

        $count = count($values);

        $xValues = range(
            0,
            $count - 1
        );

        $xMean = array_sum($xValues)
            / $count;

        $yMean = array_sum($values)
            / $count;

        $numerator = 0.0;
        $denominator = 0.0;

        foreach ($values as $index => $value) {
            $xDifference =
                $index - $xMean;

            $yDifference =
                $value - $yMean;

            $numerator +=
                $xDifference
                * $yDifference;

            $denominator +=
                $xDifference ** 2;
        }

        $slope = $denominator > 0
            ? $numerator / $denominator
            : 0;

        $intercept =
            $yMean
            - ($slope * $xMean);

        $predictedHistoricalValues = [];

        foreach ($xValues as $xValue) {
            $predictedHistoricalValues[] =
                $intercept
                + ($slope * $xValue);
        }

        $totalSumOfSquares = 0.0;
        $residualSumOfSquares = 0.0;

        foreach ($values as $index => $value) {
            $totalSumOfSquares +=
                ($value - $yMean) ** 2;

            $residualSumOfSquares +=
                (
                    $value
                    - $predictedHistoricalValues[
                        $index
                    ]
                ) ** 2;
        }

        $rSquared = $totalSumOfSquares > 0
            ? 1
                - (
                    $residualSumOfSquares
                    / $totalSumOfSquares
                )
            : 0;

        $horizon = match ($granularity) {
            'hourly' => 6,
            'monthly' => 3,
            default => 7,
        };

        $lastPoint = $points->last();

        $lastDate = Carbon::parse(
            $lastPoint['date'],
            self::TIMEZONE
        );

        $forecastPoints = [];

        for (
            $step = 1;
            $step <= $horizon;
            $step++
        ) {
            $xValue =
                ($count - 1)
                + $step;

            $predictedValue = max(
                0,
                $intercept
                + ($slope * $xValue)
            );

            $forecastDate = match ($granularity) {
                'hourly' =>
                    $lastDate
                        ->copy()
                        ->addHours($step),

                'monthly' =>
                    $lastDate
                        ->copy()
                        ->addMonthsNoOverflow(
                            $step
                        ),

                default =>
                    $lastDate
                        ->copy()
                        ->addDays($step),
            };

            $forecastPoints[] = [
                'date' =>
                    $forecastDate
                        ->toIso8601String(),

                'label' =>
                    $this->bucketLabel(
                        $forecastDate,
                        $granularity
                    ),

                'revenue' =>
                    round(
                        $predictedValue,
                        2
                    ),
            ];
        }

        $reliability = match (true) {
            $rSquared >= 0.75 =>
                'Pola historis kuat',

            $rSquared >= 0.50 =>
                'Pola historis sedang',

            $rSquared >= 0.25 =>
                'Pola historis lemah',

            default =>
                'Pola historis sangat lemah',
        };

        return [
            'available' => true,

            'message' =>
                'Proyeksi merupakan estimasi statistik berdasarkan pola historis, bukan nilai pasti.',

            'points' => $forecastPoints,

            'slope' => $slope,

            'intercept' => $intercept,

            'r_squared' => $rSquared,

            'reliability' => $reliability,

            'direction' => match (true) {
                $slope > 0 =>
                    'Meningkat',

                $slope < 0 =>
                    'Menurun',

                default =>
                    'Stabil',
            },

            'next_value' =>
                $forecastPoints[0]['revenue']
                ?? 0,
        ];
    }

    private function buildDataQuality(
        int $totalPoints,
        int $nonZeroPoints,
        int $requiredPoints
    ): array {
        if ($totalPoints < $requiredPoints) {
            return [
                'status' => 'insufficient',

                'label' =>
                    'Data Belum Cukup',

                'description' =>
                    "Analisis membutuhkan minimal {$requiredPoints} periode.",
            ];
        }

        $nonZeroRatio = $totalPoints > 0
            ? (
                $nonZeroPoints
                / $totalPoints
            ) * 100
            : 0;

        if ($nonZeroRatio < 30) {
            return [
                'status' => 'limited',

                'label' =>
                    'Data Terbatas',

                'description' =>
                    'Sebagian besar periode tidak memiliki transaksi sehingga hasil analisis perlu ditafsirkan dengan hati-hati.',
            ];
        }

        return [
            'status' => 'good',

            'label' =>
                'Data Memadai',

            'description' =>
                'Jumlah dan distribusi data cukup untuk mendukung analisis tren.',
        ];
    }

    private function buildChart(
        Collection $points,
        array $forecastPoints
    ): array {
        $width = 1000;
        $height = 310;

        $leftPadding = 60;
        $rightPadding = 25;
        $topPadding = 25;
        $bottomPadding = 50;

        $plotWidth =
            $width
            - $leftPadding
            - $rightPadding;

        $plotHeight =
            $height
            - $topPadding
            - $bottomPadding;

        $historicalCount = $points->count();

        $totalCount = max(
            2,
            $historicalCount
            + count($forecastPoints)
        );

        $allValues = collect(
            $points->pluck(
                'revenue'
            )->all()
        )
            ->merge(
                $points
                    ->pluck(
                        'moving_average'
                    )
                    ->filter(
                        fn ($value): bool =>
                            $value !== null
                    )
                    ->all()
            )
            ->merge(
                collect($forecastPoints)
                    ->pluck('revenue')
                    ->all()
            );

        $maximum = max(
            1,
            (float) $allValues->max()
        );

        $xPosition = function (
            int $index
        ) use (
            $leftPadding,
            $plotWidth,
            $totalCount
        ): float {
            return $leftPadding
                + (
                    $index
                    * (
                        $plotWidth
                        / max(
                            1,
                            $totalCount - 1
                        )
                    )
                );
        };

        $yPosition = function (
            float $value
        ) use (
            $topPadding,
            $plotHeight,
            $maximum
        ): float {
            return $topPadding
                + $plotHeight
                - (
                    (
                        $value
                        / $maximum
                    )
                    * $plotHeight
                );
        };

        $revenueCoordinates = [];

        $movingAverageCoordinates = [];

        $anomalyCoordinates = [];

        foreach (
            $points as $index => $point
        ) {
            $x = $xPosition($index);

            $revenueY = $yPosition(
                (float) $point['revenue']
            );

            $revenueCoordinates[] =
                round($x, 2)
                . ','
                . round($revenueY, 2);

            if (
                $point['moving_average']
                !== null
            ) {
                $movingAverageY = $yPosition(
                    (float) $point[
                        'moving_average'
                    ]
                );

                $movingAverageCoordinates[] =
                    round($x, 2)
                    . ','
                    . round(
                        $movingAverageY,
                        2
                    );
            }

            if (
                $point['z_score'] !== null
                && abs(
                    (float) $point['z_score']
                ) >= 2
            ) {
                $anomalyCoordinates[] = [
                    'x' => round($x, 2),

                    'y' => round(
                        $revenueY,
                        2
                    ),

                    'label' =>
                        $point['label'],

                    'value' =>
                        $point['revenue'],

                    'z_score' =>
                        $point['z_score'],

                    'type' =>
                        $point['z_score'] > 0
                            ? 'increase'
                            : 'decrease',
                ];
            }
        }

        $forecastCoordinates = [];

        if (
            $historicalCount > 0
            && $forecastPoints !== []
        ) {
            $lastHistoricalPoint =
                $points->last();

            $lastHistoricalIndex =
                $historicalCount - 1;

            $forecastCoordinates[] =
                round(
                    $xPosition(
                        $lastHistoricalIndex
                    ),
                    2
                )
                . ','
                . round(
                    $yPosition(
                        (float) $lastHistoricalPoint[
                            'revenue'
                        ]
                    ),
                    2
                );

            foreach (
                $forecastPoints as $offset => $point
            ) {
                $index =
                    $historicalCount
                    + $offset;

                $forecastCoordinates[] =
                    round(
                        $xPosition($index),
                        2
                    )
                    . ','
                    . round(
                        $yPosition(
                            (float) $point[
                                'revenue'
                            ]
                        ),
                        2
                    );
            }
        }

        $combinedLabels = $points
            ->map(
                fn (array $point): array => [
                    'label' =>
                        $point['label'],

                    'type' =>
                        'historical',
                ]
            )
            ->concat(
                collect($forecastPoints)
                    ->map(
                        fn (
                            array $point
                        ): array => [
                            'label' =>
                                $point['label'],

                            'type' =>
                                'forecast',
                        ]
                    )
            )
            ->values();

        $labelInterval = max(
            1,
            (int) ceil(
                $combinedLabels->count()
                / 8
            )
        );

        $labels = [];

        foreach (
            $combinedLabels as $index => $label
        ) {
            if (
                $index % $labelInterval !== 0
                && $index
                    !== $combinedLabels->count()
                        - 1
            ) {
                continue;
            }

            $labels[] = [
                'x' => round(
                    $xPosition($index),
                    2
                ),

                'label' =>
                    $label['label'],

                'type' =>
                    $label['type'],
            ];
        }

        $horizontalGuides = [];

        for (
            $guide = 0;
            $guide <= 4;
            $guide++
        ) {
            $ratio = $guide / 4;

            $value =
                $maximum
                * (1 - $ratio);

            $horizontalGuides[] = [
                'y' => round(
                    $topPadding
                    + (
                        $plotHeight
                        * $ratio
                    ),
                    2
                ),

                'value' =>
                    $value,
            ];
        }

        return [
            'width' => $width,

            'height' => $height,

            'left_padding' =>
                $leftPadding,

            'right_padding' =>
                $rightPadding,

            'top_padding' =>
                $topPadding,

            'bottom_padding' =>
                $bottomPadding,

            'plot_width' =>
                $plotWidth,

            'plot_height' =>
                $plotHeight,

            'maximum' =>
                $maximum,

            'revenue_points' =>
                implode(
                    ' ',
                    $revenueCoordinates
                ),

            'moving_average_points' =>
                implode(
                    ' ',
                    $movingAverageCoordinates
                ),

            'forecast_points' =>
                implode(
                    ' ',
                    $forecastCoordinates
                ),

            'anomalies' =>
                $anomalyCoordinates,

            'labels' => $labels,

            'horizontal_guides' =>
                $horizontalGuides,

            'forecast_start_x' =>
                $historicalCount > 0
                    ? round(
                        $xPosition(
                            $historicalCount - 1
                        ),
                        2
                    )
                    : null,
        ];
    }

    private function classifyZScore(
        ?float $zScore
    ): string {
        if ($zScore === null) {
            return 'Belum Tersedia';
        }

        return match (true) {
            $zScore >= 2 =>
                'Kenaikan Signifikan',

            $zScore <= -2 =>
                'Penurunan Signifikan',

            $zScore >= 1 =>
                'Di Atas Pola Normal',

            $zScore <= -1 =>
                'Di Bawah Pola Normal',

            default =>
                'Normal',
        };
    }

    private function resolveGranularity(
        Carbon $start,
        Carbon $end
    ): string {
        $days = $start->diffInDays(
            $end
        );

        return match (true) {
            $days <= 2 =>
                'hourly',

            $days <= 120 =>
                'daily',

            default =>
                'monthly',
        };
    }

    private function buildBuckets(
        Carbon $start,
        Carbon $end,
        string $granularity
    ): Collection {
        $buckets = collect();

        $cursor = match ($granularity) {
            'hourly' =>
                $start
                    ->copy()
                    ->startOfHour(),

            'monthly' =>
                $start
                    ->copy()
                    ->startOfMonth(),

            default =>
                $start
                    ->copy()
                    ->startOfDay(),
        };

        $lastBucket = match ($granularity) {
            'hourly' =>
                $end
                    ->copy()
                    ->startOfHour(),

            'monthly' =>
                $end
                    ->copy()
                    ->startOfMonth(),

            default =>
                $end
                    ->copy()
                    ->startOfDay(),
        };

        while (
            $cursor->lessThanOrEqualTo(
                $lastBucket
            )
        ) {
            $buckets->push(
                $cursor->copy()
            );

            $cursor = match ($granularity) {
                'hourly' =>
                    $cursor->addHour(),

                'monthly' =>
                    $cursor
                        ->addMonthNoOverflow(),

                default =>
                    $cursor->addDay(),
            };
        }

        return $buckets;
    }

    private function bucketKey(
        Carbon $date,
        string $granularity
    ): string {
        return match ($granularity) {
            'hourly' =>
                $date->format('Y-m-d-H'),

            'monthly' =>
                $date->format('Y-m'),

            default =>
                $date->format('Y-m-d'),
        };
    }

    private function bucketLabel(
        Carbon $date,
        string $granularity
    ): string {
        return match ($granularity) {
            'hourly' =>
                $date
                    ->locale('id')
                    ->isoFormat('D MMM HH:00'),

            'monthly' =>
                $date
                    ->locale('id')
                    ->isoFormat('MMM Y'),

            default =>
                $date
                    ->locale('id')
                    ->isoFormat('D MMM'),
        };
    }
}
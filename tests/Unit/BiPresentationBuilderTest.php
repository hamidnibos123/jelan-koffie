<?php

namespace Tests\Unit;

use App\Services\BiPresentationBuilder;
use PHPUnit\Framework\TestCase;

class BiPresentationBuilderTest extends TestCase
{
    public function test_membangun_ringkasan_keputusan_owner(): void
    {
        $currentMetrics = [
            'revenue' => 12_000_000,
            'transactions' => 240,
            'items' => 420,
            'purchases' => 4_200_000,
            'cash_revenue' => 8_000_000,
            'cash_purchases' => 3_000_000,
            'net_cash_flow' => 5_000_000,
            'revenue_purchase_difference' => 7_800_000,
            'average_transaction' => 50_000,
            'purchase_ratio' => 35.0,
            'detail_rows' => 350,
            'purchase_records' => 30,
        ];

        $previousMetrics = [
            'revenue' => 10_000_000,
            'transactions' => 200,
            'items' => 350,
            'purchases' => 3_000_000,
            'cash_revenue' => 7_000_000,
            'cash_purchases' => 2_000_000,
            'net_cash_flow' => 5_000_000,
            'revenue_purchase_difference' => 7_000_000,
            'average_transaction' => 50_000,
            'purchase_ratio' => 30.0,
            'detail_rows' => 300,
            'purchase_records' => 24,
        ];

        $menuPerformance = [
            [
                'menu_id' => 1,
                'name' => 'Americano',
                'category' => 'Kopi',
                'quantity' => 120,
                'revenue' => 3_600_000,
                'transactions' => 100,
                'contribution' => 30.0,
                'abc' => 'A',
                'cumulative_contribution' => 30.0,
                'matrix' => 'Bintang',
            ],

            [
                'menu_id' => 2,
                'name' => 'Cappuccino',
                'category' => 'Kopi',
                'quantity' => 80,
                'revenue' => 2_400_000,
                'transactions' => 70,
                'contribution' => 20.0,
                'abc' => 'A',
                'cumulative_contribution' => 50.0,
                'matrix' => 'Potensial',
            ],
        ];

        $heatmap = [
            'peak' => [
                'day_number' => 5,
                'day_name' => 'Jumat',
                'hour' => 19,
                'transactions' => 28,
            ],
        ];

        $trendAnalysis = [
            'total_points' => 30,
            'non_zero_points' => 27,
            'moving_average_window' => 7,
            'anomaly_count' => 2,

            'forecast' => [
                'available' => true,
                'message' => 'Proyeksi tersedia.',
                'r_squared' => 0.82,
                'reliability' => 'Pola historis kuat',
                'direction' => 'Meningkat',
                'next_value' => 450_000,
            ],
        ];

        $insights = [
            [
                'type' => 'warning',
                'title' => 'Rasio Pembelian Meningkat',
                'finding' => 'Rasio pembelian meningkat 5 poin.',
                'recommendation' =>
                    'Periksa kenaikan harga bahan dan efisiensi penggunaan bahan.',
            ],

            [
                'type' => 'opportunity',
                'title' =>
                    'Menu Americano Memberikan Kontribusi Tinggi',
                'finding' =>
                    'Americano menjadi menu dengan pendapatan tertinggi.',
                'recommendation' =>
                    'Pertahankan stok dan kualitas Americano.',
            ],
        ];

        $result = (new BiPresentationBuilder())->build(
            currentMetrics: $currentMetrics,
            previousMetrics: $previousMetrics,
            menuPerformance: $menuPerformance,
            heatmap: $heatmap,
            trendAnalysis: $trendAnalysis,
            insights: $insights
        );

        $this->assertSame(
            'Bertumbuh',
            $result['decision_summary']['condition']['value']
        );

        $this->assertSame(
            'Rasio Pembelian Meningkat',
            $result['decision_summary']['priority']['value']
        );

        $this->assertSame(
            'Americano',
            $result['decision_summary']['opportunity']['value']
        );

        $this->assertSame(
            'Jumat, 19:00–20:00',
            $result['decision_summary']['strategic_time']['value']
        );

        $this->assertSame(
            'Periksa kenaikan harga bahan dan efisiensi penggunaan bahan.',
            $result['decision_summary']['recommendation']['value']
        );
    }

    public function test_menghasilkan_data_pendukung_yang_transparan(): void
    {
        $currentMetrics = [
            'revenue' => 12_000_000,
            'transactions' => 240,
            'items' => 420,
            'purchases' => 4_200_000,
            'purchase_ratio' => 35.0,
        ];

        $previousMetrics = [
            'revenue' => 10_000_000,
            'transactions' => 200,
            'items' => 350,
            'purchases' => 3_000_000,
            'purchase_ratio' => 30.0,
        ];

        $menuPerformance = [
            [
                'name' => 'Americano',
                'quantity' => 120,
                'revenue' => 3_600_000,
                'contribution' => 30.0,
                'abc' => 'A',
                'matrix' => 'Bintang',
            ],
        ];

        $heatmap = [
            'peak' => [
                'day_name' => 'Jumat',
                'hour' => 19,
                'transactions' => 28,
            ],
        ];

        $trendAnalysis = [
            'total_points' => 30,
            'non_zero_points' => 27,
            'moving_average_window' => 7,
            'anomaly_count' => 2,

            'forecast' => [
                'available' => true,
                'r_squared' => 0.82,
                'reliability' => 'Pola historis kuat',
                'next_value' => 450_000,
            ],
        ];

        $result = (new BiPresentationBuilder())->build(
            currentMetrics: $currentMetrics,
            previousMetrics: $previousMetrics,
            menuPerformance: $menuPerformance,
            heatmap: $heatmap,
            trendAnalysis: $trendAnalysis,
            insights: []
        );

        $supportingData =
            $result['supporting_data'];

        $this->assertCount(
            6,
            $supportingData
        );

        $this->assertSame(
            'Perbandingan Pendapatan',
            $supportingData[0]['title']
        );

        $this->assertSame(
            '+20,0%',
            $supportingData[0]['result']
        );

        $this->assertSame(
            '35,0%',
            $supportingData[2]['result']
        );

        $this->assertStringContainsString(
            'Americano',
            $supportingData[3]['result']
        );

        $this->assertStringContainsString(
            'Jumat',
            $supportingData[4]['result']
        );

        $this->assertSame(
            'Rp 450.000',
            $supportingData[5]['result']
        );
    }

    public function test_seluruh_metode_tersedia_saat_data_memenuhi_persyaratan(): void
    {
        $currentMetrics = [
            'revenue' => 12_000_000,
            'transactions' => 240,
            'items' => 420,
            'purchases' => 4_200_000,
            'purchase_ratio' => 35.0,
        ];

        $previousMetrics = [
            'revenue' => 10_000_000,
            'transactions' => 200,
            'items' => 350,
            'purchases' => 3_000_000,
            'purchase_ratio' => 30.0,
        ];

        $menuPerformance = [
            [
                'name' => 'Americano',
                'quantity' => 120,
                'revenue' => 3_600_000,
                'contribution' => 30.0,
                'abc' => 'A',
                'matrix' => 'Bintang',
            ],
        ];

        $heatmap = [
            'peak' => [
                'day_name' => 'Jumat',
                'hour' => 19,
                'transactions' => 28,
            ],
        ];

        $trendAnalysis = [
            'total_points' => 30,
            'non_zero_points' => 27,
            'moving_average_window' => 7,
            'anomaly_count' => 2,

            'forecast' => [
                'available' => true,
                'message' => 'Proyeksi tersedia.',
                'r_squared' => 0.82,
            ],
        ];

        $result = (new BiPresentationBuilder())->build(
            currentMetrics: $currentMetrics,
            previousMetrics: $previousMetrics,
            menuPerformance: $menuPerformance,
            heatmap: $heatmap,
            trendAnalysis: $trendAnalysis,
            insights: []
        );

        $readiness =
            $result['data_readiness'];

        $this->assertSame(
            100,
            $readiness['score']
        );

        $this->assertSame(
            'good',
            $readiness['code']
        );

        $this->assertSame(
            'Data Memadai',
            $readiness['label']
        );

        $this->assertSame(
            6,
            $readiness['available_methods']
        );

        $this->assertSame(
            6,
            $readiness['total_methods']
        );

        foreach ($readiness['methods'] as $method) {
            $this->assertTrue(
                $method['available'],
                "Metode {$method['name']} seharusnya tersedia."
            );
        }
    }

    public function test_metode_dinyatakan_terbatas_saat_data_belum_cukup(): void
    {
        $currentMetrics = [
            'revenue' => 250_000,
            'transactions' => 4,
            'items' => 6,
            'purchases' => 100_000,
            'purchase_ratio' => 40.0,
        ];

        $previousMetrics = [
            'revenue' => 0,
            'transactions' => 0,
            'items' => 0,
            'purchases' => 0,
            'purchase_ratio' => 0,
        ];

        $trendAnalysis = [
            'total_points' => 4,
            'non_zero_points' => 2,
            'moving_average_window' => 7,
            'anomaly_count' => 0,

            'forecast' => [
                'available' => false,
                'message' =>
                    'Data historis belum mencukupi.',
            ],
        ];

        $result = (new BiPresentationBuilder())->build(
            currentMetrics: $currentMetrics,
            previousMetrics: $previousMetrics,
            menuPerformance: [],
            heatmap: [
                'peak' => [
                    'transactions' => 0,
                ],
            ],
            trendAnalysis: $trendAnalysis,
            insights: []
        );

        $readiness =
            $result['data_readiness'];

        $this->assertLessThan(
            50,
            $readiness['score']
        );

        $this->assertSame(
            'insufficient',
            $readiness['code']
        );

        $this->assertSame(
            'Data Belum Memadai',
            $readiness['label']
        );

        $this->assertLessThan(
            $readiness['total_methods'],
            $readiness['available_methods']
        );
    }
}
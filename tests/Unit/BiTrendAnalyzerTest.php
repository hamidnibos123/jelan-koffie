<?php

namespace Tests\Unit;

use App\Models\Sale;
use App\Services\BiTrendAnalyzer;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class BiTrendAnalyzerTest extends TestCase
{
    private function makeSaleRow(
        int $id,
        int $transactionId,
        Carbon $transactionDate,
        float $totalPrice,
        int $quantity
    ): Sale {
        $sale = new Sale([
            'transaction_id' => $transactionId,
            'menu_id' => 1,
            'transaction_date' => $transactionDate,
            'quantity' => $quantity,
            'unit_price' => $totalPrice / max(1, $quantity),
            'total_price' => $totalPrice,
            'payment_status' => 'paid',
            'payment_method' => 'cash',
        ]);

        $sale->setAttribute('id', $id);

        return $sale;
    }

    public function test_satu_nota_multi_item_dihitung_sebagai_satu_transaksi(): void
    {
        $start = Carbon::create(
            2026,
            5,
            1,
            0,
            0,
            0,
            'Asia/Makassar'
        )->startOfDay();

        $end = Carbon::create(
            2026,
            5,
            10,
            23,
            59,
            59,
            'Asia/Makassar'
        );

        $revenues = [
            100_000,
            110_000,
            120_000,
            130_000,
            140_000,
            150_000,
            160_000,
            1_000_000,
            180_000,
            190_000,
        ];

        $sales = collect();

        foreach ($revenues as $index => $revenue) {
            $transactionDate = $start
                ->copy()
                ->addDays($index)
                ->setTime(19, 0);

            $transactionId = $index + 1;

            /*
             * Satu nomor nota memiliki dua detail menu.
             */
            $sales->push(
                $this->makeSaleRow(
                    id: ($index * 2) + 1,
                    transactionId: $transactionId,
                    transactionDate: $transactionDate,
                    totalPrice: $revenue * 0.6,
                    quantity: 1
                )
            );

            $sales->push(
                $this->makeSaleRow(
                    id: ($index * 2) + 2,
                    transactionId: $transactionId,
                    transactionDate: $transactionDate,
                    totalPrice: $revenue * 0.4,
                    quantity: 2
                )
            );
        }

        $result = (new BiTrendAnalyzer())->analyze(
            sales: $sales,
            periodStart: $start,
            periodEnd: $end
        );

        $this->assertSame(
            'daily',
            $result['granularity']
        );

        $this->assertSame(
            7,
            $result['moving_average_window']
        );

        $this->assertSame(
            10,
            $result['total_points']
        );

        $this->assertSame(
            10,
            $result['non_zero_points']
        );

        /*
         * Dua detail menu tetap dihitung satu nota.
         */
        $this->assertSame(
            1,
            $result['points'][0]['transactions']
        );

        $this->assertSame(
            3,
            $result['points'][0]['items']
        );

        $this->assertEquals(
            100_000.0,
            $result['points'][0]['revenue']
        );
    }

    public function test_moving_average_menggunakan_tujuh_periode_sebelumnya(): void
    {
        $start = Carbon::create(
            2026,
            5,
            1,
            0,
            0,
            0,
            'Asia/Makassar'
        )->startOfDay();

        $end = $start
            ->copy()
            ->addDays(9)
            ->endOfDay();

        $revenues = [
            100_000,
            110_000,
            120_000,
            130_000,
            140_000,
            150_000,
            160_000,
            1_000_000,
            180_000,
            190_000,
        ];

        $sales = collect();

        foreach ($revenues as $index => $revenue) {
            $sales->push(
                $this->makeSaleRow(
                    id: $index + 1,
                    transactionId: $index + 1,
                    transactionDate: $start
                        ->copy()
                        ->addDays($index)
                        ->setTime(18, 30),
                    totalPrice: $revenue,
                    quantity: 1
                )
            );
        }

        $result = (new BiTrendAnalyzer())->analyze(
            sales: $sales,
            periodStart: $start,
            periodEnd: $end
        );

        /*
         * (100.000 + 110.000 + 120.000 + 130.000
         * + 140.000 + 150.000 + 160.000) ÷ 7
         * = 130.000
         */
        $this->assertEquals(
            130_000.0,
            $result['points'][7]['moving_average']
        );
    }

    public function test_z_score_mendeteksi_kenaikan_pendapatan_signifikan(): void
    {
        $start = Carbon::create(
            2026,
            5,
            1,
            0,
            0,
            0,
            'Asia/Makassar'
        )->startOfDay();

        $end = $start
            ->copy()
            ->addDays(9)
            ->endOfDay();

        $revenues = [
            100_000,
            110_000,
            120_000,
            130_000,
            140_000,
            150_000,
            160_000,
            1_000_000,
            180_000,
            190_000,
        ];

        $sales = collect();

        foreach ($revenues as $index => $revenue) {
            $sales->push(
                $this->makeSaleRow(
                    id: $index + 1,
                    transactionId: $index + 1,
                    transactionDate: $start
                        ->copy()
                        ->addDays($index)
                        ->setTime(19, 0),
                    totalPrice: $revenue,
                    quantity: 1
                )
            );
        }

        $result = (new BiTrendAnalyzer())->analyze(
            sales: $sales,
            periodStart: $start,
            periodEnd: $end
        );

        $anomalyPoint = $result['points'][7];

        $this->assertEquals(
            1_000_000.0,
            $anomalyPoint['revenue']
        );

        $this->assertGreaterThan(
            2,
            $anomalyPoint['z_score']
        );

        $this->assertSame(
            'Kenaikan Signifikan',
            $anomalyPoint['anomaly_status']
        );

        $this->assertGreaterThanOrEqual(
            1,
            $result['anomaly_count']
        );
    }

    public function test_regresi_linear_menghasilkan_proyeksi_saat_data_mencukupi(): void
    {
        $start = Carbon::create(
            2026,
            4,
            1,
            0,
            0,
            0,
            'Asia/Makassar'
        )->startOfDay();

        $end = $start
            ->copy()
            ->addDays(13)
            ->endOfDay();

        $sales = collect();

        /*
         * Pendapatan meningkat secara konsisten:
         * 100.000, 120.000, 140.000, dan seterusnya.
         */
        foreach (range(0, 13) as $index) {
            $revenue = 100_000
                + ($index * 20_000);

            $sales->push(
                $this->makeSaleRow(
                    id: $index + 1,
                    transactionId: $index + 1,
                    transactionDate: $start
                        ->copy()
                        ->addDays($index)
                        ->setTime(17, 0),
                    totalPrice: $revenue,
                    quantity: 1
                )
            );
        }

        $result = (new BiTrendAnalyzer())->analyze(
            sales: $sales,
            periodStart: $start,
            periodEnd: $end
        );

        $this->assertTrue(
            $result['forecast']['available']
        );

        $this->assertSame(
            'Meningkat',
            $result['forecast']['direction']
        );

        $this->assertGreaterThan(
            0,
            $result['forecast']['slope']
        );

        $this->assertGreaterThan(
            0.90,
            $result['forecast']['r_squared']
        );

        $this->assertGreaterThan(
            0,
            $result['forecast']['next_value']
        );

        $this->assertCount(
            7,
            $result['forecast']['points']
        );
    }

    public function test_proyeksi_tidak_dipaksakan_saat_data_belum_mencukupi(): void
    {
        $start = Carbon::create(
            2026,
            6,
            1,
            0,
            0,
            0,
            'Asia/Makassar'
        )->startOfDay();

        $end = $start
            ->copy()
            ->addDays(3)
            ->endOfDay();

        $sales = collect([
            $this->makeSaleRow(
                id: 1,
                transactionId: 1,
                transactionDate: $start
                    ->copy()
                    ->setTime(10, 0),
                totalPrice: 100_000,
                quantity: 1
            ),

            $this->makeSaleRow(
                id: 2,
                transactionId: 2,
                transactionDate: $start
                    ->copy()
                    ->addDay()
                    ->setTime(10, 0),
                totalPrice: 125_000,
                quantity: 1
            ),
        ]);

        $result = (new BiTrendAnalyzer())->analyze(
            sales: $sales,
            periodStart: $start,
            periodEnd: $end
        );

        $this->assertFalse(
            $result['forecast']['available']
        );

        $this->assertSame(
            [],
            $result['forecast']['points']
        );

        $this->assertSame(
            'insufficient',
            $result['data_quality']['status']
        );

        $this->assertSame(
            'Data Belum Cukup',
            $result['data_quality']['label']
        );
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('daily_closings')->truncate();
        DB::table('sales')->truncate();
        DB::table('menus')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // =====================================================================
        // 1. MENUS — Menu cafe realistis
        // =====================================================================

        $menus = [
            // ☕ Coffee (best seller)
            ['name' => 'Kopi Hitam',              'price' => 12000,  'category' => 'Coffee'],
            ['name' => 'Americano',               'price' => 18000,  'category' => 'Coffee'],
            ['name' => 'Cappuccino',              'price' => 25000,  'category' => 'Coffee'],
            ['name' => 'Latte',                   'price' => 28000,  'category' => 'Coffee'],
            ['name' => 'Caramel Macchiato',       'price' => 32000,  'category' => 'Coffee'],
            ['name' => 'Es Kopi Susu',            'price' => 22000,  'category' => 'Coffee'],
            ['name' => 'Cold Brew',               'price' => 28000,  'category' => 'Coffee'],
            ['name' => 'Vietnam Drip',            'price' => 20000,  'category' => 'Coffee'],
            ['name' => 'Espresso',                'price' => 15000,  'category' => 'Coffee'],
            ['name' => 'Flat White',              'price' => 27000,  'category' => 'Coffee'],

            // 🧋 Non Coffee
            ['name' => 'Matcha Latte',            'price' => 28000,  'category' => 'Non Coffee'],
            ['name' => 'Taro Latte',              'price' => 28000,  'category' => 'Non Coffee'],
            ['name' => 'Chocolate',               'price' => 25000,  'category' => 'Non Coffee'],
            ['name' => 'Red Velvet Latte',        'price' => 30000,  'category' => 'Non Coffee'],
            ['name' => 'Es Teh Tarik',            'price' => 15000,  'category' => 'Non Coffee'],
            ['name' => 'Lemon Tea',               'price' => 18000,  'category' => 'Non Coffee'],

            // 🍰 Makanan
            ['name' => 'Croissant',               'price' => 22000,  'category' => 'Makanan'],
            ['name' => 'Roti Bakar Nutella',      'price' => 20000,  'category' => 'Makanan'],
            ['name' => 'Sandwich Tuna',           'price' => 28000,  'category' => 'Makanan'],
            ['name' => 'Pasta Carbonara',         'price' => 45000,  'category' => 'Makanan'],
            ['name' => 'Nasi Goreng Cafe',        'price' => 38000,  'category' => 'Makanan'],
            ['name' => 'French Fries',            'price' => 22000,  'category' => 'Makanan'],
            ['name' => 'Chicken Wings',           'price' => 42000,  'category' => 'Makanan'],

            // 🍰 Dessert
            ['name' => 'Cheesecake',              'price' => 32000,  'category' => 'Dessert'],
            ['name' => 'Tiramisu',                'price' => 35000,  'category' => 'Dessert'],
            ['name' => 'Brownies',                'price' => 20000,  'category' => 'Dessert'],
        ];

        $now = Carbon::now();

        foreach ($menus as &$menu) {
            $menu['created_at'] = now();
            $menu['updated_at'] = now();
        }
        unset($menu);

        DB::table('menus')->insert($menus);

        // Ambil id menu dengan namanya
        $menuMap = DB::table('menus')->pluck('price', 'id')->toArray();
        $menuIds = array_keys($menuMap);

        // Menu berdasarkan kategori dengan bobot penjualan (makin tinggi makin sering terjual)
        // Coffee mendominasi ~55% transaksi
        $menuWeights = [];
        $allMenus = DB::table('menus')->get();
        foreach ($allMenus as $menu) {
            $menuWeights[$menu->id] = match($menu->category) {
                'Coffee'     => match(true) {
                    in_array($menu->name, ['Es Kopi Susu', 'Latte', 'Cappuccino']) => 18,
                    in_array($menu->name, ['Americano', 'Cold Brew', 'Caramel Macchiato']) => 12,
                    default => 7,
                },
                'Non Coffee' => match(true) {
                    in_array($menu->name, ['Matcha Latte', 'Chocolate']) => 10,
                    default => 6,
                },
                'Makanan'    => match(true) {
                    in_array($menu->name, ['French Fries', 'Roti Bakar Nutella']) => 8,
                    in_array($menu->name, ['Nasi Goreng Cafe', 'Chicken Wings']) => 6,
                    default => 4,
                },
                'Dessert'    => match(true) {
                    in_array($menu->name, ['Brownies', 'Cheesecake']) => 5,
                    default => 3,
                },
                default => 3,
            };
        }

        // Bulan Juni: Es Kopi Susu melonjak (untuk trigger getProductTrendInsight)
        $trendingMenuId = DB::table('menus')->where('name', 'Es Kopi Susu')->value('id');

        // =====================================================================
        // 2. SALES — Januari s/d Juni 2026
        // =====================================================================

        // Jam buka cafe & bobot transaksi per jam
        $peakHours = [
            7  => 4,   // buka, sepi
            8  => 8,   // mulai ramai (sarapan + ngopi pagi)
            9  => 10,
            10 => 9,
            11 => 8,
            12 => 12,  // makan siang
            13 => 11,
            14 => 9,   // agak sepi
            15 => 7,
            16 => 8,   // ngemil sore
            17 => 10,
            18 => 13,  // ramai sore-malam
            19 => 14,  // puncak malam
            20 => 12,
            21 => 8,
            22 => 4,   // mau tutup
        ];

        // Revenue target per bulan (realistis cafe kecil-menengah)
        // Dalam jutaan rupiah
        $monthlyTargetRevenue = [
            1 => 18_500_000,   // Januari
            2 => 17_800_000,   // Februari (bulan pendek)
            3 => 19_200_000,   // Maret
            4 => 20_100_000,   // April (mulai ramai)
            5 => 19_600_000,   // Mei
            6 => 22_000_000,   // Juni (melonjak — trigger BI insight)
        ];

        $sales = [];

        for ($month = 1; $month <= 6; $month++) {
            $targetDate  = Carbon::create(2026, $month, 1);
            $daysInMonth = $month === 6
                ? $now->day           // bulan berjalan: sampai hari ini
                : $targetDate->daysInMonth;

            $targetRevenue  = $monthlyTargetRevenue[$month];
            $avgRevenueDay  = $targetRevenue / $daysInMonth;

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date      = Carbon::create(2026, $month, $day);
                $dayOfWeek = $date->dayOfWeek; // 0=Sun, 6=Sat

                // Faktor hari: weekend lebih ramai
                $dayFactor = match(true) {
                    in_array($dayOfWeek, [5, 6]) => 1.35,  // Jumat & Sabtu
                    $dayOfWeek === 0             => 1.20,  // Minggu
                    $dayOfWeek === 1             => 0.85,  // Senin agak sepi
                    default                      => 1.00,
                };

                // Sedikit variasi acak harian ±10%
                $dailyVariance   = 1 + (rand(-10, 10) / 100);
                $targetDayRevenue = $avgRevenueDay * $dayFactor * $dailyVariance;

                $accumulated = 0;
                $iteration   = 0;

                while ($accumulated < $targetDayRevenue && $iteration < 200) {
                    $iteration++;

                    // Bulan Juni: Es Kopi Susu punya bobot ekstra (trigger Z-Score)
                    if ($month === 6 && rand(1, 100) <= 35) {
                        $menuId    = $trendingMenuId;
                        $menuPrice = DB::table('menus')->where('id', $menuId)->value('price');
                    } else {
                        $menuId    = $this->weightedRandom($menuWeights);
                        $menuPrice = $menuMap[$menuId];
                    }

                    $qty      = $this->randomQty($menuPrice);
                    $total    = $menuPrice * $qty;
                    $hour     = $this->weightedRandom($peakHours);
                    $minute   = rand(0, 59);
                    $second   = rand(0, 59);
                    $txDate   = $date->copy()->setTime($hour, $minute, $second);

                    $sales[] = [
                        'menu_id'          => $menuId,
                        'transaction_date' => $txDate->toDateTimeString(),
                        'quantity'         => $qty,
                        'unit_price'       => $menuPrice,
                        'total_price'      => $total,
                        'payment_status'   => 'paid',
                        'created_at'       => $txDate->toDateTimeString(),
                        'updated_at'       => $txDate->toDateTimeString(),
                    ];

                    $accumulated += $total;
                }

                // Tambahkan ~5% transaksi pending/cancelled (realistis)
                $extraCount = rand(1, 3);
                for ($e = 0; $e < $extraCount; $e++) {
                    $menuId    = $this->weightedRandom($menuWeights);
                    $menuPrice = $menuMap[$menuId];
                    $qty       = 1;
                    $hour      = $this->weightedRandom($peakHours);
                    $txDate    = $date->copy()->setTime($hour, rand(0, 59), rand(0, 59));
                    $status    = rand(0, 1) ? 'pending' : 'cancelled';

                    $sales[] = [
                        'menu_id'          => $menuId,
                        'transaction_date' => $txDate->toDateTimeString(),
                        'quantity'         => $qty,
                        'unit_price'       => $menuPrice,
                        'total_price'      => $menuPrice,
                        'payment_status'   => $status,
                        'created_at'       => $txDate->toDateTimeString(),
                        'updated_at'       => $txDate->toDateTimeString(),
                    ];
                }
            }
        }

        foreach (array_chunk($sales, 500) as $chunk) {
            DB::table('sales')->insert($chunk);
        }

        // =====================================================================
        // 3. DAILY CLOSINGS — 14 hari terakhir
        // =====================================================================

        $userId = DB::table('users')->value('id');

        $notes = [
            'Stok Es Kopi Susu hampir habis, ramai sekali hari ini. Siapkan stok lebih banyak besok.',
            'Operasional berjalan lancar. Mesin espresso perlu diservis minggu ini.',
            null,
            'Ramai di jam 19.00–21.00. Pertimbangkan tambah barista shift malam.',
            'Promo Caramel Macchiato berjalan baik, banyak pelanggan baru.',
            null,
            'Ada komplain soal wifi lemot. Hubungi provider segera.',
            'Hari yang bagus! Semua menu terjual habis sebelum jam 21.00.',
            null,
            'Cuaca hujan, pengunjung sedikit. Omset di bawah rata-rata.',
            'Live musik acoustic berhasil mendatangkan banyak pelanggan malam.',
            null,
            'Stok Croissant dan Tiramisu habis jam 15.00. Tambah order besok.',
            'Operasional normal. Kasir baru sudah mulai adaptasi dengan baik.',
        ];

        for ($i = 13; $i >= 0; $i--) {
            $closingDate = $now->copy()->subDays($i)->toDateString();

            $daySales = DB::table('sales')
                ->whereDate('transaction_date', $closingDate)
                ->where('payment_status', 'paid');

            $totalRevenue      = (float) $daySales->clone()->sum('total_price');
            $totalTransactions = (int)   $daySales->clone()->count();
            $totalItems        = (int)   $daySales->clone()->sum('quantity');

            // Skip kalau tidak ada data (misal hari libur tanpa transaksi)
            if ($totalTransactions === 0) {
                continue;
            }

            DB::table('daily_closings')->insert([
                'closing_date'       => $closingDate,
                'total_revenue'      => $totalRevenue,
                'total_transactions' => $totalTransactions,
                'total_items'        => $totalItems,
                'closed_by'          => $userId,
                'notes'              => $notes[13 - $i],
                'created_at'         => $now->copy()->subDays($i)->setTime(22, 30, 0),
                'updated_at'         => $now->copy()->subDays($i)->setTime(22, 30, 0),
            ]);
        }

        // =====================================================================
        // Laporan
        // =====================================================================

        $totalSales    = DB::table('sales')->where('payment_status', 'paid')->count();
        $totalRevenue  = DB::table('sales')->where('payment_status', 'paid')->sum('total_price');
        $totalMenus    = DB::table('menus')->count();
        $totalClosings = DB::table('daily_closings')->count();

        $this->command->info('');
        $this->command->info('✅ Demo data cafe berhasil dibuat!');
        $this->command->info('────────────────────────────────');
        $this->command->info("   Menu          : {$totalMenus} item");
        $this->command->info("   Transaksi     : {$totalSales} transaksi (paid)");
        $this->command->info("   Total Revenue : Rp " . number_format($totalRevenue, 0, ',', '.'));
        $this->command->info("   Daily Closing : {$totalClosings} hari");
        $this->command->info('────────────────────────────────');
        $this->command->info('   BI Insights yang akan aktif:');
        $this->command->info('   ✅ Pesan Admin (Closing Note)');
        $this->command->info('   ✅ Pola Penjualan Harian');
        $this->command->info('   ✅ Pendapatan Bulanan (Z-Score)');
        $this->command->info('   ✅ Menu Populer — Es Kopi Susu (Z-Score)');
        $this->command->info('   ✅ Jam Puncak — sekitar 19:00');
        $this->command->info('');
    }

    /**
     * Weighted random: pilih key berdasarkan bobot value.
     */
    private function weightedRandom(array $weights): int
    {
        $total      = array_sum($weights);
        $rand       = rand(1, $total);
        $cumulative = 0;

        foreach ($weights as $value => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) {
                return $value;
            }
        }

        return array_key_first($weights);
    }

    /**
     * Qty realistis: menu mahal cenderung order 1, menu murah bisa 2-3.
     */
    private function randomQty(float $price): int
    {
        if ($price >= 35000) {
            return rand(1, 2);
        }

        if ($price >= 20000) {
            return rand(1, 3);
        }

        return rand(1, 4);
    }
}
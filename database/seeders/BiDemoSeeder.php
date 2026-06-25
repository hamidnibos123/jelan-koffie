<?php

namespace Database\Seeders;

use App\Models\Menu;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class BiDemoSeeder extends Seeder
{
    private const TIMEZONE = 'Asia/Makassar';

    private const INVOICE_PREFIX = 'BI-DEMO-';

    private const NOTE_PREFIX = '[BI-DEMO]';

    public function run(): void
    {
        $this->validateStructure();

        $userId = $this->resolveUserId();

        DB::transaction(function () use ($userId): void {
            /*
             * Hanya menghapus data demo yang pernah dibuat
             * oleh seeder ini. Data lama lainnya tetap aman.
             */
            $this->deleteOldDemoData();

            $menus = $this->prepareMenus();

            /*
             * Periode pembanding: Mei 2026.
             */
            $this->seedPeriod(
                start: Carbon::create(
                    2026,
                    5,
                    1,
                    0,
                    0,
                    0,
                    self::TIMEZONE
                ),
                end: Carbon::create(
                    2026,
                    5,
                    31,
                    23,
                    59,
                    59,
                    self::TIMEZONE
                ),
                periodCode: 'PREV',
                baseInvoices: 7,
                anomalyDate: null,
                menus: $menus,
                userId: $userId
            );

            /*
             * Periode saat ini: Juni 2026.
             *
             * Jumlah transaksi dibuat lebih tinggi
             * agar menghasilkan pertumbuhan.
             */
            $this->seedPeriod(
                start: Carbon::create(
                    2026,
                    6,
                    1,
                    0,
                    0,
                    0,
                    self::TIMEZONE
                ),
                end: Carbon::create(
                    2026,
                    6,
                    24,
                    23,
                    59,
                    59,
                    self::TIMEZONE
                ),
                periodCode: 'CURR',
                baseInvoices: 10,
                anomalyDate: '2026-06-19',
                menus: $menus,
                userId: $userId
            );

            /*
             * Pembelian Mei sekitar 29% dari pendapatan.
             */
            $this->seedPurchases(
                start: Carbon::create(
                    2026,
                    5,
                    1,
                    0,
                    0,
                    0,
                    self::TIMEZONE
                ),
                end: Carbon::create(
                    2026,
                    5,
                    31,
                    23,
                    59,
                    59,
                    self::TIMEZONE
                ),
                ratio: 0.29,
                periodLabel: 'Mei 2026',
                userId: $userId
            );

            /*
             * Pembelian Juni sekitar 38% dari pendapatan.
             *
             * Kenaikan rasio ini akan menghasilkan
             * insight yang perlu diperhatikan Owner.
             */
            $this->seedPurchases(
                start: Carbon::create(
                    2026,
                    6,
                    1,
                    0,
                    0,
                    0,
                    self::TIMEZONE
                ),
                end: Carbon::create(
                    2026,
                    6,
                    24,
                    23,
                    59,
                    59,
                    self::TIMEZONE
                ),
                ratio: 0.38,
                periodLabel: 'Juni 2026',
                userId: $userId
            );
        }, 3);

        $this->printSummary();
    }

    private function validateStructure(): void
    {
        $requiredTables = [
            'users',
            'menus',
            'transactions',
            'sales',
            'purchases',
        ];

        foreach ($requiredTables as $table) {
            if (! Schema::hasTable($table)) {
                throw new RuntimeException(
                    "Tabel [{$table}] belum tersedia. Jalankan migration project terlebih dahulu."
                );
            }
        }

        $requiredSalesColumns = [
            'transaction_id',
            'unit_price',
            'payment_method',
        ];

        foreach ($requiredSalesColumns as $column) {
            if (! Schema::hasColumn('sales', $column)) {
                throw new RuntimeException(
                    "Kolom [sales.{$column}] belum tersedia. Pastikan migration transaksi multi-item telah dijalankan."
                );
            }
        }
    }

    private function resolveUserId(): int
    {
        $query = DB::table('users');

        /*
         * Admin diprioritaskan sebagai pencatat transaksi.
         * Jika tidak ada Admin, gunakan Owner atau user pertama.
         */
        if (Schema::hasColumn('users', 'role')) {
            $query->orderByRaw(
                "
                CASE
                    WHEN role = 'admin' THEN 1
                    WHEN role = 'owner' THEN 2
                    ELSE 3
                END
                "
            );
        }

        $userId = $query
            ->orderBy('id')
            ->value('id');

        if (! $userId) {
            throw new RuntimeException(
                'Belum ada akun pada tabel users. Jalankan UserSeeder atau buat akun Admin/Owner terlebih dahulu.'
            );
        }

        return (int) $userId;
    }

    private function deleteOldDemoData(): void
    {
        $transactionIds = DB::table('transactions')
            ->where(
                'invoice_number',
                'like',
                self::INVOICE_PREFIX . '%'
            )
            ->pluck('id');

        /*
         * Detail sales harus dihapus lebih dahulu
         * karena memiliki foreign key ke transactions.
         */
        if ($transactionIds->isNotEmpty()) {
            DB::table('sales')
                ->whereIn(
                    'transaction_id',
                    $transactionIds
                )
                ->delete();

            DB::table('transactions')
                ->whereIn('id', $transactionIds)
                ->delete();
        }

        DB::table('purchases')
            ->where(
                'notes',
                'like',
                self::NOTE_PREFIX . '%'
            )
            ->delete();
    }

    /**
     * @return array<string, array{id: int, price: float}>
     */
    private function prepareMenus(): array
    {
        $definitions = [
            [
                'name' => 'Es Kopi Susu',
                'price' => 22000,
                'category' => 'Coffee',
            ],
            [
                'name' => 'Americano',
                'price' => 18000,
                'category' => 'Coffee',
            ],
            [
                'name' => 'Lemon Tea',
                'price' => 18000,
                'category' => 'Non Coffee',
            ],
            [
                'name' => 'Caramel Macchiato',
                'price' => 32000,
                'category' => 'Coffee',
            ],
            [
                'name' => 'Chicken Wings',
                'price' => 42000,
                'category' => 'Makanan',
            ],
            [
                'name' => 'Tiramisu',
                'price' => 35000,
                'category' => 'Dessert',
            ],
            [
                'name' => 'Croissant',
                'price' => 22000,
                'category' => 'Makanan',
            ],
            [
                'name' => 'Espresso',
                'price' => 15000,
                'category' => 'Coffee',
            ],
        ];

        $menus = [];

        foreach ($definitions as $definition) {
            /*
             * Menu yang sudah ada tidak ditimpa.
             * Seeder hanya membuat menu jika belum tersedia.
             */
            $menu = Menu::query()->firstOrCreate(
                [
                    'name' => $definition['name'],
                ],
                [
                    'price' => $definition['price'],
                    'category' => $definition['category'],
                ]
            );

            $menus[$definition['name']] = [
                'id' => (int) $menu->id,
                'price' => (float) $menu->price,
            ];
        }

        return $menus;
    }

    /**
     * @param array<string, array{id: int, price: float}> $menus
     */
    private function seedPeriod(
        Carbon $start,
        Carbon $end,
        string $periodCode,
        int $baseInvoices,
        ?string $anomalyDate,
        array $menus,
        int $userId
    ): void {
        /*
         * Nama yang diulang memiliki probabilitas
         * kemunculan yang lebih tinggi.
         *
         * Distribusi ini akan menghasilkan:
         * - menu Bintang
         * - menu Populer
         * - menu Potensial
         * - menu Kurang Diminati
         */
        $menuPool = [
            'Es Kopi Susu',
            'Es Kopi Susu',
            'Es Kopi Susu',
            'Es Kopi Susu',
            'Es Kopi Susu',
            'Es Kopi Susu',
            'Es Kopi Susu',
            'Es Kopi Susu',

            'Lemon Tea',
            'Lemon Tea',
            'Lemon Tea',
            'Lemon Tea',
            'Lemon Tea',
            'Lemon Tea',

            'Americano',
            'Americano',
            'Americano',
            'Americano',
            'Americano',

            'Caramel Macchiato',
            'Caramel Macchiato',
            'Caramel Macchiato',

            'Chicken Wings',
            'Chicken Wings',
            'Chicken Wings',

            'Tiramisu',
            'Tiramisu',

            'Croissant',
            'Croissant',

            'Espresso',
        ];

        $paymentMethods = [
            'cash',
            'qris',
            'cash',
            'qris',
            'transfer',
            'cash',
            'debit',
        ];

        $date = $start
            ->copy()
            ->startOfDay();

        while ($date->lessThanOrEqualTo($end)) {
            $invoiceCount = $baseInvoices
                + ($date->day % 3);

            /*
             * Jumat dan Sabtu dibuat lebih ramai.
             */
            $invoiceCount += match ($date->dayOfWeekIso) {
                5 => 5,
                6 => 3,
                7 => 1,
                default => 0,
            };

            $isAnomaly = $anomalyDate !== null
                && $anomalyDate === $date->toDateString();

            /*
             * Tambahan transaksi besar untuk menghasilkan
             * anomali Z-Score.
             */
            if ($isAnomaly) {
                $invoiceCount += 35;
            }

            for (
                $invoiceIndex = 1;
                $invoiceIndex <= $invoiceCount;
                $invoiceIndex++
            ) {
                $transactionDate =
                    $this->transactionTime(
                        date: $date,
                        invoiceIndex: $invoiceIndex,
                        isAnomaly: $isAnomaly
                    );

                /*
                 * Satu nota memiliki 1 sampai 3 menu.
                 */
                $itemCount = 1
                    + (
                        (
                            $invoiceIndex
                            + $date->day
                        ) % 3
                    );

                $menuNames =
                    $this->selectMenuNames(
                        pool: $menuPool,
                        count: $itemCount,
                        seed: (
                            $date->day * 17
                        ) + (
                            $invoiceIndex * 7
                        )
                    );

                $items = [];
                $totalAmount = 0.0;

                foreach (
                    $menuNames
                    as $itemIndex => $menuName
                ) {
                    /*
                     * Sebagian detail memiliki quantity 2.
                     */
                    $quantity = (
                        (
                            $invoiceIndex
                            + $itemIndex
                            + $date->day
                        ) % 8 === 0
                    )
                        ? 2
                        : 1;

                    $unitPrice =
                        $menus[$menuName]['price'];

                    $subtotal =
                        $unitPrice * $quantity;

                    $totalAmount += $subtotal;

                    $items[] = [
                        'menu_id' =>
                            $menus[$menuName]['id'],

                        'quantity' =>
                            $quantity,

                        'unit_price' =>
                            $unitPrice,

                        'total_price' =>
                            $subtotal,
                    ];
                }

                $paymentMethod =
                    $paymentMethods[
                        (
                            $invoiceIndex
                            + $date->day
                        ) % count($paymentMethods)
                    ];

                $invoiceNumber = sprintf(
                    '%s%s-%s-%03d',
                    self::INVOICE_PREFIX,
                    $periodCode,
                    $date->format('Ymd'),
                    $invoiceIndex
                );

                /*
                 * Buat header nota.
                 */
                $transactionId =
                    DB::table('transactions')
                        ->insertGetId([
                            'invoice_number' =>
                                $invoiceNumber,

                            'transaction_date' =>
                                $transactionDate,

                            'payment_status' =>
                                'paid',

                            'payment_method' =>
                                $paymentMethod,

                            'total_amount' =>
                                $totalAmount,

                            'notes' =>
                                self::NOTE_PREFIX
                                . ' Data demonstrasi Business Intelligence.',

                            'created_by' =>
                                $userId,

                            'created_at' =>
                                $transactionDate,

                            'updated_at' =>
                                $transactionDate,
                        ]);

                /*
                 * Buat detail menu untuk nota tersebut.
                 */
                foreach ($items as $item) {
                    DB::table('sales')->insert([
                        'transaction_id' =>
                            $transactionId,

                        'menu_id' =>
                            $item['menu_id'],

                        'transaction_date' =>
                            $transactionDate,

                        'quantity' =>
                            $item['quantity'],

                        'unit_price' =>
                            $item['unit_price'],

                        'total_price' =>
                            $item['total_price'],

                        'payment_status' =>
                            'paid',

                        'payment_method' =>
                            $paymentMethod,

                        'created_at' =>
                            $transactionDate,

                        'updated_at' =>
                            $transactionDate,
                    ]);
                }
            }

            $date->addDay();
        }
    }

    private function transactionTime(
        Carbon $date,
        int $invoiceIndex,
        bool $isAnomaly
    ): Carbon {
        /*
         * Sebagian besar transaksi pada hari anomali
         * dipusatkan pukul 19.00.
         */
        if (
            $isAnomaly
            && $invoiceIndex <= 35
        ) {
            $hour = 19;
        } else {
            $hours = $date->dayOfWeekIso === 5
                ? [
                    9,
                    11,
                    12,
                    15,
                    18,
                    19,
                    19,
                    19,
                    20,
                    20,
                    21,
                ]
                : [
                    9,
                    10,
                    11,
                    12,
                    14,
                    16,
                    18,
                    19,
                    19,
                    20,
                    20,
                    21,
                ];

            $hour = $hours[
                (
                    $invoiceIndex
                    + $date->day
                ) % count($hours)
            ];
        }

        $minute = (
            ($invoiceIndex * 7)
            + ($date->day * 3)
        ) % 60;

        $second = (
            ($invoiceIndex * 11)
            + $date->day
        ) % 60;

        return $date
            ->copy()
            ->setTime(
                $hour,
                $minute,
                $second
            );
    }

    /**
     * @param array<int, string> $pool
     * @return array<int, string>
     */
    private function selectMenuNames(
        array $pool,
        int $count,
        int $seed
    ): array {
        $selected = [];
        $offset = 0;

        while (count($selected) < $count) {
            $name = $pool[
                (
                    $seed
                    + ($offset * 11)
                ) % count($pool)
            ];

            /*
             * Dalam satu nota, menu yang sama
             * tidak dimasukkan dua kali.
             */
            if (
                ! in_array(
                    $name,
                    $selected,
                    true
                )
            ) {
                $selected[] = $name;
            }

            $offset++;
        }

        return $selected;
    }

    private function seedPurchases(
        Carbon $start,
        Carbon $end,
        float $ratio,
        string $periodLabel,
        int $userId
    ): void {
        $revenue = (float) DB::table('sales')
            ->join(
                'transactions',
                'transactions.id',
                '=',
                'sales.transaction_id'
            )
            ->where(
                'transactions.invoice_number',
                'like',
                self::INVOICE_PREFIX . '%'
            )
            ->whereBetween(
                'sales.transaction_date',
                [
                    $start,
                    $end,
                ]
            )
            ->where(
                'sales.payment_status',
                'paid'
            )
            ->sum('sales.total_price');

        $targetTotal = round(
            $revenue * $ratio,
            2
        );

        $definitions = [
            [
                'day' => 2,
                'supplier' =>
                    'Supplier Kopi Nusantara',
                'item' =>
                    'Biji Kopi Arabika',
                'quantity' => 12,
                'unit' => 'kg',
                'share' => 0.26,
                'method' => 'transfer',
            ],
            [
                'day' => 6,
                'supplier' =>
                    'Distributor Susu Kandangan',
                'item' =>
                    'Susu UHT',
                'quantity' => 15,
                'unit' => 'box',
                'share' => 0.24,
                'method' => 'cash',
            ],
            [
                'day' => 10,
                'supplier' =>
                    'Toko Bahan Minuman',
                'item' =>
                    'Sirup dan Gula',
                'quantity' => 10,
                'unit' => 'pack',
                'share' => 0.13,
                'method' => 'qris',
            ],
            [
                'day' => 14,
                'supplier' =>
                    'Supplier Bahan Dapur',
                'item' =>
                    'Bahan Makanan',
                'quantity' => 8,
                'unit' => 'pack',
                'share' => 0.20,
                'method' => 'transfer',
            ],
            [
                'day' => 18,
                'supplier' =>
                    'Kemasan Banua',
                'item' =>
                    'Cup dan Kemasan',
                'quantity' => 12,
                'unit' => 'pack',
                'share' => 0.10,
                'method' => 'cash',
            ],
            [
                'day' => 22,
                'supplier' =>
                    'Toko Kebersihan Bersama',
                'item' =>
                    'Kebutuhan Kebersihan',
                'quantity' => 6,
                'unit' => 'pack',
                'share' => 0.07,
                'method' => 'cash',
            ],
        ];

        $allocated = 0.0;

        $lastIndex =
            count($definitions) - 1;

        foreach (
            $definitions
            as $index => $definition
        ) {
            /*
             * Baris terakhir menggunakan sisa pembagian
             * agar totalnya sama dengan target.
             */
            $totalPrice = $index === $lastIndex
                ? round(
                    $targetTotal - $allocated,
                    2
                )
                : round(
                    $targetTotal
                    * $definition['share'],
                    2
                );

            $allocated += $totalPrice;

            $purchaseDate = $start
                ->copy()
                ->day(
                    min(
                        $definition['day'],
                        $end->day
                    )
                )
                ->setTime(
                    9,
                    15,
                    0
                );

            DB::table('purchases')->insert([
                'purchase_date' =>
                    $purchaseDate,

                'supplier_name' =>
                    $definition['supplier'],

                'item_name' =>
                    $definition['item'],

                'quantity' =>
                    $definition['quantity'],

                'unit' =>
                    $definition['unit'],

                'unit_price' =>
                    round(
                        $totalPrice
                        / $definition['quantity'],
                        2
                    ),

                'total_price' =>
                    $totalPrice,

                'payment_method' =>
                    $definition['method'],

                'payment_status' =>
                    'paid',

                'created_by' =>
                    $userId,

                'notes' =>
                    self::NOTE_PREFIX
                    . " Pembelian demonstrasi periode {$periodLabel}.",

                'created_at' =>
                    $purchaseDate,

                'updated_at' =>
                    $purchaseDate,
            ]);
        }
    }

    private function printSummary(): void
    {
        $transactionIds =
            DB::table('transactions')
                ->where(
                    'invoice_number',
                    'like',
                    self::INVOICE_PREFIX . '%'
                )
                ->pluck('id');

        $detailCount = DB::table('sales')
            ->whereIn(
                'transaction_id',
                $transactionIds
            )
            ->count();

        $revenue = (float) DB::table('sales')
            ->whereIn(
                'transaction_id',
                $transactionIds
            )
            ->where(
                'payment_status',
                'paid'
            )
            ->sum('total_price');

        $purchaseCount =
            DB::table('purchases')
                ->where(
                    'notes',
                    'like',
                    self::NOTE_PREFIX . '%'
                )
                ->count();

        $purchaseTotal =
            (float) DB::table('purchases')
                ->where(
                    'notes',
                    'like',
                    self::NOTE_PREFIX . '%'
                )
                ->where(
                    'payment_status',
                    'paid'
                )
                ->sum('total_price');

        $this->command?->newLine();

        $this->command?->info(
            'Data demonstrasi Business Intelligence berhasil dibuat.'
        );

        $this->command?->line(
            'Data lama tetap dipertahankan. Seeder hanya mengganti data berlabel BI-DEMO.'
        );

        $this->command?->newLine();

        $this->command?->line(
            'Jumlah nota demo    : '
            . $transactionIds->count()
        );

        $this->command?->line(
            'Detail menu demo    : '
            . $detailCount
        );

        $this->command?->line(
            'Pendapatan demo     : Rp '
            . number_format(
                $revenue,
                0,
                ',',
                '.'
            )
        );

        $this->command?->line(
            'Catatan pembelian   : '
            . $purchaseCount
        );

        $this->command?->line(
            'Total pembelian     : Rp '
            . number_format(
                $purchaseTotal,
                0,
                ',',
                '.'
            )
        );

        $this->command?->newLine();

        $this->command?->info(
            'Buka BI Center dan pilih periode Juni 2026.'
        );

        $this->command?->line(
            'Periode pembanding otomatis menggunakan Mei 2026.'
        );

        $this->command?->line(
            'Anomali utama berada pada Jumat, 19 Juni 2026 pukul 19.00 WITA.'
        );
    }
}
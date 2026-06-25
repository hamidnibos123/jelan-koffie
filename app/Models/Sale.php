<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'menu_id',
        'transaction_date',
        'quantity',
        'unit_price',
        'total_price',
        'payment_status',
        'payment_method',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Sale $sale): void {
            $sale->quantity = max(
                1,
                (int) ($sale->quantity ?? 1)
            );

            if (
                ! $sale->unit_price
                && $sale->menu_id
            ) {
                $sale->unit_price = (float) Menu::query()
                    ->whereKey($sale->menu_id)
                    ->value('price');
            }

            $sale->total_price =
                (float) $sale->unit_price
                * (int) $sale->quantity;

            /*
             * Jika item menjadi bagian dari sebuah nota,
             * ambil tanggal dan metode pembayaran dari kepala nota.
             */
            if ($sale->transaction_id) {
                $transaction = Transaction::query()
                    ->find($sale->transaction_id);

                if ($transaction) {
                    $sale->transaction_date =
                        $transaction->transaction_date;

                    $sale->payment_status =
                        $transaction->payment_status;

                    $sale->payment_method =
                        $transaction->payment_method;
                }
            }
        });

        static::saved(function (Sale $sale): void {
            if (! $sale->transaction_id) {
                return;
            }

            Transaction::query()
                ->find($sale->transaction_id)
                ?->recalculateTotal();
        });

        static::deleted(function (Sale $sale): void {
            if (! $sale->transaction_id) {
                return;
            }

            Transaction::query()
                ->find($sale->transaction_id)
                ?->recalculateTotal();
        });
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(
            Transaction::class
        );
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function scopeDateRange(
        $query,
        $startDate,
        $endDate
    ) {
        return $query->whereBetween(
            'transaction_date',
            [$startDate, $endDate]
        );
    }

    public function scopeStatus(
        $query,
        $status
    ) {
        return $query->where(
            'payment_status',
            $status
        );
    }

    public function scopePaid($query)
    {
        return $query->where(
            'payment_status',
            'paid'
        );
    }

    public function scopeToday($query)
    {
        return $query->whereDate(
            'transaction_date',
            now('Asia/Makassar')->toDateString()
        );
    }

    public function scopeUnlocked($query)
    {
        $lastClosing = DailyClosing::query()
            ->latest('id')
            ->first();

        if (! $lastClosing) {
            return $query;
        }

        return $query->where(
            'transaction_date',
            '>',
            $lastClosing->created_at
        );
    }

    public function getTransactionHourAttribute(): int
    {
        return (int) $this->transaction_date
            ->format('H');
    }

    public static function isDateLocked(
        $date
    ): bool {
        return self::isTransactionDateLocked(
            $date
        );
    }

    public static function isTransactionDateLocked(
        $date
    ): bool {
        $lastClosing = DailyClosing::query()
            ->latest('id')
            ->first();

        if (! $lastClosing) {
            return false;
        }

        return Carbon::parse($date)
            ->lessThanOrEqualTo(
                $lastClosing->created_at
            );
    }

    public static function currentOperatingPeriodStart(): Carbon
    {
        $lastClosing = DailyClosing::query()
            ->latest('id')
            ->first();

        if (! $lastClosing) {
            return now('Asia/Makassar')
                ->startOfDay();
        }

        return (
            $lastClosing->new_day_started_at
            ?? $lastClosing->created_at
        )->copy();
    }

    public static function getTodaySummary(): array
    {
        if (DailyClosing::isCurrentlyClosed()) {
            return [
                'total_revenue' => 0,
                'total_transactions' => 0,
                'total_items' => 0,
            ];
        }

        $summaryQuery = self::query()
            ->paid()
            ->where(
                'transaction_date',
                '>=',
                self::currentOperatingPeriodStart()
            );

        /*
         * Transaksi dengan transaction_id dihitung per nota.
         * Data lama tanpa transaction_id dihitung per baris.
         */
        $transactionCount = (clone $summaryQuery)
            ->whereNotNull('transaction_id')
            ->distinct()
            ->count('transaction_id');

        $legacyTransactionCount = (clone $summaryQuery)
            ->whereNull('transaction_id')
            ->count();

        return [
            'total_revenue' => (float) (
                clone $summaryQuery
            )->sum('total_price'),

            'total_transactions' =>
                $transactionCount
                + $legacyTransactionCount,

            'total_items' => (int) (
                clone $summaryQuery
            )->sum('quantity'),
        ];
    }

    public function isLocked(): bool
    {
        if (! $this->transaction_date) {
            return false;
        }

        return self::isTransactionDateLocked(
            $this->transaction_date
        );
    }
}
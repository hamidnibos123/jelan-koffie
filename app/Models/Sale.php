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
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function getTransactionHourAttribute(): int
    {
        return (int) $this->transaction_date->format('H');
    }

    public static function isDateLocked($date): bool
    {
        return self::isTransactionDateLocked($date);
    }

    public static function isTransactionDateLocked($date): bool
    {
        $lastClosing = DailyClosing::query()->latest('id')->first();

        if (! $lastClosing) {
            return false;
        }

        return Carbon::parse($date)->lessThanOrEqualTo($lastClosing->created_at);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('transaction_date', now()->toDateString());
    }

    public function scopeUnlocked($query)
    {
        $lastClosing = DailyClosing::query()->latest('id')->first();

        if (! $lastClosing) {
            return $query;
        }

        return $query->where('transaction_date', '>', $lastClosing->created_at);
    }

    public static function currentOperatingPeriodStart(): Carbon
    {
        $lastClosing = DailyClosing::query()->latest('id')->first();

        if (! $lastClosing) {
            return now()->startOfDay();
        }

        return ($lastClosing->new_day_started_at ?? $lastClosing->created_at)->copy();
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
            ->where('transaction_date', '>=', self::currentOperatingPeriodStart());

        return [
            'total_revenue' => (float) (clone $summaryQuery)->sum('total_price'),
            'total_transactions' => (clone $summaryQuery)->count(),
            'total_items' => (int) (clone $summaryQuery)->sum('quantity'),
        ];
    }

    public function isLocked(): bool
    {
        $lastClosing = DailyClosing::query()->latest('id')->first();

        if (! $lastClosing) {
            return false;
        }

        return $this->transaction_date->lessThanOrEqualTo($lastClosing->created_at);
    }
}

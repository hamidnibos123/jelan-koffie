<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyClosing extends Model
{
    use HasFactory;

    protected $fillable = [
        'closing_date',
        'operating_day',
        'is_manually_started',
        'total_revenue',
        'cash_revenue',
        'total_purchases',
        'cash_purchases',
        'net_cash_flow',
        'total_transactions',
        'total_items',
        'total_purchase_records',
        'closed_by',
        'notes',
        'new_day_started_at',
    ];

    protected function casts(): array
    {
        return [
            'closing_date' => 'date',
            'is_manually_started' => 'boolean',
            'new_day_started_at' => 'datetime',

            'total_revenue' => 'decimal:2',
            'cash_revenue' => 'decimal:2',
            'total_purchases' => 'decimal:2',
            'cash_purchases' => 'decimal:2',
            'net_cash_flow' => 'decimal:2',

            'total_transactions' => 'integer',
            'total_items' => 'integer',
            'total_purchase_records' => 'integer',
        ];
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'closed_by'
        );
    }

    public static function isDateClosed($date): bool
    {
        return self::query()
            ->whereDate('closing_date', $date)
            ->exists();
    }

    public static function getClosing($date): ?self
    {
        return self::query()
            ->whereDate('closing_date', $date)
            ->first();
    }

    public static function isCurrentlyClosed(): bool
    {
        $lastClosing = self::query()
            ->latest('id')
            ->first();

        return $lastClosing !== null
            && $lastClosing->new_day_started_at === null;
    }

    public static function getCurrentOperatingDay(): int
    {
        $latest = self::query()
            ->latest('id')
            ->first();

        return $latest
            ? ((int) $latest->operating_day + 1)
            : 1;
    }

    public static function canStartNewDay(): bool
    {
        return self::isCurrentlyClosed();
    }

    public static function periodStartFor(
        self $closing
    ): Carbon {
        $previousClosing = self::query()
            ->where('id', '<', $closing->id)
            ->latest('id')
            ->first();

        if ($previousClosing?->new_day_started_at) {
            return $previousClosing
                ->new_day_started_at
                ->copy();
        }

        return Carbon::parse(
            $closing->closing_date
        )->startOfDay();
    }

    public function getRevenuePurchaseDifferenceAttribute(): float
    {
        return (float) $this->total_revenue
            - (float) $this->total_purchases;
    }
}
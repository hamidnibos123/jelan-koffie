<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_date',
        'supplier_name',
        'item_name',
        'quantity',
        'unit',
        'unit_price',
        'total_price',
        'payment_method',
        'payment_status',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'datetime',
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Purchase $purchase): void {
            $purchase->created_by ??= auth()->id();

            $purchase->calculateTotal();
        });

        static::updating(function (Purchase $purchase): void {
            $purchase->calculateTotal();
        });
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where(
            'payment_status',
            'paid'
        );
    }

    public function scopeUnlocked(Builder $query): Builder
    {
        $lastClosing = DailyClosing::query()
            ->latest('id')
            ->first();

        if (! $lastClosing) {
            return $query;
        }

        return $query->where(
            'purchase_date',
            '>',
            $lastClosing->created_at
        );
    }

    public static function isPurchaseDateLocked(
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

    public function isLocked(): bool
    {
        if (! $this->purchase_date) {
            return false;
        }

        return self::isPurchaseDateLocked(
            $this->purchase_date
        );
    }

    private function calculateTotal(): void
    {
        $quantity = max(
            0,
            (float) $this->quantity
        );

        $unitPrice = max(
            0,
            (float) $this->unit_price
        );

        $this->total_price = round(
            $quantity * $unitPrice,
            2
        );
    }
}
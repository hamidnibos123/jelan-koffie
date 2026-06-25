<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'transaction_date',
        'payment_status',
        'payment_method',
        'total_amount',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
            'total_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(
            function (
                Transaction $transaction
            ): void {
                if (
                    ! $transaction
                        ->invoice_number
                ) {
                    $transaction
                        ->invoice_number =
                        self::generateInvoiceNumber();
                }

                if (
                    ! $transaction
                        ->transaction_date
                ) {
                    $transaction
                        ->transaction_date =
                        now('Asia/Makassar');
                }

                if (
                    ! $transaction->created_by
                    && auth()->check()
                ) {
                    $transaction->created_by =
                        auth()->id();
                }
            }
        );

        static::saved(
            function (
                Transaction $transaction
            ): void {
                $transaction->items()
                    ->update([
                        'transaction_date' =>
                            $transaction
                                ->transaction_date,

                        'payment_status' =>
                            $transaction
                                ->payment_status,

                        'payment_method' =>
                            $transaction
                                ->payment_method,
                    ]);
            }
        );

        static::deleting(
            function (
                Transaction $transaction
            ): void {
                /*
                 * Hapus seluruh detail menu sebelum
                 * kepala nota dihapus.
                 */
                $transaction->items()
                    ->delete();
            }
        );
    }

    public function items(): HasMany
    {
        return $this->hasMany(
            Sale::class,
            'transaction_id'
        );
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function recalculateTotal(): void
    {
        $total = (float) $this->items()
            ->sum('total_price');

        $this->forceFill([
            'total_amount' => $total,
        ])->saveQuietly();
    }

    public function isLocked(): bool
    {
        if (! $this->transaction_date) {
            return false;
        }

        return Sale::isTransactionDateLocked(
            $this->transaction_date
        );
    }

    public static function generateInvoiceNumber(): string
    {
        do {
            $invoiceNumber = 'TRX-'
                . now(
                    'Asia/Makassar'
                )->format('Ymd')
                . '-'
                . Str::upper(
                    Str::random(6)
                );
        } while (
            self::query()
                ->where(
                    'invoice_number',
                    $invoiceNumber
                )
                ->exists()
        );

        return $invoiceNumber;
    }

    public function scopePaid($query)
    {
        return $query->where(
            'payment_status',
            'paid'
        );
    }

    public function scopeDateRange(
        $query,
        Carbon|string $startDate,
        Carbon|string $endDate
    ) {
        return $query->whereBetween(
            'transaction_date',
            [
                $startDate,
                $endDate,
            ]
        );
    }
}
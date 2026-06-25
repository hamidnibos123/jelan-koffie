<?php

namespace App\Models;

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
        'total_transactions',
        'total_items',
        'closed_by',
        'notes',
        'new_day_started_at',
    ];

    protected function casts(): array
    {
        return [
            'closing_date' => 'date',
            'total_revenue' => 'decimal:2',
            'is_manually_started' => 'boolean',
            'new_day_started_at' => 'datetime',
        ];
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public static function isDateClosed($date): bool
    {
        return self::query()->whereDate('closing_date', $date)->exists();
    }

    public static function getClosing($date): ?self
    {
        return self::query()->whereDate('closing_date', $date)->first();
    }

    public static function isCurrentlyClosed(): bool
    {
        $lastClosing = self::query()->latest('id')->first();

        return $lastClosing !== null && $lastClosing->new_day_started_at === null;
    }

    public static function getCurrentOperatingDay(): int
    {
        $latest = self::query()->latest('id')->first();

        return $latest ? ((int) $latest->operating_day + 1) : 1;
    }

    public static function canStartNewDay(): bool
    {
        return self::isCurrentlyClosed();
    }
}

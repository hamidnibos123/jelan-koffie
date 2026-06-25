<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'color',
        'description',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Menu $menu): void {
            if ($menu->sales()->exists()) {
                throw ValidationException::withMessages([
                    'menu' => 'Menu yang sudah memiliki riwayat transaksi tidak boleh dihapus. Edit nama atau harganya saja.',
                ]);
            }
        });
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}

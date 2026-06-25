<?php

namespace App\Support;

final class MenuCategories
{
    public const OPTIONS = [
        'Snack' => 'Snack',
        'Makanan' => 'Makanan',
        'Rice Bowl' => 'Rice Bowl',
        'Coffee' => 'Coffee',
        'Non Coffee' => 'Non Coffee',
        'Fresh' => 'Fresh',
        'Manual Brew' => 'Manual Brew',
        'Dessert' => 'Dessert',
        'Tea' => 'Tea',
    ];

    public static function color(?string $category): string
    {
        return match ($category) {
            'Snack', 'Tea' => 'warning',
            'Makanan', 'Dessert' => 'info',
            'Rice Bowl' => 'danger',
            'Coffee' => 'success',
            'Non Coffee' => 'gray',
            'Fresh' => 'primary',
            'Manual Brew' => 'warning',
            default => 'gray',
        };
    }
}

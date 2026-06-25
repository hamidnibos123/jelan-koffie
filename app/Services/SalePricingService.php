<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Validation\ValidationException;

final class SalePricingService
{
    /**
     * Calculate authoritative transaction amounts from the selected menu.
     * Values sent by the browser are deliberately overwritten.
     *
     * @throws ValidationException
     */
    public function calculate(array $data): array
    {
        $menu = Menu::query()->find($data['menu_id'] ?? null);

        if (! $menu) {
            throw ValidationException::withMessages([
                'data.menu_id' => 'Menu yang dipilih tidak ditemukan.',
            ]);
        }

        $quantity = (int) ($data['quantity'] ?? 0);

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'data.quantity' => 'Jumlah transaksi minimal 1 item.',
            ]);
        }

        $unitPrice = (float) $menu->price;

        $data['quantity'] = $quantity;
        $data['unit_price'] = $unitPrice;
        $data['total_price'] = round($unitPrice * $quantity, 2);

        return $data;
    }
}

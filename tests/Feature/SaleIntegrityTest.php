<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Sale;
use App\Services\SalePricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SaleIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_price_is_recalculated_from_the_menu_price(): void
    {
        $menu = Menu::query()->create([
            'name' => 'Kopi Susu',
            'price' => 25_000,
            'category' => 'Coffee',
        ]);

        $result = app(SalePricingService::class)->calculate([
            'menu_id' => $menu->id,
            'quantity' => 2,
            'unit_price' => 1,
            'total_price' => 2,
        ]);

        $this->assertSame(2, $result['quantity']);
        $this->assertSame(25_000.0, $result['unit_price']);
        $this->assertSame(50_000.0, $result['total_price']);
    }

    public function test_menu_with_sales_history_cannot_be_deleted(): void
    {
        $menu = Menu::query()->create([
            'name' => 'Americano',
            'price' => 20_000,
            'category' => 'Coffee',
        ]);

        Sale::query()->create([
            'menu_id' => $menu->id,
            'transaction_date' => now(),
            'quantity' => 1,
            'unit_price' => 20_000,
            'total_price' => 20_000,
            'payment_status' => 'paid',
            'payment_method' => 'cash',
        ]);

        $this->expectException(ValidationException::class);

        $menu->delete();
    }
}

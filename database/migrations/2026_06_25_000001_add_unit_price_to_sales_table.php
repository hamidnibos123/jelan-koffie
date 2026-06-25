<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    if (! Schema::hasColumn('sales', 'unit_price')) {
        Schema::table('sales', function (Blueprint $table): void {
            $table->decimal('unit_price', 10, 2)
                ->nullable()
                ->after('quantity');
        });
    }

    DB::table('sales')
        ->whereNull('unit_price')
        ->select(['id', 'quantity', 'total_price'])
        ->orderBy('id')
        ->chunkById(200, function ($sales): void {
            foreach ($sales as $sale) {
                $quantity = max(1, (int) $sale->quantity);

                DB::table('sales')
                    ->where('id', $sale->id)
                    ->update([
                        'unit_price' => round(
                            (float) $sale->total_price / $quantity,
                            2
                        ),
                    ]);
            }
        });
}

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table): void {
            $table->dropColumn('unit_price');
        });
    }
};

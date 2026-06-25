<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('purchases')) {
            return;
        }

        Schema::create('purchases', function (Blueprint $table): void {
            $table->id();

            $table->dateTime('purchase_date')->index();

            $table->string('supplier_name')->index();

            $table->string('item_name')->index();

            $table->decimal('quantity', 12, 2);

            $table->string('unit', 30);

            $table->decimal('unit_price', 15, 2);

            $table->decimal('total_price', 15, 2);

            $table->string('payment_method', 30)
                ->default('cash');

            $table->string('payment_status', 30)
                ->default('paid')
                ->index();

            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
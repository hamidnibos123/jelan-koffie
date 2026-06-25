<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transactions')) {
            return;
        }

        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();

            $table->string('invoice_number')
                ->unique();

            $table->dateTime('transaction_date')
                ->index();

            $table->enum('payment_status', [
                'paid',
                'pending',
                'cancelled',
            ])->default('paid');

            $table->string('payment_method', 30)
                ->default('cash');

            $table->decimal('total_amount', 15, 2)
                ->default(0);

            $table->text('notes')
                ->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
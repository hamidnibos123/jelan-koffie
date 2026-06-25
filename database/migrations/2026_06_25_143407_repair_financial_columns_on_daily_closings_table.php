<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('daily_closings', 'operating_day')) {
            Schema::table('daily_closings', function (Blueprint $table): void {
                $table->unsignedInteger('operating_day')
                    ->default(1)
                    ->after('closing_date');
            });
        }

        if (! Schema::hasColumn('daily_closings', 'is_manually_started')) {
            Schema::table('daily_closings', function (Blueprint $table): void {
                $table->boolean('is_manually_started')
                    ->default(false)
                    ->after('operating_day');
            });
        }

        if (! Schema::hasColumn('daily_closings', 'cash_revenue')) {
            Schema::table('daily_closings', function (Blueprint $table): void {
                $table->decimal('cash_revenue', 15, 2)
                    ->default(0)
                    ->after('total_revenue');
            });
        }

        if (! Schema::hasColumn('daily_closings', 'total_purchases')) {
            Schema::table('daily_closings', function (Blueprint $table): void {
                $table->decimal('total_purchases', 15, 2)
                    ->default(0)
                    ->after('cash_revenue');
            });
        }

        if (! Schema::hasColumn('daily_closings', 'cash_purchases')) {
            Schema::table('daily_closings', function (Blueprint $table): void {
                $table->decimal('cash_purchases', 15, 2)
                    ->default(0)
                    ->after('total_purchases');
            });
        }

        if (! Schema::hasColumn('daily_closings', 'net_cash_flow')) {
            Schema::table('daily_closings', function (Blueprint $table): void {
                $table->decimal('net_cash_flow', 15, 2)
                    ->default(0)
                    ->after('cash_purchases');
            });
        }

        if (! Schema::hasColumn(
            'daily_closings',
            'total_purchase_records'
        )) {
            Schema::table('daily_closings', function (Blueprint $table): void {
                $table->unsignedInteger('total_purchase_records')
                    ->default(0)
                    ->after('total_items');
            });
        }

        if (! Schema::hasColumn(
            'daily_closings',
            'new_day_started_at'
        )) {
            Schema::table('daily_closings', function (Blueprint $table): void {
                $table->dateTime('new_day_started_at')
                    ->nullable()
                    ->after('notes');
            });
        }
    }

    public function down(): void
    {
        // Sengaja tidak menghapus kolom agar data closing lama tetap aman.
    }
};
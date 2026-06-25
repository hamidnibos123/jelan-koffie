<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table): void {
            $table->dropForeign(['menu_id']);
            $table->foreign('menu_id')
                ->references('id')
                ->on('menus')
                ->restrictOnDelete();
        });

        DB::table('daily_closings')
            ->orderBy('id')
            ->get(['id'])
            ->each(function ($closing, int $index): void {
                DB::table('daily_closings')
                    ->where('id', $closing->id)
                    ->update(['operating_day' => $index + 1]);
            });

        Schema::table('daily_closings', function (Blueprint $table): void {
            $table->unique('operating_day', 'daily_closings_operating_day_unique');
        });
    }

    public function down(): void
    {
        Schema::table('daily_closings', function (Blueprint $table): void {
            $table->dropUnique('daily_closings_operating_day_unique');
        });

        Schema::table('sales', function (Blueprint $table): void {
            $table->dropForeign(['menu_id']);
            $table->foreign('menu_id')
                ->references('id')
                ->on('menus')
                ->cascadeOnDelete();
        });
    }
};

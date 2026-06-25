<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daily_closings', function (Blueprint $table): void {
            $table->dropForeign(['closed_by']);
            $table->foreign('closed_by')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('daily_closings', function (Blueprint $table): void {
            $table->dropForeign(['closed_by']);
            $table->foreign('closed_by')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }
};

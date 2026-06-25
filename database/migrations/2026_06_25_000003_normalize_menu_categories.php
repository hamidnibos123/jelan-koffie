<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('menus')
            ->where('category', 'Non-Coffee')
            ->update(['category' => 'Non Coffee']);

        DB::table('menus')
            ->where('category', 'Food')
            ->update(['category' => 'Makanan']);
    }

    public function down(): void
    {
        DB::table('menus')
            ->where('category', 'Non Coffee')
            ->update(['category' => 'Non-Coffee']);

        DB::table('menus')
            ->where('category', 'Makanan')
            ->update(['category' => 'Food']);
    }
};

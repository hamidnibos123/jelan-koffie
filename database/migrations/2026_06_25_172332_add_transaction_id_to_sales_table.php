<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('sales', 'transaction_id')) {
            Schema::table('sales', function (Blueprint $table): void {
                $table->foreignId('transaction_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('transactions')
                    ->nullOnDelete();
            });
        }

        /*
         * Migrasi data penjualan lama.
         *
         * Setiap data sales lama sementara dibuat menjadi
         * satu transaksi tersendiri agar tidak ada data hilang.
         */
        DB::table('sales')
            ->whereNull('transaction_id')
            ->orderBy('id')
            ->chunkById(100, function ($sales): void {
                foreach ($sales as $sale) {
                    $invoiceNumber = 'LEGACY-'
                        . str_pad(
                            (string) $sale->id,
                            8,
                            '0',
                            STR_PAD_LEFT
                        );

                    $transactionId = DB::table('transactions')
                        ->insertGetId([
                            'invoice_number' => $invoiceNumber,

                            'transaction_date' =>
                                $sale->transaction_date,

                            'payment_status' =>
                                $sale->payment_status ?? 'paid',

                            'payment_method' =>
                                $sale->payment_method ?? 'cash',

                            'total_amount' =>
                                $sale->total_price ?? 0,

                            'notes' =>
                                'Transaksi hasil migrasi data penjualan lama.',

                            'created_by' => null,

                            'created_at' =>
                                $sale->created_at ?? now(),

                            'updated_at' =>
                                $sale->updated_at ?? now(),
                        ]);

                    DB::table('sales')
                        ->where('id', $sale->id)
                        ->update([
                            'transaction_id' =>
                                $transactionId,
                        ]);
                }
            });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('sales', 'transaction_id')) {
            return;
        }

        Schema::table('sales', function (Blueprint $table): void {
            $table->dropConstrainedForeignId(
                'transaction_id'
            );
        });
    }
};
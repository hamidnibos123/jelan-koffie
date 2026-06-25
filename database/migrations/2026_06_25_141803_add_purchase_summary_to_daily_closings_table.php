<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasCashRevenue = Schema::hasColumn(
            'daily_closings',
            'cash_revenue'
        );

        $hasTotalPurchases = Schema::hasColumn(
            'daily_closings',
            'total_purchases'
        );

        $hasCashPurchases = Schema::hasColumn(
            'daily_closings',
            'cash_purchases'
        );

        $hasNetCashFlow = Schema::hasColumn(
            'daily_closings',
            'net_cash_flow'
        );

        $hasPurchaseRecords = Schema::hasColumn(
            'daily_closings',
            'total_purchase_records'
        );

        Schema::table('daily_closings', function (Blueprint $table) use (
            $hasCashRevenue,
            $hasTotalPurchases,
            $hasCashPurchases,
            $hasNetCashFlow,
            $hasPurchaseRecords
        ): void {
            if (! $hasCashRevenue) {
                $table->decimal('cash_revenue', 15, 2)
                    ->default(0)
                    ->after('total_revenue');
            }

            if (! $hasTotalPurchases) {
                $table->decimal('total_purchases', 15, 2)
                    ->default(0)
                    ->after('cash_revenue');
            }

            if (! $hasCashPurchases) {
                $table->decimal('cash_purchases', 15, 2)
                    ->default(0)
                    ->after('total_purchases');
            }

            if (! $hasNetCashFlow) {
                $table->decimal('net_cash_flow', 15, 2)
                    ->default(0)
                    ->after('cash_purchases');
            }

            if (! $hasPurchaseRecords) {
                $table->unsignedInteger('total_purchase_records')
                    ->default(0)
                    ->after('total_items');
            }
        });

        $this->backfillExistingClosings();
    }

    public function down(): void
    {
        $columns = collect([
            'cash_revenue',
            'total_purchases',
            'cash_purchases',
            'net_cash_flow',
            'total_purchase_records',
        ])->filter(
            fn (string $column): bool =>
                Schema::hasColumn('daily_closings', $column)
        )->all();

        if ($columns === []) {
            return;
        }

        Schema::table(
            'daily_closings',
            function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns);
            }
        );
    }

    private function backfillExistingClosings(): void
    {
        if (
            ! Schema::hasTable('sales')
            || ! Schema::hasTable('purchases')
        ) {
            return;
        }

        $closings = DB::table('daily_closings')
            ->orderBy('id')
            ->get();

        $previousClosing = null;

        foreach ($closings as $closing) {
            $periodStart = $previousClosing?->new_day_started_at
                ? Carbon::parse($previousClosing->new_day_started_at)
                : Carbon::parse($closing->closing_date)->startOfDay();

            $periodEnd = Carbon::parse($closing->created_at);

            $salesQuery = DB::table('sales')
                ->where('payment_status', 'paid')
                ->whereBetween(
                    'transaction_date',
                    [$periodStart, $periodEnd]
                );

            $purchaseQuery = DB::table('purchases')
                ->where('payment_status', 'paid')
                ->whereBetween(
                    'purchase_date',
                    [$periodStart, $periodEnd]
                );

            $cashRevenue = (float) (clone $salesQuery)
                ->where('payment_method', 'cash')
                ->sum('total_price');

            $totalPurchases = (float) (clone $purchaseQuery)
                ->sum('total_price');

            $cashPurchases = (float) (clone $purchaseQuery)
                ->where('payment_method', 'cash')
                ->sum('total_price');

            $purchaseRecords = (clone $purchaseQuery)->count();

            DB::table('daily_closings')
                ->where('id', $closing->id)
                ->update([
                    'cash_revenue' => $cashRevenue,
                    'total_purchases' => $totalPurchases,
                    'cash_purchases' => $cashPurchases,
                    'net_cash_flow' =>
                        $cashRevenue - $cashPurchases,
                    'total_purchase_records' =>
                        $purchaseRecords,
                ]);

            $previousClosing = $closing;
        }
    }
};  
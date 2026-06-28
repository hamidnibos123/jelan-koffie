<?php

namespace App\Exports;

use App\Exports\Sheets\FinancialPurchasesSheet;
use App\Exports\Sheets\FinancialSalesSheet;
use App\Exports\Sheets\FinancialSummarySheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FinancialReportExport implements WithMultipleSheets
{
    public function __construct(
        private readonly string $startDate,
        private readonly string $endDate,
        private readonly string $paymentMethod =
            'all'
    ) {
    }

    public function sheets(): array
    {
        return [
            new FinancialSummarySheet(
                $this->startDate,
                $this->endDate,
                $this->paymentMethod
            ),

            new FinancialSalesSheet(
                $this->startDate,
                $this->endDate,
                $this->paymentMethod
            ),

            new FinancialPurchasesSheet(
                $this->startDate,
                $this->endDate,
                $this->paymentMethod
            ),
        ];
    }
}
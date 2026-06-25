<?php

namespace App\Exports;

use App\Exports\Sheets\DailyClosingPurchasesSheet;
use App\Exports\Sheets\DailyClosingSalesSheet;
use App\Exports\Sheets\DailyClosingSummarySheet;
use App\Models\DailyClosing;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DailyClosingExport implements WithMultipleSheets
{
    public function __construct(
        private readonly DailyClosing $closing
    ) {
    }

    public function sheets(): array
    {
        return [
            new DailyClosingSummarySheet(
                $this->closing
            ),

            new DailyClosingSalesSheet(
                $this->closing
            ),

            new DailyClosingPurchasesSheet(
                $this->closing
            ),
        ];
    }
}
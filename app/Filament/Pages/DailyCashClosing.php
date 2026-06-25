<?php

namespace App\Filament\Pages;

use App\Exports\DailyClosingExport;
use App\Models\DailyClosing;
use App\Models\Purchase;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use LogicException;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class DailyCashClosing extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $title = 'Closing Kas';

    protected static ?string $navigationIcon =
        'heroicon-o-lock-closed';

    protected static string $view =
        'filament.pages.daily-cash-closing';

    protected static ?string $navigationGroup =
        'Operasional';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel =
        'Closing Kas';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->check()
            && auth()->user()->isAdmin();
    }

    public function mount(): void
    {
        $this->form->fill([
            'notes' => null,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Catatan Penutupan')
                    ->description(
                        'Tambahkan informasi penting untuk owner sebelum periode dikunci.'
                    )
                    ->icon('heroicon-o-pencil-square')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->placeholder(
                                'Contoh: terdapat pembelian stok susu dan penjualan meningkat karena promo.'
                            )
                            ->rows(3)
                            ->maxLength(1000),
                    ]),
            ])
            ->statePath('data');
    }

    public function closeDay(): void
    {
        $formData = $this->form->getState();

        try {
            $closing = DB::transaction(
                function () use ($formData): DailyClosing {
                    $lastClosing = DailyClosing::query()
                        ->lockForUpdate()
                        ->latest('id')
                        ->first();

                    /*
                     * Ketika new_day_started_at masih null,
                     * berarti closing terakhir belum dibuka kembali.
                     */
                    if (
                        $lastClosing
                        && $lastClosing->new_day_started_at === null
                    ) {
                        throw new LogicException(
                            'already_closed'
                        );
                    }

                    $periodStart =
                        $lastClosing?->new_day_started_at
                        ?? now('Asia/Makassar')->startOfDay();

                    $periodEnd =
                        now('Asia/Makassar');

                    $summary = $this->buildSummary(
                        $periodStart,
                        $periodEnd
                    );

                    /*
                     * Closing diperbolehkan selama terdapat
                     * transaksi penjualan atau pembelian.
                     */
                    if (
                        $summary['total_transactions'] <= 0
                        && $summary['total_purchase_records'] <= 0
                    ) {
                        throw new LogicException(
                            'no_activity'
                        );
                    }

                    $operatingDay = $lastClosing
                        ? (int) $lastClosing->operating_day + 1
                        : 1;

                    return DailyClosing::query()->create([
                        'closing_date' =>
                            $periodEnd->toDateString(),

                        'operating_day' =>
                            $operatingDay,

                        'is_manually_started' =>
                            false,

                        'total_revenue' =>
                            $summary['total_revenue'],

                        'cash_revenue' =>
                            $summary['cash_revenue'],

                        'total_purchases' =>
                            $summary['total_purchases'],

                        'cash_purchases' =>
                            $summary['cash_purchases'],

                        'net_cash_flow' =>
                            $summary['net_cash_flow'],

                        'total_transactions' =>
                            $summary['total_transactions'],

                        'total_items' =>
                            $summary['total_items'],

                        'total_purchase_records' =>
                            $summary['total_purchase_records'],

                        'closed_by' =>
                            auth()->id(),

                        'notes' =>
                            $formData['notes'] ?? null,
                    ]);
                },
                attempts: 3
            );

            $this->clearClosingCache();

            Notification::make()
                ->success()
                ->title('Kas berhasil ditutup')
                ->body(
                    "Hari operasional #{$closing->operating_day} telah dikunci. Penjualan dan pembelian periode ini tidak dapat diubah."
                )
                ->send();

            $this->form->fill([
                'notes' => null,
            ]);

            $this->redirect(static::getUrl());
        } catch (LogicException $exception) {
            $this->sendClosingLogicNotification(
                $exception->getMessage()
            );
        } catch (Throwable $exception) {
            report($exception);

            Notification::make()
                ->danger()
                ->title('Penutupan kas gagal')
                ->body(
                    app()->isLocal()
                        ? $exception->getMessage()
                        : 'Terjadi kesalahan saat menutup kas. Silakan coba kembali.'
                )
                ->persistent()
                ->send();
        }
    }

    public function startNewDay(): void
    {
        try {
            $operatingDay = DB::transaction(
                function (): int {
                    $lastClosing = DailyClosing::query()
                        ->lockForUpdate()
                        ->latest('id')
                        ->first();

                    if (
                        ! $lastClosing
                        || $lastClosing->new_day_started_at !== null
                    ) {
                        throw new LogicException(
                            'cannot_start'
                        );
                    }

                    $lastClosing->update([
                        'new_day_started_at' =>
                            now('Asia/Makassar'),

                        'is_manually_started' =>
                            true,
                    ]);

                    return (int) $lastClosing->operating_day
                        + 1;
                },
                attempts: 3
            );

            $this->clearClosingCache();

            Notification::make()
                ->success()
                ->title('Hari baru dimulai')
                ->body(
                    "Hari operasional #{$operatingDay} aktif. Penjualan dan pembelian baru sudah dapat ditambahkan."
                )
                ->send();

            $this->redirect('/admin');
        } catch (LogicException) {
            Notification::make()
                ->warning()
                ->title(
                    'Hari baru tidak dapat dimulai'
                )
                ->body(
                    'Kas harus berada dalam kondisi tertutup terlebih dahulu.'
                )
                ->send();
        } catch (Throwable $exception) {
            report($exception);

            Notification::make()
                ->danger()
                ->title('Gagal memulai hari baru')
                ->body(
                    app()->isLocal()
                        ? $exception->getMessage()
                        : 'Terjadi kesalahan saat membuka periode operasional baru.'
                )
                ->persistent()
                ->send();
        }
    }

    public function canStartNewDay(): bool
    {
        return DailyClosing::canStartNewDay();
    }

    public function getTodaySummary(): array
    {
        if (DailyClosing::isCurrentlyClosed()) {
            return $this->emptySummary();
        }

        return $this->buildSummary(
            Sale::currentOperatingPeriodStart(),
            now('Asia/Makassar')
        );
    }

    public function getLastClosing(): ?DailyClosing
    {
        return DailyClosing::query()
            ->with('closedBy')
            ->latest('id')
            ->first();
    }

    public function getCurrentOperatingDay(): int
    {
        return DailyClosing::getCurrentOperatingDay();
    }

    public function downloadPdf()
    {
        $lastClosing = $this->getLastClosing();

        if (! $lastClosing) {
            $this->sendNoClosingNotification();

            return null;
        }

        $pdf = Pdf::loadView(
            'reports.daily-closing-pdf',
            [
                'closing' => $lastClosing,

                'sales' =>
                    $this->getSalesForClosing(
                        $lastClosing
                    ),

                'purchases' =>
                    $this->getPurchasesForClosing(
                        $lastClosing
                    ),
            ]
        )->setPaper('a4', 'landscape');

        $filename = sprintf(
            'laporan-harian-%s-op%s.pdf',
            $lastClosing->closing_date->format(
                'Y-m-d'
            ),
            $lastClosing->operating_day
        );

        return response()->streamDownload(
            fn () => print $pdf->output(),
            $filename
        );
    }

    public function downloadExcel()
    {
        $lastClosing = $this->getLastClosing();

        if (! $lastClosing) {
            $this->sendNoClosingNotification();

            return null;
        }

        $filename = sprintf(
            'laporan-harian-%s-op%s.xlsx',
            $lastClosing->closing_date->format(
                'Y-m-d'
            ),
            $lastClosing->operating_day
        );

        return Excel::download(
            new DailyClosingExport(
                $lastClosing
            ),
            $filename
        );
    }

    /**
     * Menghitung ringkasan periode operasional.
     *
     * Tabel sales sekarang berisi detail item nota.
     * Karena itu total transaksi harus dihitung berdasarkan
     * transaction_id yang unik, bukan berdasarkan jumlah baris sales.
     */
    private function buildSummary(
        $periodStart,
        $periodEnd
    ): array {
        $salesQuery = Sale::query()
            ->paid()
            ->whereBetween(
                'transaction_date',
                [
                    $periodStart,
                    $periodEnd,
                ]
            );

        $purchaseQuery = Purchase::query()
            ->paid()
            ->whereBetween(
                'purchase_date',
                [
                    $periodStart,
                    $periodEnd,
                ]
            );

        $totalRevenue = (float) (
            clone $salesQuery
        )->sum('total_price');

        $cashRevenue = (float) (
            clone $salesQuery
        )
            ->where(
                'payment_method',
                'cash'
            )
            ->sum('total_price');

        $totalPurchases = (float) (
            clone $purchaseQuery
        )->sum('total_price');

        $cashPurchases = (float) (
            clone $purchaseQuery
        )
            ->where(
                'payment_method',
                'cash'
            )
            ->sum('total_price');

        $totalTransactions =
            $this->countTransactions(
                $salesQuery
            );

        return [
            'total_revenue' =>
                $totalRevenue,

            'cash_revenue' =>
                $cashRevenue,

            'total_purchases' =>
                $totalPurchases,

            'cash_purchases' =>
                $cashPurchases,

            'revenue_purchase_difference' =>
                $totalRevenue
                - $totalPurchases,

            'net_cash_flow' =>
                $cashRevenue
                - $cashPurchases,

            /*
             * Satu transaction_id = satu nota.
             * Data lama tanpa transaction_id dihitung per baris.
             */
            'total_transactions' =>
                $totalTransactions,

            /*
             * Total item tetap dijumlahkan dari quantity
             * seluruh detail menu.
             */
            'total_items' =>
                (int) (
                    clone $salesQuery
                )->sum('quantity'),

            'total_purchase_records' =>
                (clone $purchaseQuery)
                    ->count(),
        ];
    }

    /**
     * Menghitung jumlah nota transaksi.
     */
    private function countTransactions(
        Builder $salesQuery
    ): int {
        $transactionCount = (clone $salesQuery)
            ->whereNotNull('transaction_id')
            ->distinct()
            ->count('transaction_id');

        /*
         * Data lama yang belum memiliki transaction_id
         * tetap dihitung sebagai satu transaksi per baris.
         */
        $legacyTransactionCount = (clone $salesQuery)
            ->whereNull('transaction_id')
            ->count();

        return (int) $transactionCount
            + (int) $legacyTransactionCount;
    }

    private function emptySummary(): array
    {
        return [
            'total_revenue' => 0,
            'cash_revenue' => 0,
            'total_purchases' => 0,
            'cash_purchases' => 0,
            'revenue_purchase_difference' => 0,
            'net_cash_flow' => 0,
            'total_transactions' => 0,
            'total_items' => 0,
            'total_purchase_records' => 0,
        ];
    }

    /**
     * Data penjualan untuk PDF dan laporan closing.
     */
    public function getSalesForClosing(
        DailyClosing $closing
    ) {
        return Sale::query()
            ->with([
                'menu',
                'transaction',
            ])
            ->paid()
            ->whereBetween(
                'transaction_date',
                [
                    DailyClosing::periodStartFor(
                        $closing
                    ),

                    $closing->created_at,
                ]
            )
            ->orderBy('transaction_date')
            ->orderBy('transaction_id')
            ->orderBy('id')
            ->get();
    }

    /**
     * Data pembelian untuk PDF dan tampilan closing.
     */
    public function getPurchasesForClosing(
        DailyClosing $closing
    ) {
        return Purchase::query()
            ->with('createdBy')
            ->paid()
            ->whereBetween(
                'purchase_date',
                [
                    DailyClosing::periodStartFor(
                        $closing
                    ),

                    $closing->created_at,
                ]
            )
            ->oldest('purchase_date')
            ->get();
    }

    private function sendClosingLogicNotification(
        string $reason
    ): void {
        if ($reason === 'already_closed') {
            Notification::make()
                ->warning()
                ->title('Kas sudah ditutup')
                ->body(
                    'Mulai hari operasional baru sebelum melakukan closing berikutnya.'
                )
                ->send();

            return;
        }

        if ($reason === 'no_activity') {
            Notification::make()
                ->warning()
                ->title(
                    'Belum ada aktivitas operasional'
                )
                ->body(
                    'Closing belum dapat dilakukan karena belum terdapat penjualan maupun pembelian.'
                )
                ->send();

            return;
        }

        Notification::make()
            ->warning()
            ->title(
                'Closing tidak dapat dilakukan'
            )
            ->body(
                'Kondisi closing tidak valid. Silakan periksa kembali periode operasional.'
            )
            ->send();
    }

    private function clearClosingCache(): void
    {
        Cache::forget(
            'current_operating_day'
        );

        Cache::forget(
            'is_today_closed_'
            . now('Asia/Makassar')
                ->toDateString()
        );
    }

    private function sendNoClosingNotification(): void
    {
        Notification::make()
            ->warning()
            ->title('Tidak ada data')
            ->body(
                'Belum terdapat data penutupan kas.'
            )
            ->send();
    }
}
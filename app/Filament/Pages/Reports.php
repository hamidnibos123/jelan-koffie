<?php

namespace App\Filament\Pages;

use App\Exports\SalesExport;
use App\Models\Sale;
use App\Support\MenuCategories;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;

class Reports extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon =
        'heroicon-o-document-text';

    protected static ?string $title =
        'Laporan Penjualan';

    protected static string $view =
        'filament.pages.reports';

    protected static ?string $navigationGroup =
        'Laporan';

    protected static ?string $navigationLabel =
        'Laporan Penjualan';

    protected static ?int $navigationSort = 1;

    public ?array $data = [];

    public ?array $reportData = null;

    public bool $dataLoaded = false;

    public function mount(): void
    {
        $now = now('Asia/Makassar');

        $this->form->fill([
            'start_date' =>
                $now->copy()->startOfMonth()->toDateString(),

            'end_date' =>
                $now->copy()->endOfMonth()->toDateString(),

            'category' => 'all',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Filter Laporan Penjualan')
                    ->description(
                        'Pilih periode dan kategori menu yang ingin ditampilkan.'
                    )
                    ->icon('heroicon-o-funnel')
                    ->schema([
                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        DatePicker::make('end_date')
                            ->label('Tanggal Akhir')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->afterOrEqual('start_date'),

                        Select::make('category')
                            ->label('Kategori Menu')
                            ->options([
                                'all' => 'Semua Kategori',
                            ] + MenuCategories::OPTIONS)
                            ->default('all')
                            ->required()
                            ->native(false),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 3,
                    ]),
            ])
            ->statePath('data');
    }

    public function showData(): void
    {
        $filters = $this->form->getState();

        $query = $this->buildSalesQuery(
            $filters
        );

        $totalDetailRows = (clone $query)->count();

        if ($totalDetailRows === 0) {
            Notification::make()
                ->warning()
                ->title('Tidak ada data')
                ->body(
                    'Tidak ada transaksi lunas pada periode dan kategori yang dipilih.'
                )
                ->send();

            $this->dataLoaded = false;
            $this->reportData = null;

            return;
        }

        $totalRevenue = (float) (
            clone $query
        )->sum('total_price');

        $totalTransactions =
            $this->countTransactions(
                $query
            );

        $totalItems = (int) (
            clone $query
        )->sum('quantity');

        $salesPreview = (clone $query)
            ->with([
                'menu',
                'transaction',
            ])
            ->latest('transaction_date')
            ->latest('id')
            ->limit(10)
            ->get();

        $this->reportData = [
            'sales' => $salesPreview,

            'total_revenue' =>
                $totalRevenue,

            'total_transactions' =>
                $totalTransactions,

            'total_items' =>
                $totalItems,

            'total_detail_rows' =>
                $totalDetailRows,

            'start_date' =>
                $filters['start_date'],

            'end_date' =>
                $filters['end_date'],

            'category' =>
                $filters['category'],
        ];

        $this->dataLoaded = true;

        Notification::make()
            ->success()
            ->title('Laporan berhasil dimuat')
            ->body(
                "{$totalTransactions} nota transaksi dengan {$totalItems} item ditemukan."
            )
            ->send();
    }

    public function exportPdf()
    {
        if (! $this->hasLoadedReport()) {
            return null;
        }

        $query = $this->buildSalesQuery(
            $this->reportData
        );

        $sales = $query
            ->with([
                'menu',
                'transaction',
            ])
            ->orderBy('transaction_date')
            ->orderBy('transaction_id')
            ->orderBy('id')
            ->get();

        $pdf = Pdf::loadView(
            'reports.sales-pdf',
            [
                'sales' => $sales,

                'startDate' =>
                    $this->reportData['start_date'],

                'endDate' =>
                    $this->reportData['end_date'],

                'category' =>
                    $this->reportData['category'],

                'totalRevenue' =>
                    $this->reportData['total_revenue'],

                'totalTransactions' =>
                    $this->reportData[
                        'total_transactions'
                    ],

                'totalItems' =>
                    $this->reportData['total_items'],

                'totalDetailRows' =>
                    $this->reportData[
                        'total_detail_rows'
                    ],
            ]
        )->setPaper('a4', 'landscape');

        $filename = sprintf(
            'laporan-penjualan-%s-sampai-%s.pdf',
            $this->reportData['start_date'],
            $this->reportData['end_date']
        );

        return response()->streamDownload(
            fn () => print $pdf->output(),
            $filename
        );
    }

    public function exportExcel()
    {
        if (! $this->hasLoadedReport()) {
            return null;
        }

        $filename = sprintf(
            'laporan-penjualan-%s-sampai-%s.xlsx',
            $this->reportData['start_date'],
            $this->reportData['end_date']
        );

        return Excel::download(
            new SalesExport(
                $this->reportData['start_date'],
                $this->reportData['end_date'],
                $this->reportData['category']
            ),
            $filename
        );
    }

    public static function canAccess(): bool
    {
        return auth()->check()
            && auth()->user()->isOwner();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isOwner() ?? false;
    }

    public function categoryLabel(
        ?string $category
    ): string {
        if (
            ! $category
            || $category === 'all'
        ) {
            return 'Semua Kategori';
        }

        return MenuCategories::OPTIONS[$category]
            ?? $category;
    }

    public function paymentMethodLabel(
        ?string $method
    ): string {
        return match ($method) {
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'debit' => 'Kartu Debit',
            'credit' => 'Kartu Kredit',
            'e-wallet' => 'E-Wallet',
            'transfer' => 'Transfer Bank',
            default => ucfirst(
                str_replace(
                    '-',
                    ' ',
                    $method ?? '-'
                )
            ),
        };
    }

    private function buildSalesQuery(
        array $filters
    ): Builder {
        $start = Carbon::parse(
            $filters['start_date'],
            'Asia/Makassar'
        )->startOfDay();

        $end = Carbon::parse(
            $filters['end_date'],
            'Asia/Makassar'
        )->endOfDay();

        $category =
            $filters['category']
            ?? 'all';

        return Sale::query()
            ->paid()
            ->whereBetween(
                'transaction_date',
                [
                    $start,
                    $end,
                ]
            )
            ->when(
                $category !== 'all',
                fn (Builder $query): Builder =>
                    $query->whereHas(
                        'menu',
                        fn (
                            Builder $menuQuery
                        ): Builder =>
                            $menuQuery->where(
                                'category',
                                $category
                            )
                    )
            );
    }

    /**
     * Menghitung transaksi berdasarkan nomor nota.
     *
     * Data lama tanpa transaction_id tetap dihitung
     * satu transaksi per baris.
     */
    private function countTransactions(
        Builder $query
    ): int {
        $transactionCount = (clone $query)
            ->whereNotNull('transaction_id')
            ->distinct()
            ->count('transaction_id');

        $legacyTransactionCount = (clone $query)
            ->whereNull('transaction_id')
            ->count();

        return (int) $transactionCount
            + (int) $legacyTransactionCount;
    }

    private function hasLoadedReport(): bool
    {
        if (
            $this->dataLoaded
            && $this->reportData
        ) {
            return true;
        }

        Notification::make()
            ->warning()
            ->title('Data belum dimuat')
            ->body(
                'Klik tombol Tampilkan Data terlebih dahulu.'
            )
            ->send();

        return false;
    }
}
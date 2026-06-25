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

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $title = 'Laporan Penjualan';

    protected static string $view = 'filament.pages.reports';

    protected static ?string $navigationGroup = 'Laporan';

    protected static ?string $navigationLabel = 'Laporan Penjualan';

    protected static ?int $navigationSort = 10;

    public ?array $data = [];

    public ?array $reportData = null;

    public bool $dataLoaded = false;

    public function mount(): void
    {
        $this->form->fill([
            'start_date' => now()->startOfMonth()->toDateString(),
            'end_date' => now()->endOfMonth()->toDateString(),
            'category' => 'all',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Filter Laporan Penjualan')
                    ->description('Pilih periode dan kategori yang ingin dianalisis atau diekspor.')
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
                            ->options(['all' => 'Semua Kategori'] + MenuCategories::OPTIONS)
                            ->default('all')
                            ->native(false),
                    ])
                    ->columns(3),
            ])
            ->statePath('data');
    }

    public function showData(): void
    {
        $filters = $this->form->getState();
        $query = $this->buildSalesQuery($filters);

        $totalRevenue = (float) (clone $query)->sum('total_price');
        $totalTransactions = (clone $query)->count();
        $totalItems = (int) (clone $query)->sum('quantity');

        if ($totalTransactions === 0) {
            Notification::make()
                ->warning()
                ->title('Tidak ada data')
                ->body('Tidak ada transaksi lunas untuk periode yang dipilih.')
                ->send();

            $this->dataLoaded = false;
            $this->reportData = null;

            return;
        }

        $salesPreview = (clone $query)
            ->with('menu')
            ->latest('transaction_date')
            ->limit(10)
            ->get();

        $this->reportData = [
            'sales' => $salesPreview,
            'total_revenue' => $totalRevenue,
            'total_transactions' => $totalTransactions,
            'total_items' => $totalItems,
            'start_date' => $filters['start_date'],
            'end_date' => $filters['end_date'],
            'category' => $filters['category'],
        ];
        $this->dataLoaded = true;

        Notification::make()
            ->success()
            ->title('Data berhasil dimuat')
            ->body("{$totalTransactions} transaksi ditemukan.")
            ->send();
    }

    public function exportPdf()
    {
        if (! $this->hasLoadedReport()) {
            return null;
        }

        $sales = $this->buildSalesQuery($this->reportData)
            ->with('menu')
            ->oldest('transaction_date')
            ->get();

        $pdf = Pdf::loadView('reports.sales-pdf', [
            'sales' => $sales,
            'startDate' => $this->reportData['start_date'],
            'endDate' => $this->reportData['end_date'],
            'category' => $this->reportData['category'],
            'totalRevenue' => $this->reportData['total_revenue'],
            'totalTransactions' => $this->reportData['total_transactions'],
            'totalItems' => $this->reportData['total_items'],
        ]);

        return response()->streamDownload(
            fn () => print $pdf->output(),
            'laporan-penjualan-' . now()->format('Y-m-d-His') . '.pdf'
        );
    }

    public function exportExcel()
    {
        if (! $this->hasLoadedReport()) {
            return null;
        }

        return Excel::download(
            new SalesExport(
                $this->reportData['start_date'],
                $this->reportData['end_date'],
                $this->reportData['category']
            ),
            'laporan-penjualan-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->isOwner();
    }

    private function buildSalesQuery(array $filters): Builder
    {
        $start = Carbon::parse($filters['start_date'])->startOfDay();
        $end = Carbon::parse($filters['end_date'])->endOfDay();
        $category = $filters['category'] ?? 'all';

        return Sale::query()
            ->paid()
            ->whereBetween('transaction_date', [$start, $end])
            ->when(
                $category !== 'all',
                fn (Builder $query): Builder => $query->whereHas(
                    'menu',
                    fn (Builder $menuQuery): Builder => $menuQuery->where('category', $category)
                )
            );
    }

    private function hasLoadedReport(): bool
    {
        if ($this->dataLoaded && $this->reportData) {
            return true;
        }

        Notification::make()
            ->warning()
            ->title('Data belum dimuat')
            ->body('Klik tombol Tampilkan Data terlebih dahulu.')
            ->send();

        return false;
    }
}

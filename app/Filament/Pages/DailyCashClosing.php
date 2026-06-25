<?php

namespace App\Filament\Pages;

use App\Exports\DailyClosingExport;
use App\Models\DailyClosing;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use LogicException;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class DailyCashClosing extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $title = 'Closing Kas';

    protected static ?string $navigationIcon = 'heroicon-o-lock-closed';

    protected static string $view = 'filament.pages.daily-cash-closing';

    protected static ?string $navigationGroup = 'Operasional Harian';

    protected static ?string $navigationLabel = 'Closing Kas';

    protected static ?int $navigationSort = 1;

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function mount(): void
    {
        $this->form->fill(['notes' => null]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Catatan Penutupan')
                    ->description('Tambahkan informasi penting untuk owner sebelum periode dikunci.')
                    ->icon('heroicon-o-pencil-square')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->placeholder('Contoh: Penjualan meningkat karena promo atau terdapat kendala operasional.')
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
            $closing = DB::transaction(function () use ($formData): DailyClosing {
                $lastClosing = DailyClosing::query()
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

                if ($lastClosing && $lastClosing->new_day_started_at === null) {
                    throw new LogicException('already_closed');
                }

                $periodStart = $lastClosing?->new_day_started_at ?? now()->startOfDay();

                $salesQuery = Sale::query()
                    ->paid()
                    ->where('transaction_date', '>=', $periodStart)
                    ->where('transaction_date', '<=', now());

                $summary = [
                    'total_revenue' => (float) (clone $salesQuery)->sum('total_price'),
                    'total_transactions' => (clone $salesQuery)->count(),
                    'total_items' => (int) (clone $salesQuery)->sum('quantity'),
                ];

                if ($summary['total_transactions'] <= 0) {
                    throw new LogicException('no_transactions');
                }

                $operatingDay = $lastClosing
                    ? ((int) $lastClosing->operating_day + 1)
                    : 1;

                return DailyClosing::query()->create([
                    'closing_date' => now()->toDateString(),
                    'operating_day' => $operatingDay,
                    'is_manually_started' => false,
                    'total_revenue' => $summary['total_revenue'],
                    'total_transactions' => $summary['total_transactions'],
                    'total_items' => $summary['total_items'],
                    'closed_by' => auth()->id(),
                    'notes' => $formData['notes'] ?? null,
                ]);
            }, attempts: 3);

            $this->clearClosingCache();

            Notification::make()
                ->success()
                ->title('Kas berhasil ditutup')
                ->body("Hari operasional #{$closing->operating_day} telah dikunci.")
                ->send();

            $this->form->fill(['notes' => null]);
            $this->redirect(static::getUrl());
        } catch (LogicException $exception) {
            $this->sendClosingLogicNotification($exception->getMessage());
        } catch (Throwable $exception) {
            report($exception);

            Notification::make()
                ->danger()
                ->title('Penutupan kas gagal')
                ->body('Terjadi kesalahan saat menutup kas. Silakan coba kembali.')
                ->send();
        }
    }

    public function startNewDay(): void
    {
        try {
            $operatingDay = DB::transaction(function (): int {
                $lastClosing = DailyClosing::query()
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

                if (! $lastClosing || $lastClosing->new_day_started_at !== null) {
                    throw new LogicException('cannot_start');
                }

                $lastClosing->update([
                    'new_day_started_at' => now(),
                    'is_manually_started' => true,
                ]);

                return (int) $lastClosing->operating_day + 1;
            }, attempts: 3);

            $this->clearClosingCache();

            Notification::make()
                ->success()
                ->title('Hari baru dimulai')
                ->body("Hari operasional #{$operatingDay} aktif. Transaksi baru sudah dapat ditambahkan.")
                ->send();

            $this->redirect('/admin');
        } catch (LogicException) {
            Notification::make()
                ->warning()
                ->title('Hari baru tidak dapat dimulai')
                ->body('Kas harus berada dalam kondisi tertutup terlebih dahulu.')
                ->send();
        } catch (Throwable $exception) {
            report($exception);

            Notification::make()
                ->danger()
                ->title('Gagal memulai hari baru')
                ->body('Terjadi kesalahan saat membuka periode operasional baru.')
                ->send();
        }
    }

    public function isTodayClosed(): bool
    {
        return DailyClosing::isCurrentlyClosed();
    }

    public function canStartNewDay(): bool
    {
        return DailyClosing::canStartNewDay();
    }

    public function getTodaySummary(): array
    {
        return Sale::getTodaySummary();
    }

    public function getLastClosing(): ?DailyClosing
    {
        return DailyClosing::query()->latest('id')->first();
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

        $sales = $this->getSalesForClosing($lastClosing);

        $pdf = Pdf::loadView('reports.daily-closing-pdf', [
            'closing' => $lastClosing,
            'sales' => $sales,
        ]);

        $filename = sprintf(
            'laporan-harian-%s-op%s.pdf',
            $lastClosing->closing_date->format('Y-m-d'),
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
            $lastClosing->closing_date->format('Y-m-d'),
            $lastClosing->operating_day
        );

        return Excel::download(new DailyClosingExport($lastClosing), $filename);
    }

    private function getSalesForClosing(DailyClosing $closing)
    {
        $previousClosing = DailyClosing::query()
            ->where('id', '<', $closing->id)
            ->latest('id')
            ->first();

        $periodStart = $previousClosing?->new_day_started_at
            ?? $closing->closing_date->copy()->startOfDay();

        return Sale::query()
            ->with('menu')
            ->paid()
            ->where('transaction_date', '>=', $periodStart)
            ->where('transaction_date', '<=', $closing->created_at)
            ->orderBy('transaction_date')
            ->get();
    }

    private function sendClosingLogicNotification(string $reason): void
    {
        if ($reason === 'already_closed') {
            Notification::make()
                ->warning()
                ->title('Kas sudah ditutup')
                ->body('Mulai hari operasional baru sebelum melakukan closing berikutnya.')
                ->send();

            return;
        }

        Notification::make()
            ->warning()
            ->title('Belum ada transaksi')
            ->body('Kas tidak dapat ditutup karena periode aktif belum memiliki transaksi lunas.')
            ->send();
    }

    private function clearClosingCache(): void
    {
        Cache::forget('current_operating_day');
        Cache::forget('is_today_closed_' . now()->toDateString());
    }

    private function sendNoClosingNotification(): void
    {
        Notification::make()
            ->warning()
            ->title('Tidak ada data')
            ->body('Belum terdapat data penutupan kas.')
            ->send();
    }
}

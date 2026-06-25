<x-filament-panels::page>
    @php
        $user = auth()->user();
        $now = now()->timezone('Asia/Makassar');
        $hour = $now->hour;

        $timeGreeting = match (true) {
            $hour >= 5 && $hour < 12 => 'Selamat pagi',
            $hour >= 12 && $hour < 15 => 'Selamat siang',
            $hour >= 15 && $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        $isOwner = $user->isOwner();

        $isClosed = $user->isAdmin()
            ? \App\Models\DailyClosing::isCurrentlyClosed()
            : false;

        $description = $isOwner
            ? 'Pantau performa bisnis, tren penjualan, dan insight penting dalam satu layar.'
            : 'Kelola transaksi dan pastikan operasional kas hari ini berjalan dengan rapi.';

        if ($isOwner) {
            $overview = \App\Models\Sale::query()
                ->paid()
                ->whereBetween('transaction_date', [
                    $now->copy()->startOfDay(),
                    $now->copy()->endOfDay(),
                ])
                ->selectRaw('COALESCE(SUM(total_price), 0) AS revenue')
                ->selectRaw('COUNT(*) AS transactions')
                ->selectRaw('COALESCE(SUM(quantity), 0) AS items')
                ->first();

            $summary = [
                'total_revenue' => (float) ($overview->revenue ?? 0),
                'total_transactions' => (int) ($overview->transactions ?? 0),
                'total_items' => (int) ($overview->items ?? 0),
            ];

            $summaryLabel = 'Ringkasan hari ini';
        } else {
            $summary = \App\Models\Sale::getTodaySummary();
            $summaryLabel = 'Periode kas aktif';
        }
    @endphp

    <section class="dashboard-hero">
        <div class="dashboard-hero-layout">

            <div class="dashboard-hero-main">
                <span class="dashboard-hero-eyebrow">
                    <span
                        class="dashboard-status-dot {{ $isClosed ? 'is-closed' : '' }}"
                    ></span>

                    {{ $isOwner
                        ? 'Executive dashboard'
                        : ($isClosed ? 'Kas sedang ditutup' : 'Operasional aktif') }}
                </span>

                <h1 class="dashboard-hero-title">
                    {{ $timeGreeting }}, {{ $user->name }}.
                </h1>

                <p class="dashboard-hero-copy">
                    {{ $description }}
                </p>

                <div class="dashboard-hero-meta">
                    <span class="dashboard-hero-pill">
                        <x-heroicon-o-user-circle class="h-4 w-4" />

                        {{ $isOwner ? 'Owner' : 'Admin' }}
                    </span>

                    <span class="dashboard-hero-pill">
                        <x-heroicon-o-calendar-days class="h-4 w-4" />

                        {{ $now->locale('id')->isoFormat('dddd, D MMMM Y') }}
                    </span>

                    <span class="dashboard-hero-pill">
                        <x-heroicon-o-clock class="h-4 w-4" />

                        {{ $now->format('H:i') }} WITA
                    </span>
                </div>
            </div>

            <aside class="dashboard-summary">
                <div class="dashboard-summary-header">
                    <div>
                        <span class="dashboard-summary-label">
                            {{ $summaryLabel }}
                        </span>

                        <p class="dashboard-summary-revenue">
                            Rp {{ number_format(
                                $summary['total_revenue'],
                                0,
                                ',',
                                '.'
                            ) }}
                        </p>
                    </div>

                    <div class="dashboard-summary-icon">
                        <x-heroicon-o-banknotes class="h-5 w-5" />
                    </div>
                </div>

                <div class="dashboard-summary-grid">
                    <div>
                        <span>Transaksi</span>

                        <strong>
                            {{ number_format($summary['total_transactions']) }}
                        </strong>
                    </div>

                    <div>
                        <span>Item terjual</span>

                        <strong>
                            {{ number_format($summary['total_items']) }}
                        </strong>
                    </div>
                </div>

                <div class="dashboard-summary-actions">
                    @if (! $isOwner && ! $isClosed)
                        <x-filament::button
                            tag="a"
                            :href="\App\Filament\Resources\SaleResource::getUrl('create')"
                            color="gray"
                            icon="heroicon-o-plus"
                            size="sm"
                        >
                            Transaksi baru
                        </x-filament::button>
                    @endif

                    <x-filament::button
                        tag="a"
                        :href="$isOwner
                            ? \App\Filament\Pages\Reports::getUrl()
                            : \App\Filament\Pages\DailyCashClosing::getUrl()"
                        color="primary"
                        :icon="$isOwner
                            ? 'heroicon-o-document-chart-bar'
                            : 'heroicon-o-lock-closed'"
                        size="sm"
                    >
                        {{ $isOwner ? 'Buka laporan' : 'Closing kas' }}
                    </x-filament::button>
                </div>
            </aside>

        </div>
    </section>

    @if ($isOwner)
        <section class="analytics-filter-card">
            @livewire('analytics-filter')
        </section>
    @endif

    <x-filament-widgets::widgets
        :widgets="$this->getWidgets()"
        :columns="$this->getColumns()"
    />
</x-filament-panels::page>
<x-filament-panels::page>
    @php
        $user = auth()->user();

        $now = now()
            ->timezone('Asia/Makassar');

        $hour = $now->hour;

        $timeGreeting = match (true) {
            $hour >= 5 && $hour < 12 =>
                'Selamat pagi',

            $hour >= 12 && $hour < 15 =>
                'Selamat siang',

            $hour >= 15 && $hour < 18 =>
                'Selamat sore',

            default =>
                'Selamat malam',
        };

        $isOwner = $user->isOwner();

        $isClosed = $user->isAdmin()
            ? \App\Models\DailyClosing::isCurrentlyClosed()
            : null;

        $description = $isOwner
            ? 'Pantau performa bisnis, tren penjualan, pembelian, dan insight penting dari satu dashboard.'
            : 'Kelola transaksi hari ini dan pastikan operasional kas berjalan dengan rapi.';
    @endphp

    <section class="dashboard-hero">
        <div
            class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between"
        >
            <div>
                <span class="dashboard-hero-eyebrow">
                    <span
                        class="dashboard-status-dot {{ $isClosed
                            ? 'is-closed'
                            : '' }}"
                    ></span>

                    {{ $isOwner
                        ? 'Executive overview'
                        : (
                            $isClosed
                                ? 'Kas sedang ditutup'
                                : 'Operasional aktif'
                        ) }}
                </span>

                <h1 class="dashboard-hero-title">
                    {{ $timeGreeting }},
                    {{ $user->name }}.
                </h1>

                <p class="dashboard-hero-copy">
                    {{ $description }}
                </p>

                <div class="dashboard-hero-meta">
                    <span class="dashboard-hero-pill">
                        {{ $isOwner
                            ? 'Owner'
                            : 'Admin' }}
                    </span>

                    <span class="dashboard-hero-pill">
                        {{ $now
                            ->locale('id')
                            ->isoFormat(
                                'dddd, D MMMM Y'
                            ) }}
                    </span>

                    <span class="dashboard-hero-pill">
                        {{ $now->format('H:i') }}
                        WITA
                    </span>
                </div>
            </div>

         @if ($isOwner)
    <div class="flex flex-wrap gap-3">
        <x-filament::button
            tag="a"
            :href="\App\Filament\Pages\BusinessIntelligence::getUrl()"
            color="primary"
            size="lg"
            icon="heroicon-o-sparkles"
        >
            Buka BI Center
        </x-filament::button>

        <x-filament::button
            tag="a"
            :href="\App\Filament\Pages\Reports::getUrl()"
            color="gray"
            size="lg"
            icon="heroicon-o-document-chart-bar"
        >
            Laporan Penjualan
        </x-filament::button>
    </div>
@else
    <div class="flex flex-wrap gap-3">
        @if (! $isClosed)
            <x-filament::button
                tag="a"
                :href="\App\Filament\Resources\TransactionResource::getUrl('create')"
                color="gray"
                icon="heroicon-o-plus"
            >
                Buat Transaksi
            </x-filament::button>
        @endif

        <x-filament::button
            tag="a"
            :href="\App\Filament\Pages\DailyCashClosing::getUrl()"
            color="primary"
            icon="heroicon-o-lock-closed"
        >
            Closing Kas
        </x-filament::button>
    </div>
@endif
        </div>
    </section>

    @if ($isOwner)
        <div class="analytics-filter-card">
            @livewire('analytics-filter')
        </div>
    @endif

    <x-filament-widgets::widgets
        :widgets="$this->getWidgets()"
        :columns="$this->getColumns()"
    />
</x-filament-panels::page>
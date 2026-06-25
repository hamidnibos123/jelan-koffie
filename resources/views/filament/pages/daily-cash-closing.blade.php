<x-filament-panels::page>
    @php
        $summary = $this->getTodaySummary();
        $canStartNew = $this->canStartNewDay();
        $lastClosing = $this->getLastClosing();
        $currentOperatingDay = $this->getCurrentOperatingDay();
    @endphp

    <section class="overflow-hidden rounded-[1.75rem] border border-primary-100 bg-gradient-to-br from-primary-950 via-primary-900 to-primary-700 p-6 text-white shadow-xl sm:p-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary-200">
                    Operasional harian
                </p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">
                    {{ $canStartNew ? 'Kas telah ditutup' : "Hari operasional #{$currentOperatingDay}" }}
                </h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-primary-100/80">
                    {{ $canStartNew
                        ? 'Unduh laporan penutupan terakhir atau mulai periode operasional baru.'
                        : 'Periksa ringkasan transaksi sebelum mengunci periode aktif.' }}
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-sm font-bold backdrop-blur">
                <span class="h-2 w-2 rounded-full {{ $canStartNew ? 'bg-rose-300' : 'bg-emerald-300' }}"></span>
                {{ $canStartNew ? 'Kas ditutup' : 'Kas aktif' }}
            </span>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="stat-card-success rounded-2xl border p-6 shadow-sm">
            <p class="text-sm font-semibold text-gray-600">Pendapatan periode aktif</p>
            <p class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950">
                Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}
            </p>
        </div>

        <div class="stat-card-info rounded-2xl border p-6 shadow-sm">
            <p class="text-sm font-semibold text-gray-600">Transaksi lunas</p>
            <p class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950">
                {{ number_format($summary['total_transactions']) }}
            </p>
        </div>

        <div class="stat-card-warning rounded-2xl border p-6 shadow-sm">
            <p class="text-sm font-semibold text-gray-600">Item terjual</p>
            <p class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950">
                {{ number_format($summary['total_items']) }}
            </p>
        </div>
    </div>

    @if ($canStartNew && $lastClosing)
        <x-filament::section
            heading="Penutupan terakhir"
            description="Ringkasan hari operasional yang baru saja dikunci."
            icon="heroicon-o-lock-closed"
        >
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl bg-gray-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Hari operasional</p>
                    <p class="mt-2 text-lg font-extrabold text-gray-950">#{{ $lastClosing->operating_day }}</p>
                </div>
                <div class="rounded-xl bg-gray-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Ditutup pada</p>
                    <p class="mt-2 text-sm font-bold text-gray-950">
                        {{ $lastClosing->created_at->timezone('Asia/Makassar')->locale('id')->isoFormat('D MMM Y, HH:mm') }} WITA
                    </p>
                </div>
                <div class="rounded-xl bg-gray-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Pendapatan</p>
                    <p class="mt-2 text-lg font-extrabold text-gray-950">
                        Rp {{ number_format($lastClosing->total_revenue, 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-xl bg-gray-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Transaksi</p>
                    <p class="mt-2 text-lg font-extrabold text-gray-950">
                        {{ number_format($lastClosing->total_transactions) }}
                    </p>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-3 border-t border-gray-100 pt-6">
                <x-filament::button
                    type="button"
                    wire:click="downloadPdf"
                    wire:loading.attr="disabled"
                    color="danger"
                    icon="heroicon-o-document-text"
                >
                    Unduh PDF
                </x-filament::button>

                <x-filament::button
                    type="button"
                    wire:click="downloadExcel"
                    wire:loading.attr="disabled"
                    color="success"
                    icon="heroicon-o-document-arrow-down"
                >
                    Unduh Excel
                </x-filament::button>

                <x-filament::button
                    type="button"
                    wire:click="startNewDay"
                    wire:loading.attr="disabled"
                    color="primary"
                    icon="heroicon-o-play"
                >
                    Mulai hari #{{ $currentOperatingDay }}
                </x-filament::button>
            </div>
        </x-filament::section>
    @else
        <form wire:submit="closeDay">
            {{ $this->form }}

            <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-rose-100 bg-rose-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-bold text-rose-900">Pastikan seluruh transaksi sudah tercatat.</p>
                    <p class="mt-1 text-sm text-rose-700">
                        Setelah closing, transaksi pada periode ini tidak dapat diedit atau dihapus.
                    </p>
                </div>

                <x-filament::button
                    type="submit"
                    wire:loading.attr="disabled"
                    color="danger"
                    icon="heroicon-o-lock-closed"
                    size="lg"
                >
                    Tutup kas hari #{{ $currentOperatingDay }}
                </x-filament::button>
            </div>
        </form>
    @endif
</x-filament-panels::page>

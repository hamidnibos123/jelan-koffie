<x-filament-panels::page>
    @php
        $summary = $this->getTodaySummary();
        $canStartNew = $this->canStartNewDay();
        $lastClosing = $this->getLastClosing();
        $currentOperatingDay = $this->getCurrentOperatingDay();

        $closingPurchases = $canStartNew && $lastClosing
            ? $this->getPurchasesForClosing($lastClosing)
            : collect();
    @endphp

    {{-- Header --}}
    <section
        class="overflow-hidden rounded-[1.75rem] border border-primary-100 bg-gradient-to-br from-primary-950 via-primary-900 to-primary-700 p-6 text-white shadow-xl sm:p-8"
    >
        <div
            class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between"
        >
            <div>
                <p
                    class="text-xs font-bold uppercase tracking-[0.16em] text-primary-200"
                >
                    Operasional
                </p>

                <h2
                    class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl"
                >
                    {{ $canStartNew
                        ? 'Kas telah ditutup'
                        : "Hari operasional #{$currentOperatingDay}" }}
                </h2>

                <p
                    class="mt-2 max-w-2xl text-sm leading-6 text-primary-100/80"
                >
                    {{ $canStartNew
                        ? 'Unduh laporan terakhir atau mulai periode operasional baru.'
                        : 'Periksa penjualan, pembelian, dan arus kas sebelum mengunci periode.' }}
                </p>
            </div>

            <span
                class="inline-flex w-fit items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-sm font-bold backdrop-blur"
            >
                <span
                    class="h-2 w-2 rounded-full {{ $canStartNew
                        ? 'bg-rose-300'
                        : 'bg-emerald-300' }}"
                ></span>

                {{ $canStartNew
                    ? 'Kas ditutup'
                    : 'Kas aktif' }}
            </span>
        </div>
    </section>

    {{-- Ringkasan Keuangan --}}
    <div
        class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3"
    >
        {{-- Total Pendapatan --}}
        <div
            class="stat-card-success rounded-2xl border p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-600">
                Total Pendapatan
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950"
            >
                Rp {{ number_format(
                    $summary['total_revenue'],
                    0,
                    ',',
                    '.'
                ) }}
            </p>

            <p class="mt-2 text-xs text-gray-500">
                Seluruh penjualan lunas dari semua metode pembayaran.
            </p>
        </div>

        {{-- Pendapatan Tunai --}}
        <div
            class="rounded-2xl border border-emerald-100 bg-emerald-50 p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-emerald-700">
                Pendapatan Tunai
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-emerald-950"
            >
                Rp {{ number_format(
                    $summary['cash_revenue'],
                    0,
                    ',',
                    '.'
                ) }}
            </p>

            <p class="mt-2 text-xs text-emerald-700">
                Hanya penjualan dengan metode pembayaran tunai.
            </p>
        </div>

        {{-- Total Pembelian --}}
        <div
            class="stat-card-danger rounded-2xl border p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-600">
                Total Pembelian
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950"
            >
                Rp {{ number_format(
                    $summary['total_purchases'],
                    0,
                    ',',
                    '.'
                ) }}
            </p>

            <p class="mt-2 text-xs text-gray-500">
                Seluruh pembelian lunas dari semua metode pembayaran.
            </p>
        </div>

        {{-- Pembelian Tunai --}}
        <div
            class="rounded-2xl border border-rose-100 bg-rose-50 p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-rose-700">
                Pembelian Tunai
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-rose-950"
            >
                Rp {{ number_format(
                    $summary['cash_purchases'],
                    0,
                    ',',
                    '.'
                ) }}
            </p>

            <p class="mt-2 text-xs text-rose-700">
                Hanya pembelian yang dibayar menggunakan uang tunai.
            </p>
        </div>

        {{-- Selisih Pendapatan dan Pembelian --}}
        <div
            class="stat-card-info rounded-2xl border p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-600">
                Selisih Pendapatan & Pembelian
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950"
            >
                Rp {{ number_format(
                    $summary['revenue_purchase_difference'],
                    0,
                    ',',
                    '.'
                ) }}
            </p>

            <p class="mt-2 text-xs text-gray-500">
                Total pendapatan dikurangi seluruh pembelian lunas.
            </p>
        </div>

        {{-- Arus Kas Tunai --}}
        <div
            class="stat-card-warning rounded-2xl border p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-600">
                Arus Kas Tunai
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950"
            >
                Rp {{ number_format(
                    $summary['net_cash_flow'],
                    0,
                    ',',
                    '.'
                ) }}
            </p>

            <p class="mt-2 text-xs text-gray-500">
                Pendapatan tunai dikurangi pembelian tunai.
            </p>
        </div>
    </div>

    {{-- Ringkasan Aktivitas --}}
    <div
        class="grid grid-cols-1 gap-4 sm:grid-cols-3"
    >
        <div
            class="rounded-2xl border bg-white p-5 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-500">
                Transaksi Penjualan
            </p>

            <p class="mt-2 text-2xl font-extrabold text-gray-950">
                {{ number_format(
                    $summary['total_transactions']
                ) }}
            </p>
        </div>

        <div
            class="rounded-2xl border bg-white p-5 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-500">
                Item Terjual
            </p>

            <p class="mt-2 text-2xl font-extrabold text-gray-950">
                {{ number_format(
                    $summary['total_items']
                ) }}
            </p>
        </div>

        <div
            class="rounded-2xl border bg-white p-5 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-500">
                Catatan Pembelian
            </p>

            <p class="mt-2 text-2xl font-extrabold text-gray-950">
                {{ number_format(
                    $summary['total_purchase_records']
                ) }}
            </p>
        </div>
    </div>

    @if ($canStartNew && $lastClosing)
        {{-- Penutupan Terakhir --}}
        <x-filament::section
            heading="Penutupan Terakhir"
            description="Ringkasan hari operasional yang telah dikunci."
            icon="heroicon-o-lock-closed"
        >
            {{-- Ringkasan Penutupan --}}
            <div
                class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
            >
                <div class="rounded-xl bg-gray-50 p-4">
                    <p
                        class="text-xs font-bold uppercase tracking-wider text-gray-500"
                    >
                        Hari Operasional
                    </p>

                    <p
                        class="mt-2 text-lg font-extrabold text-gray-950"
                    >
                        #{{ $lastClosing->operating_day }}
                    </p>
                </div>

                <div class="rounded-xl bg-gray-50 p-4">
                    <p
                        class="text-xs font-bold uppercase tracking-wider text-gray-500"
                    >
                        Pendapatan
                    </p>

                    <p
                        class="mt-2 text-lg font-extrabold text-gray-950"
                    >
                        Rp {{ number_format(
                            $lastClosing->total_revenue,
                            0,
                            ',',
                            '.'
                        ) }}
                    </p>
                </div>

                <div class="rounded-xl bg-gray-50 p-4">
                    <p
                        class="text-xs font-bold uppercase tracking-wider text-gray-500"
                    >
                        Pembelian
                    </p>

                    <p
                        class="mt-2 text-lg font-extrabold text-gray-950"
                    >
                        Rp {{ number_format(
                            $lastClosing->total_purchases,
                            0,
                            ',',
                            '.'
                        ) }}
                    </p>
                </div>

                <div class="rounded-xl bg-gray-50 p-4">
                    <p
                        class="text-xs font-bold uppercase tracking-wider text-gray-500"
                    >
                        Arus Kas Tunai
                    </p>

                    <p
                        class="mt-2 text-lg font-extrabold text-gray-950"
                    >
                        Rp {{ number_format(
                            $lastClosing->net_cash_flow,
                            0,
                            ',',
                            '.'
                        ) }}
                    </p>
                </div>
            </div>

            {{-- Rincian Pembelian Harian --}}
            <div
                class="mt-6 border-t border-gray-100 pt-6"
            >
                <div
                    class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div>
                        <h3
                            class="text-base font-extrabold text-gray-950"
                        >
                            Rincian Pembelian Harian
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Pembelian lunas yang masuk pada hari
                            operasional
                            #{{ $lastClosing->operating_day }}.
                        </p>
                    </div>

                    <x-filament::badge color="danger">
                        {{ number_format(
                            $closingPurchases->count()
                        ) }}
                        pembelian
                    </x-filament::badge>
                </div>

                <div
                    class="overflow-x-auto rounded-xl border border-gray-200"
                >
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="whitespace-nowrap px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Waktu
                                </th>

                                <th
                                    class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Bahan/Barang
                                </th>

                                <th
                                    class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Supplier
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Jumlah
                                </th>

                                <th
                                    class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Metode
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Harga Satuan
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Total
                                </th>
                            </tr>
                        </thead>

                        <tbody
                            class="divide-y divide-gray-100 bg-white"
                        >
                            @forelse ($closingPurchases as $purchase)
                                <tr
                                    class="transition hover:bg-gray-50"
                                >
                                    <td
                                        class="whitespace-nowrap px-4 py-3"
                                    >
                                        <div
                                            class="font-bold text-gray-900"
                                        >
                                            {{ $purchase
                                                ->purchase_date
                                                ->timezone(
                                                    'Asia/Makassar'
                                                )
                                                ->format(
                                                    'd/m/Y'
                                                ) }}
                                        </div>

                                        <div
                                            class="text-xs text-gray-500"
                                        >
                                            {{ $purchase
                                                ->purchase_date
                                                ->timezone(
                                                    'Asia/Makassar'
                                                )
                                                ->format(
                                                    'H:i'
                                                ) }}
                                            WITA
                                        </div>
                                    </td>

                                    <td class="px-4 py-3">
                                        <div
                                            class="font-bold text-gray-900"
                                        >
                                            {{ $purchase->item_name }}
                                        </div>

                                        @if ($purchase->notes)
                                            <div
                                                class="mt-1 max-w-xs truncate text-xs text-gray-500"
                                                title="{{ $purchase->notes }}"
                                            >
                                                {{ $purchase->notes }}
                                            </div>
                                        @endif
                                    </td>

                                    <td
                                        class="px-4 py-3 text-gray-700"
                                    >
                                        {{ $purchase->supplier_name }}
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right text-gray-700"
                                    >
                                        {{ rtrim(
                                            rtrim(
                                                number_format(
                                                    (float) $purchase->quantity,
                                                    2,
                                                    ',',
                                                    '.'
                                                ),
                                                '0'
                                            ),
                                            ','
                                        ) }}

                                        {{ $purchase->unit }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <x-filament::badge
                                            :color="match ($purchase->payment_method) {
                                                'cash' => 'success',
                                                'qris' => 'info',
                                                'transfer' => 'primary',
                                                'debit', 'credit' => 'warning',
                                                'e-wallet' => 'info',
                                                default => 'gray',
                                            }"
                                        >
                                            {{ match ($purchase->payment_method) {
                                                'cash' => 'Tunai',
                                                'qris' => 'QRIS',
                                                'transfer' => 'Transfer Bank',
                                                'debit' => 'Kartu Debit',
                                                'credit' => 'Kartu Kredit',
                                                'e-wallet' => 'E-Wallet',
                                                default => ucfirst(
                                                    str_replace(
                                                        '-',
                                                        ' ',
                                                        $purchase->payment_method
                                                    )
                                                ),
                                            } }}
                                        </x-filament::badge>
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right text-gray-700"
                                    >
                                        Rp {{ number_format(
                                            (float) $purchase->unit_price,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right font-extrabold text-gray-950"
                                    >
                                        Rp {{ number_format(
                                            (float) $purchase->total_price,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="7"
                                        class="px-4 py-10 text-center"
                                    >
                                        <div
                                            class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-gray-100 text-gray-400"
                                        >
                                            <x-heroicon-o-shopping-bag
                                                class="h-6 w-6"
                                            />
                                        </div>

                                        <p
                                            class="mt-3 font-bold text-gray-700"
                                        >
                                            Tidak ada pembelian
                                        </p>

                                        <p
                                            class="mt-1 text-sm text-gray-500"
                                        >
                                            Tidak terdapat pembelian
                                            lunas pada periode closing ini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        @if ($closingPurchases->isNotEmpty())
                            <tfoot class="bg-gray-50">
                                <tr>
                                    <td
                                        colspan="6"
                                        class="px-4 py-3 text-right font-bold text-gray-700"
                                    >
                                        Total Pembelian
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right text-base font-extrabold text-rose-700"
                                    >
                                        Rp {{ number_format(
                                            (float) $closingPurchases->sum(
                                                'total_price'
                                            ),
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

            {{-- Catatan Closing --}}
            @if ($lastClosing->notes)
                <div
                    class="mt-6 rounded-xl border border-amber-100 bg-amber-50 p-4"
                >
                    <div
                        class="flex items-start gap-3"
                    >
                        <div
                            class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-amber-100 text-amber-700"
                        >
                            <x-heroicon-o-chat-bubble-left-ellipsis
                                class="h-5 w-5"
                            />
                        </div>

                        <div>
                            <p
                                class="text-sm font-bold text-amber-900"
                            >
                                Catatan Closing
                            </p>

                            <p
                                class="mt-1 whitespace-pre-line text-sm leading-6 text-amber-800"
                            >
                                {{ $lastClosing->notes }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Tombol Aksi --}}
            <div
                class="mt-6 flex flex-wrap gap-3 border-t border-gray-100 pt-6"
            >
                <x-filament::button
                    type="button"
                    wire:click="downloadPdf"
                    wire:loading.attr="disabled"
                    wire:target="downloadPdf"
                    color="danger"
                    icon="heroicon-o-document-text"
                >
                    <span wire:loading.remove wire:target="downloadPdf">
                        Unduh PDF
                    </span>

                    <span wire:loading wire:target="downloadPdf">
                        Memproses PDF...
                    </span>
                </x-filament::button>

                <x-filament::button
                    type="button"
                    wire:click="downloadExcel"
                    wire:loading.attr="disabled"
                    wire:target="downloadExcel"
                    color="success"
                    icon="heroicon-o-document-arrow-down"
                >
                    <span wire:loading.remove wire:target="downloadExcel">
                        Unduh Excel
                    </span>

                    <span wire:loading wire:target="downloadExcel">
                        Memproses Excel...
                    </span>
                </x-filament::button>

                <x-filament::button
                    type="button"
                    wire:click="startNewDay"
                    wire:loading.attr="disabled"
                    wire:target="startNewDay"
                    color="primary"
                    icon="heroicon-o-play"
                >
                    <span wire:loading.remove wire:target="startNewDay">
                        Mulai Hari #{{ $currentOperatingDay }}
                    </span>

                    <span wire:loading wire:target="startNewDay">
                        Membuka Hari Baru...
                    </span>
                </x-filament::button>
            </div>
        </x-filament::section>
    @else
        {{-- Form Closing --}}
        <form wire:submit="closeDay">
            {{ $this->form }}

            <div
                class="mt-6 flex flex-col gap-3 rounded-2xl border border-rose-100 bg-rose-50 p-5 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <p class="font-bold text-rose-900">
                        Pastikan seluruh aktivitas sudah tercatat.
                    </p>

                    <p class="mt-1 text-sm text-rose-700">
                        Setelah closing, penjualan dan pembelian
                        pada periode ini tidak dapat diedit atau dihapus.
                    </p>
                </div>

                <x-filament::button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="closeDay"
                    color="danger"
                    icon="heroicon-o-lock-closed"
                    size="lg"
                >
                    <span wire:loading.remove wire:target="closeDay">
                        Tutup Kas Hari #{{ $currentOperatingDay }}
                    </span>

                    <span wire:loading wire:target="closeDay">
                        Menutup Kas...
                    </span>
                </x-filament::button>
            </div>
        </form>
    @endif
</x-filament-panels::page>
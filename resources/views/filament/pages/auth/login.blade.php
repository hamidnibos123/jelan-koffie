<x-filament-panels::page.simple>
    <div class="fixed-login">
        {{-- Sisi kiri: visual --}}
        <section class="fixed-login__visual">
            <img
                src="{{ asset('images/image.png') }}"
                alt="Jelang Koffie"
                class="fixed-login__background"
            >

            <div class="fixed-login__overlay"></div>
            <div class="fixed-login__pattern"></div>

            <div class="fixed-login__visual-content">
                <header class="fixed-login__brand">
                    <div class="fixed-login__brand-logo">
                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="Logo Jelang Koffie"
                        >
                    </div>

                    <div>
                        <p class="fixed-login__brand-name">
                            Jelang Koffie
                        </p>

                        <p class="fixed-login__brand-caption">
                            Business Intelligence Dashboard
                        </p>
                    </div>
                </header>

                <div class="fixed-login__headline">
                    <span class="fixed-login__badge">
                        <span></span>
                        Sistem operasional aktif
                    </span>

                    <h1>
                        Semua aktivitas bisnis dalam satu kendali.
                    </h1>

                    <p>
                        Pantau penjualan, pembelian bahan, closing kas,
                        laporan keuangan, dan insight bisnis dengan lebih
                        cepat dan terstruktur.
                    </p>
                </div>

                <div class="fixed-login__features">
                    <article>
                        <div class="fixed-login__feature-icon">
                            <x-heroicon-o-banknotes class="h-5 w-5" />
                        </div>

                        <div>
                            <strong>Keuangan terpantau</strong>

                            <p>
                                Pendapatan dan pembelian tercatat dalam
                                periode operasional yang sama.
                            </p>
                        </div>
                    </article>

                    <article>
                        <div class="fixed-login__feature-icon">
                            <x-heroicon-o-chart-bar-square class="h-5 w-5" />
                        </div>

                        <div>
                            <strong>Insight lebih cepat</strong>

                            <p>
                                Temukan tren penjualan dan performa menu
                                langsung dari dashboard.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        {{-- Sisi kanan: form --}}
        <section class="fixed-login__form-side">
            <div class="fixed-login__form-container">
                {{-- Logo mobile --}}
                <div class="fixed-login__mobile-brand">
                    <div class="fixed-login__brand-logo">
                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="Logo Jelang Koffie"
                        >
                    </div>

                    <div>
                        <p class="fixed-login__brand-name">
                            Jelang Koffie
                        </p>

                        <p class="fixed-login__brand-caption">
                            Business Intelligence Dashboard
                        </p>
                    </div>
                </div>

                <div class="fixed-login__form-header">
                    <span class="fixed-login__secure-label">
                        <x-heroicon-o-lock-closed class="h-4 w-4" />
                        Akses aman
                    </span>

                    <h2>
                        Selamat datang kembali
                    </h2>

                    <p>
                        Masukkan email dan password untuk masuk ke
                        dashboard Jelang Koffie.
                    </p>
                </div>

                <div class="fixed-login__form">
                    <x-filament-panels::form wire:submit="authenticate">
                        {{ $this->form }}

                        <x-filament-panels::form.actions
                            :actions="$this->getCachedFormActions()"
                            full-width
                        />
                    </x-filament-panels::form>
                </div>

                <div class="fixed-login__security">
                    <div class="fixed-login__security-icon">
                        <x-heroicon-o-shield-check class="h-5 w-5" />
                    </div>

                    <p>
                        Sistem dilindungi autentikasi Laravel. Jangan
                        membagikan email dan password kepada orang lain.
                    </p>
                </div>

                <footer class="fixed-login__footer">
                    © {{ now()->year }} Jelang Koffie Dashboard
                </footer>
            </div>
        </section>
    </div>
</x-filament-panels::page.simple>
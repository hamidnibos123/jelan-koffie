<x-filament-panels::page.simple>
    <main class="login-stage">

        <section class="login-story">
            <img
                class="login-story-image"
                src="{{ asset('images/image.png') }}"
                alt="Jelang Koffie"
            >

            <div class="login-story-overlay"></div>
            <div class="login-story-pattern"></div>

            <div class="login-story-content">
                <div class="login-story-header">
                    <div class="login-brand login-brand-dark">
                        @if (filament()->getBrandLogo())
                            <img
                                src="{{ filament()->getBrandLogo() }}"
                                alt="{{ filament()->getBrandName() }}"
                            >
                        @else
                            <div class="login-brand-fallback">
                                ☕
                            </div>
                        @endif

                        <div>
                            <div class="login-brand-name">
                                {{ filament()->getBrandName() }}
                            </div>

                            <div class="login-brand-caption">
                                Business command center
                            </div>
                        </div>
                    </div>

                    <div class="login-online">
                        <span></span>
                        Sistem aktif
                    </div>
                </div>

                <div class="login-story-main">
                    <span class="login-story-kicker">
                        Operasional • Analitik • Keputusan
                    </span>

                    <h1>
                        Kendalikan bisnis kafe dalam satu dashboard.
                    </h1>

                    <p>
                        Kelola transaksi, closing kas, laporan penjualan,
                        dan business insight dengan lebih cepat dan terstruktur.
                    </p>
                </div>

                <div class="login-features">
                    <article>
                        <div class="login-feature-icon">
                            <x-heroicon-o-bolt class="h-5 w-5" />
                        </div>

                        <div>
                            <strong>Operasional cepat</strong>
                            <p>Input transaksi dan closing kas lebih praktis.</p>
                        </div>
                    </article>

                    <article>
                        <div class="login-feature-icon">
                            <x-heroicon-o-chart-bar-square class="h-5 w-5" />
                        </div>

                        <div>
                            <strong>Insight otomatis</strong>
                            <p>Temukan tren bisnis dari data penjualan.</p>
                        </div>
                    </article>

                    <article>
                        <div class="login-feature-icon">
                            <x-heroicon-o-shield-check class="h-5 w-5" />
                        </div>

                        <div>
                            <strong>Data terlindungi</strong>
                            <p>Riwayat transaksi tetap aman dan konsisten.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="login-access">
            <div class="login-access-inner">

                <div class="login-mobile-brand">
                    <div class="login-brand">
                        @if (filament()->getBrandLogo())
                            <img
                                src="{{ filament()->getBrandLogo() }}"
                                alt="{{ filament()->getBrandName() }}"
                            >
                        @else
                            <div class="login-brand-fallback">
                                ☕
                            </div>
                        @endif

                        <div>
                            <div class="login-brand-name">
                                {{ filament()->getBrandName() }}
                            </div>

                            <div class="login-brand-caption">
                                Business command center
                            </div>
                        </div>
                    </div>
                </div>

                <span class="login-access-label">
                    <x-heroicon-o-lock-closed class="h-4 w-4" />
                    Secure access
                </span>

                <h2>
                    Selamat datang kembali.
                </h2>

                <p class="login-access-description">
                    Masukkan email dan password untuk mengakses workspace
                    Jelang Koffie.
                </p>

                <div class="login-form-wrapper">
                    <x-filament-panels::form wire:submit="authenticate">
                        {{ $this->form }}

                        <x-filament-panels::form.actions
                            :actions="$this->getCachedFormActions()"
                            full-width
                        />
                    </x-filament-panels::form>
                </div>

                <div class="login-security">
                    <div>
                        <x-heroicon-o-shield-check class="h-5 w-5" />
                    </div>

                    <p>
                        Sesi masuk dilindungi sistem autentikasi Laravel dan
                        akan berakhir secara otomatis saat tidak digunakan.
                    </p>
                </div>
            </div>
        </section>

    </main>
</x-filament-panels::page.simple>
<x-filament-panels::page.simple>
    <main class="coffee-login">
        <div class="coffee-login__card">

            {{-- =====================================================
                SISI KIRI: FORM LOGIN
            ====================================================== --}}
            <section class="coffee-login__form-panel">

                {{-- Brand --}}
                <header class="coffee-login__brand">
                    <div class="coffee-login__logo">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Jelang Koffie">
                    </div>

                    <div>
                        <p class="coffee-login__brand-name">
                            Jelang Koffie
                        </p>

                        <p class="coffee-login__brand-caption">
                            Business Intelligence Dashboard
                        </p>
                    </div>
                </header>

                {{-- Judul --}}
                <div class="coffee-login__heading">
                    <h1>
                        Selamat datang
                        <span>👋</span>
                    </h1>

                    <p>
                        Masuk untuk melanjutkan ke dashboard penjualan,
                        operasional, laporan, dan analisis bisnis.
                    </p>
                </div>

                {{-- Form Filament --}}
                <div class="coffee-login__form">
                    <x-filament-panels::form wire:submit="authenticate">
                        {{ $this->form }}

                        <div class="coffee-login__actions">
                            <x-filament-panels::form.actions :actions="$this->getCachedFormActions()" full-width />
                        </div>
                    </x-filament-panels::form>
                </div>

                {{-- Keamanan --}}
                <div class="coffee-login__security">
                    <x-heroicon-o-shield-check class="coffee-login__security-icon" />

                    <p>
                        Akun dilindungi oleh autentikasi Laravel.
                        Jangan bagikan email dan password kepada orang lain.
                    </p>
                </div>

                <footer class="coffee-login__copyright">
                    © {{ now()->year }} Jelang Koffie
                </footer>
            </section>

            {{-- =====================================================
                SISI KANAN: VISUAL
            ====================================================== --}}
            <section class="coffee-login__visual-panel">

                <div class="coffee-login__circle coffee-login__circle--large" aria-hidden="true"></div>

                <div class="coffee-login__circle coffee-login__circle--small" aria-hidden="true"></div>

                {{-- Foto --}}
                <div class="coffee-login__image-wrapper">
                    <img src="{{ asset('images/image.png') }}" alt="Suasana dan produk Jelang Koffie"
                        class="coffee-login__image">

                    <div class="coffee-login__image-overlay"></div>

                    <div class="coffee-login__image-label">
                        <span class="coffee-login__image-label-dot"></span>

                        Data bisnis terintegrasi
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="coffee-login__visual-content">
                    <span class="coffee-login__eyebrow">
                        Smart Café Dashboard
                    </span>

                    <h2>
                        Jelang Koffie
                        <span>Business Intelligence</span>
                    </h2>

                    <p>
                        Kelola transaksi, pembelian, closing kas,
                        laporan, dan insight penjualan melalui satu
                        platform yang terintegrasi.
                    </p>
                </div>

                {{-- Badge fitur --}}
                <div class="coffee-login__badges">
                    <span>
                        <x-heroicon-o-banknotes class="h-4 w-4" />
                        Penjualan
                    </span>

                    <span>
                        <x-heroicon-o-cube class="h-4 w-4" />
                        Operasional
                    </span>

                    <span>
                        <x-heroicon-o-chart-bar-square class="h-4 w-4" />
                        Analitik
                    </span>
                </div>

                {{-- Status --}}
                <div class="coffee-login__status">
                    <span class="coffee-login__status-dot"></span>

                    Sistem aktif
                </div>
            </section>
        </div>
    </main>
</x-filament-panels::page.simple>

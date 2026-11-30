<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tema Tampilan - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tema.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-icon">🎮</span>
            <span>Pusat Rilis Gim</span>
        </a>

        <nav class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('katalog') }}">Katalog</a>
            <a href="{{ route('tentang') }}">Tentang</a>
        </nav>

        <div class="nav-actions">
            <div class="search-box">
                <input type="text" placeholder="Cari game...">
                <span>⌕</span>
            </div>

            <a href="{{ route('profil') }}"
                class="profile-avatar"
                aria-label="Profil Saya"></a>
        </div>
    </header>

    <!-- HALAMAN TEMA -->
    <main class="theme-page">

        <div class="theme-heading">
            <h1>Tema Tampilan</h1>
            <p>Sesuaikan tampilan Pusat Rilis Gim sesuai preferensi kamu.</p>
        </div>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('tema.update') }}" method="POST">
            @csrf

            <section class="theme-card">

                <div class="theme-intro">
                    <h2>Pilih Tema</h2>
                    <p>Pilih tampilan yang paling nyaman untuk kamu.</p>
                </div>

                <div class="theme-options">

                    <!-- TEMA GELAP -->
                    <label class="theme-option">
                        <input
                            type="radio"
                            name="tema"
                            value="gelap"
                            {{ old('tema', session('tema_tampilan', 'gelap')) === 'gelap' ? 'checked' : '' }}
                        >

                        <div class="theme-preview dark-preview">
                            <div class="preview-navbar"></div>
                            <div class="preview-content">
                                <div></div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>

                        <div class="theme-option-info">
                            <strong>Gelap</strong>
                            <span>Tampilan navy dan ungu</span>
                        </div>
                    </label>

                    <!-- TEMA TERANG -->
                    <label class="theme-option">
                        <input
                            type="radio"
                            name="tema"
                            value="terang"
                            {{ old('tema', session('tema_tampilan', 'gelap')) === 'terang' ? 'checked' : '' }}
                        >

                        <div class="theme-preview light-preview">
                            <div class="preview-navbar"></div>
                            <div class="preview-content">
                                <div></div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>

                        <div class="theme-option-info">
                            <strong>Terang</strong>
                            <span>Tampilan cerah dan sederhana</span>
                        </div>
                    </label>

                    <!-- TEMA SISTEM -->
                    <label class="theme-option">
                        <input
                            type="radio"
                            name="tema"
                            value="sistem"
                            {{ old('tema', session('tema_tampilan', 'gelap')) === 'sistem' ? 'checked' : '' }}
                        >

                        <div class="theme-preview system-preview">
                            <div class="system-left"></div>
                            <div class="system-right"></div>
                        </div>

                        <div class="theme-option-info">
                            <strong>Sesuai Sistem</strong>
                            <span>Mengikuti pengaturan perangkat</span>
                        </div>
                    </label>

                </div>

                @error('tema')
                    <p class="error-message">{{ $message }}</p>
                @enderror

                <div class="theme-actions">
                    <a href="{{ route('pengaturan') }}" class="btn-cancel">
                        Kembali
                    </a>

                    <button type="submit" class="btn-save">
                        Simpan Tema
                    </button>
                </div>

            </section>
        </form>

    </main>

    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-brand">
            <div class="brand">
                <span class="brand-icon">🎮</span>
                <span>Pusat Rilis Gim</span>
            </div>
            <p>Dukung karya game lokal!</p>
        </div>

        <div class="footer-navigation">
            <h4>Navigasi</h4>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('katalog') }}">Katalog</a>
            <a href="{{ route('tentang') }}">Tentang</a>
        </div>

        <div class="footer-social">
            <h4>Ikuti Kami</h4>
            <div class="social-icons">
                <a href="#" aria-label="YouTube">▷</a>
                <a href="#" aria-label="WhatsApp">♧</a>
                <a href="#" aria-label="Instagram">◎</a>
            </div>
        </div>

        <p class="copyright">
            © 2025 Pusat Rilis Gim. Semua Hak Dilindungi.
        </p>

    </footer>

</body>
</html>

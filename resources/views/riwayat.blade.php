<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Aktivitas - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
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

    <!-- HALAMAN RIWAYAT -->
    <main class="history-page">

        <div class="history-heading">
            <h1>Riwayat Aktivitas</h1>
            <p>Aktivitas terbaru kamu di platform ini.</p>
        </div>

        <!-- DAFTAR AKTIVITAS -->
        <section class="history-list">

            <!-- AKTIVITAS 1 -->
            <a href="{{ route('detail-game') }}" class="history-card">

                <div class="history-cover cover-one"></div>

                <div class="history-info">
                    <h3>Memainkan Escape School: The Last Bell</h3>
                    <p>2 jam yang lalu</p>
                </div>

                <span class="history-arrow">›</span>

            </a>

            <!-- AKTIVITAS 2 -->
            <a href="{{ route('detail-game') }}" class="history-card">

                <div class="history-cover cover-two"></div>

                <div class="history-info">
                    <h3>Tambah ke Favorit Pixel Adventure</h3>
                    <p>1 hari yang lalu</p>
                </div>

                <span class="history-arrow">›</span>

            </a>

            <!-- AKTIVITAS 3 -->
            <a href="{{ route('detail-game') }}" class="history-card">

                <div class="history-cover cover-three"></div>

                <div class="history-info">
                    <h3>Berkomentar di Neon Drift</h3>
                    <p>2 hari yang lalu</p>
                </div>

                <span class="history-arrow">›</span>

            </a>

        </section>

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
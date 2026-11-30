<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifikasi - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notifikasi.css') }}">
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

    <!-- HALAMAN NOTIFIKASI -->
    <main class="notification-page">

        <div class="notification-heading">
            <h1>Notifikasi</h1>
            <p>Atur informasi yang ingin kamu terima.</p>
        </div>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('notifikasi.update') }}" method="POST">
            @csrf

            <section class="notification-card">

                <div class="notification-intro">
                    <h2>Preferensi Notifikasi</h2>
                    <p>Pilih notifikasi yang ingin kamu aktifkan.</p>
                </div>

                <!-- GAME BARU -->
                <div class="notification-item">
                    <div class="notification-info">
                        <span class="notification-icon">🎮</span>
                        <div>
                            <h3>Game Terbaru</h3>
                            <p>Dapatkan informasi ketika ada game baru dirilis.</p>
                        </div>
                    </div>

                    <label class="switch">
                        <input
                            type="checkbox"
                            name="game_baru"
                            value="1"
                            {{ session('notifikasi.game_baru', true) ? 'checked' : '' }}
                        >
                        <span class="slider"></span>
                    </label>
                </div>

                <!-- GAME FAVORIT -->
                <div class="notification-item">
                    <div class="notification-info">
                        <span class="notification-icon">♥</span>
                        <div>
                            <h3>Game Favorit</h3>
                            <p>Dapatkan informasi terkait game favorit kamu.</p>
                        </div>
                    </div>

                    <label class="switch">
                        <input
                            type="checkbox"
                            name="game_favorit"
                            value="1"
                            {{ session('notifikasi.game_favorit', true) ? 'checked' : '' }}
                        >
                        <span class="slider"></span>
                    </label>
                </div>

                <!-- PENGUMUMAN -->
                <div class="notification-item">
                    <div class="notification-info">
                        <span class="notification-icon">♧</span>
                        <div>
                            <h3>Pengumuman Platform</h3>
                            <p>Dapatkan informasi dan pengumuman terbaru.</p>
                        </div>
                    </div>

                    <label class="switch">
                        <input
                            type="checkbox"
                            name="pengumuman"
                            value="1"
                            {{ session('notifikasi.pengumuman', true) ? 'checked' : '' }}
                        >
                        <span class="slider"></span>
                    </label>
                </div>

                <!-- TOMBOL -->
                <div class="notification-actions">
                    <a href="{{ route('pengaturan') }}" class="btn-cancel">
                        Kembali
                    </a>

                    <button type="submit" class="btn-save">
                        Simpan Pengaturan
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
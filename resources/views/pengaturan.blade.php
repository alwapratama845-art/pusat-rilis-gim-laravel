<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaturan Akun - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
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

    <!-- HALAMAN PENGATURAN -->
    <main class="settings-page">

        <div class="settings-heading">
            <h1>Pengaturan Akun</h1>
            <p>Kelola pengaturan akun kamu.</p>
        </div>

        <!-- PESAN BERHASIL -->
        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <!-- DAFTAR PENGATURAN -->
        <section class="settings-list">

            <!-- UBAH PROFIL -->
            <a href="{{ route('profil.edit') }}" class="settings-item">
                <span class="settings-icon">♙</span>
                <span class="settings-text">Ubah Profil</span>
                <span class="settings-arrow">›</span>
            </a>

            <!-- GANTI PASSWORD -->
            <a href="{{ route('password.edit') }}" class="settings-item">
                <span class="settings-icon">♙</span>
                <span class="settings-text">Ganti Password</span>
                <span class="settings-arrow">›</span>
            </a>

            <!-- NOTIFIKASI -->
            <a href="{{ route('notifikasi') }}" class="settings-item">
                <span class="settings-icon">♧</span>
                <span class="settings-text">Notifikasi</span>
                <span class="settings-arrow">›</span>
            </a>

            <!-- TEMA TAMPILAN -->
            <a href="{{ route('tema') }}" class="settings-item">
                <span class="settings-icon">⊞</span>
                <span class="settings-text">Tema Tampilan</span>
                <span class="settings-arrow">›</span>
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

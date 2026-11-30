<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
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

    <!-- HALAMAN PROFIL -->
    <main class="profile-page">

        <div class="profile-heading">
            <h1>Profil Saya</h1>
            <p>Kelola informasi akun kamu.</p>
        </div>

        <section class="profile-layout">

            <!-- KARTU PROFIL -->
            <div class="profile-card">
                <div class="profile-picture"></div>

                <h2>{{ Auth::user()->name }}</h2>

                <p>{{ Auth::user()->email }}</p>
            </div>

            <!-- MENU PROFIL -->
            <div class="profile-menu">

                <!-- INFORMASI AKUN -->
                <a href="{{ route('profil.edit') }}" class="profile-menu-item">
                    <span class="menu-icon">♙</span>
                    <span class="menu-text">Informasi Akun</span>
                    <span class="menu-arrow">›</span>
                </a>

                <!-- AKTIVITAS SAYA -->
                <a href="{{ route('riwayat') }}" class="profile-menu-item">
                    <span class="menu-icon">⌁</span>
                    <span class="menu-text">Aktivitas Saya</span>
                    <span class="menu-arrow">›</span>
                </a>

                <!-- GAME FAVORIT -->
                <a href="{{ route('favorit') }}" class="profile-menu-item">
                    <span class="menu-icon">♥</span>
                    <span class="menu-text">Game Favorit</span>
                    <span class="menu-arrow">›</span>
                </a>

                <!-- PENGATURAN -->
                <a href="{{ route('pengaturan') }}" class="profile-menu-item">
                    <span class="menu-icon">☼</span>
                    <span class="menu-text">Pengaturan</span>
                    <span class="menu-arrow">›</span>
                </a>

                <!-- LOGOUT -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="profile-menu-item logout-item">
                        <span class="menu-icon">⇥</span>
                        <span class="menu-text">Logout</span>
                        <span class="menu-arrow">›</span>
                    </button>
                </form>

            </div>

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

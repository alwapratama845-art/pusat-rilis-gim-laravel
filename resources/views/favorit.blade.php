<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Favorit - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/favorit.css') }}">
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

            <a href="{{ route('profil') }}" class="profile-avatar"
                aria-label="Profil Saya"></a>
        </div>
    </header>

    <!-- HALAMAN GAME FAVORIT -->
    <main class="favorite-page">

        <div class="favorite-heading">
            <h1>Game Favorit</h1>
            <p>Daftar game yang kamu sukai.</p>
        </div>

        <!-- DAFTAR FAVORIT -->
        <section class="favorite-list">

            <article class="favorite-card">
                <a href="{{ route('detail-game') }}" class="favorite-game-link">
                    <div class="favorite-cover cover-one"></div>

                    <div class="favorite-info">
                        <h3>Escape School: The Last Bell</h3>

                        <div class="favorite-meta">
                            <span class="category">Adventure</span>
                            <span class="rating">★ 4.8</span>
                        </div>
                    </div>
                </a>

                <button type="button"
                    class="favorite-heart active"
                    aria-label="Hapus dari favorit">
                    ♥
                </button>
            </article>

            <article class="favorite-card">
                <a href="{{ route('detail-game') }}" class="favorite-game-link">
                    <div class="favorite-cover cover-three"></div>

                    <div class="favorite-info">
                        <h3>Neon Drift</h3>

                        <div class="favorite-meta">
                            <span class="category">Racing</span>
                            <span class="rating">★ 4.6</span>
                        </div>
                    </div>
                </a>

                <button type="button"
                    class="favorite-heart"
                    aria-label="Tambah ke favorit">
                    ♡
                </button>
            </article>

            <article class="favorite-card">
                <a href="{{ route('detail-game') }}" class="favorite-game-link">
                    <div class="favorite-cover cover-two"></div>

                    <div class="favorite-info">
                        <h3>Pixel Adventure</h3>

                        <div class="favorite-meta">
                            <span class="category">RPG</span>
                            <span class="rating">★ 4.7</span>
                        </div>
                    </div>
                </a>

                <button type="button"
                    class="favorite-heart active"
                    aria-label="Hapus dari favorit">
                    ♥
                </button>
            </article>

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

    <script>
        document.querySelectorAll('.favorite-heart').forEach(button => {
            button.addEventListener('click', function () {
                this.classList.toggle('active');

                if (this.classList.contains('active')) {
                    this.innerHTML = '♥';
                    this.setAttribute('aria-label', 'Hapus dari favorit');
                } else {
                    this.innerHTML = '♡';
                    this.setAttribute('aria-label', 'Tambah ke favorit');
                }
            });
        });
    </script>

</body>
</html>
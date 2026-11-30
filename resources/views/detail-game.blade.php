<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $game->nama_game }} - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail-game.css') }}">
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

            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn-register">
                        Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('profil') }}"
                       class="profile-avatar"
                       aria-label="Profil Saya"></a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-login">Login</a>
                <a href="{{ route('register') }}" class="btn-register">Daftar</a>
            @endauth
        </div>
    </header>

    <!-- HALAMAN DETAIL GAME -->
    <main class="detail-page">

        <!-- TOMBOL KEMBALI -->
        <a href="{{ url()->previous() }}" class="btn-kembali">
            ← Kembali
        </a>

        <section class="detail-layout">

            <!-- GALERI GAME -->
            <div class="game-gallery">

                <div class="game-main-cover">
                    @if ($game->cover)
                        <img
                            src="{{ asset('storage/' . $game->cover) }}"
                            alt="{{ $game->nama_game }}">
                    @else
                        <div class="game-cover-placeholder">
                            🎮
                        </div>
                    @endif
                </div>

            </div>

            <!-- INFORMASI GAME -->
            <div class="game-detail-info">

                <h1>{{ $game->nama_game }}</h1>

                <div class="detail-meta">
                    <span class="rating">
                        ★ {{ number_format($game->rating ?? 0, 1) }}
                    </span>

                    <span class="category">
                        {{ $game->category->nama_category ?? 'Tanpa Kategori' }}
                    </span>
                </div>

                <div class="game-description">
                    <h3>Deskripsi Game</h3>

                    <p>
                        {{ $game->deskripsi }}
                    </p>
                </div>

                <!-- LINK GAME -->
                <div class="game-links">
                    <h3>Link Game</h3>

                    @if ($game->link_itchio)
                        <a href="{{ $game->link_itchio }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn-game-link">
                            Mainkan di Itch.io
                        </a>
                    @endif

                    @if ($game->link_github)
                        <a href="{{ $game->link_github }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn-game-link">
                            Lihat GitHub
                        </a>
                    @endif

                    @if (!$game->link_itchio && !$game->link_github)
                        <p>Link game belum tersedia.</p>
                    @endif
                </div>

                <!-- INFORMASI TAMBAHAN -->
                <div class="game-specification">
                    <h3>Informasi Game</h3>

                    <div class="specification-item">
                        <span>Nama Game</span>
                        <strong>{{ $game->nama_game }}</strong>
                    </div>

                    <div class="specification-item">
                        <span>Kategori</span>
                        <strong>
                            {{ $game->category->nama_category ?? 'Tanpa Kategori' }}
                        </strong>
                    </div>

                    <div class="specification-item">
                        <span>Tanggal Ditambahkan</span>
                        <strong>
                            {{ $game->created_at?->format('d M Y') ?? '-' }}
                        </strong>
                    </div>
                </div>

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

    <!-- CSS TOMBOL KEMBALI -->
    <style>
        .btn-kembali {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 20px 0 20px;
            padding: 10px 18px;
            color: #ffffff;
            background: #25213d;
            border: 1px solid #514875;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-kembali:hover {
            background: #514875;
            transform: translateX(-3px);
        }

        .game-main-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: inherit;
        }

        .game-cover-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            font-size: 70px;
        }
    </style>

</body>
</html>

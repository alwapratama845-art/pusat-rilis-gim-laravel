
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Rilis Gim</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .game-card-link {
            display: block;
            text-decoration: none;
            color: inherit;
            transition: transform 0.3s ease;
        }

        .game-card-link:hover {
            transform: translateY(-5px);
        }

        .game-card-link .game-card {
            height: 100%;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-icon">🎮</span>
            <span>Pusat Rilis Gim</span>
        </a>

        <nav class="nav-links">
            <a href="{{ route('home') }}" class="active">Beranda</a>
            <a href="{{ route('katalog') }}">Katalog</a>
            <a href="{{ route('tentang') }}" class="about-button">
                Tentang Kami
            </a>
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
                    <a href="{{ route('profil') }}" class="btn-register">
                        Profil
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-login">Login</a>
                <a href="{{ route('register') }}" class="btn-register">Daftar</a>
            @endauth
        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>Pusat Rilis <span>Gim</span></h1>

            <p>
                Temukan dan mainkan game terbaik karya anak bangsa!
            </p>

            <div class="hero-buttons">
                <a href="{{ route('katalog') }}" class="btn-primary">
                    Jelajahi Katalog <span>➜</span>
                </a>

                <a href="{{ route('tentang') }}" class="btn-outline">
                    Tentang Kami
                </a>
            </div>
        </div>

        <div class="hero-illustration">
            <div class="controller-orbit"></div>

            <svg class="controller" viewBox="0 0 300 190"
                xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M72 27 L198 5 Q244 -3 258 43 L285 113 Q300 157 267 166 Q248 172 222 151 L190 129 Q180 122 166 126 L111 139 Q99 143 92 158 Q76 190 43 179 Q18 171 22 139 L32 67 Q37 34 72 27Z"
                    fill="#20205c"
                    stroke="#7450e8"
                    stroke-width="1"
                />
                <path d="M72 83 L72 128 M49 105 L95 105"
                    stroke="#a78bfa"
                    stroke-width="1.2"
                    stroke-linecap="round"/>
                <path d="M126 99 L167 89"
                    stroke="#7450e8"
                    stroke-width="1.2"
                    stroke-linecap="round"/>
                <circle cx="215" cy="52" r="12" fill="#a78bfa"/>
                <circle cx="244" cy="70" r="12" fill="#38bdf8"/>
                <circle cx="199" cy="82" r="12" fill="#fbbf24"/>
                <circle cx="229" cy="100" r="12" fill="#ec4899"/>
            </svg>
        </div>
    </section>

    <!-- GAME UNGGULAN -->
    <section class="featured-section" id="game-unggulan">

        <div class="section-heading">
            <h2>Game Unggulan</h2>

            <a href="{{ route('katalog') }}">
                Lihat Semua <span>➜</span>
            </a>
        </div>

        <div class="game-grid">

            @forelse ($gameUnggulan as $game)

                <a href="{{ route('detail-game', $game->id_game) }}"
                   class="game-card-link">

                    <article class="game-card">

                        <div class="game-cover">

                            @if ($game->cover)
                                <img
                                    src="{{ asset('storage/' . $game->cover) }}"
                                    alt="{{ $game->nama_game }}"
                                    style="width: 100%; height: 100%; object-fit: cover;"
                                >
                            @else
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: white;">
                                    🎮
                                </div>
                            @endif

                        </div>

                        <div class="game-info">

                            <h3>{{ $game->nama_game }}</h3>

                            <div class="game-meta">

                                <span class="category">
                                    {{ $game->category->nama_category ?? 'Tanpa Kategori' }}
                                </span>

                                @if ($game->rating !== null)
                                    <span class="rating">
                                        ★ {{ number_format($game->rating, 1) }}
                                    </span>
                                @endif

                            </div>

                        </div>

                    </article>

                </a>

            @empty

                <div style="grid-column: 1 / -1; text-align: center; padding: 50px 20px; color: #aaa;">
                    <h3>Belum Ada Game</h3>
                    <p>Game yang ditambahkan oleh admin akan muncul di sini.</p>
                </div>

            @endforelse

        </div>
    </section>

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
                <a href="#" aria-label="Instagram">◎</a>
                <a href="#" aria-label="TikTok">♪</a>
            </div>
        </div>

        <p class="copyright">
            © 2025 Pusat Rilis Gim. Semua Hak Dilindungi.
        </p>

    </footer>

</body>
</html>

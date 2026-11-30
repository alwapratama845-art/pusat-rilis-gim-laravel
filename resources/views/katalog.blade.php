<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Gim - Pusat Rilis Gim</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
            <a href="{{ route('katalog') }}" class="active">Katalog</a>
            <a href="{{ route('tentang') }}">Tentang</a>
        </nav>

        <div class="nav-actions">
            <div class="search-box">
                <input type="text" placeholder="Cari game..." id="searchNavbar">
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


    <!-- KATALOG -->
    <main class="catalog-page">

        <div class="catalog-header">
            <div>
                <h1>Katalog Gim</h1>
                <p>Jelajahi berbagai game menarik dari developer lokal.</p>
            </div>

            <div class="category-filters">
                <button class="filter-btn active" data-category="Semua">
                    Semua
                </button>

                @foreach ($categories as $category)
                    <button
                        class="filter-btn"
                        data-category="{{ $category->nama_category }}">
                        {{ $category->nama_category }}
                    </button>
                @endforeach
            </div>
        </div>


        <!-- SEARCH DAN SORT -->
        <div class="catalog-tools">

            <div class="catalog-search">
                <span>⌕</span>
                <input
                    type="text"
                    id="searchGame"
                    placeholder="Cari game berdasarkan nama..."
                >
            </div>

            <select id="sortGame">
                <option value="terbaru">Urutkan: Terbaru</option>
                <option value="nama">Urutkan: Nama A-Z</option>
            </select>

        </div>


        <!-- DAFTAR GAME -->
        <div class="catalog-grid" id="catalogGrid">

            @forelse ($games as $game)

                <article
                    class="catalog-card"
                    data-name="{{ $game->nama_game }}"
                    data-category="{{ $game->category->nama_category ?? 'Tanpa Kategori' }}"
                    data-date="{{ $game->created_at ? $game->created_at->timestamp : 0 }}"
                >

                    <a
                        href="{{ route('detail-game', ['game' => $game->id_game]) }}"
                        class="catalog-card-link"
                    >

                        <div class="catalog-cover">
                            @if ($game->cover)
                                <img
                                    src="{{ asset('storage/' . $game->cover) }}"
                                    alt="{{ $game->nama_game }}"
                                    style="width: 100%; height: 100%; object-fit: cover;"
                                >
                            @else
                                🎮
                            @endif
                        </div>

                        <div class="catalog-info">
                            <h3>{{ $game->nama_game }}</h3>

                            <div class="catalog-meta">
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

                    </a>

                </article>

            @empty

                <p class="catalog-empty">
                    Belum ada game yang tersedia.
                </p>

            @endforelse

        </div>


        <p class="catalog-empty" id="catalogEmpty" hidden>
            Game tidak ditemukan.
        </p>


        <!-- PAGINATION -->
        <div class="pagination">

            <!-- TOMBOL SEBELUMNYA -->
            @if ($games->onFirstPage())
                <button type="button" disabled>‹</button>
            @else
                <a href="{{ $games->previousPageUrl() }}">‹</a>
            @endif


            <!-- NOMOR HALAMAN -->
            @for ($page = 1; $page <= max(2, $games->lastPage()); $page++)

                @if ($page <= $games->lastPage())
                    @if ($page == $games->currentPage())
                        <button type="button" class="page-active">
                            {{ $page }}
                        </button>
                    @else
                        <a href="{{ $games->url($page) }}">
                            {{ $page }}
                        </a>
                    @endif
                @else
                    <button type="button" disabled>
                        {{ $page }}
                    </button>
                @endif

            @endfor


            <!-- TOMBOL BERIKUTNYA -->
            @if ($games->hasMorePages())
                <a href="{{ $games->nextPageUrl() }}">›</a>
            @else
                <button type="button" disabled>›</button>
            @endif

        </div>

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
                <a href="#" aria-label="Instagram">◎</a>
                <a href="#" aria-label="TikTok">♪</a>
            </div>
        </div>

        <p class="copyright">
            © 2025 Pusat Rilis Gim. Semua Hak Dilindungi.
        </p>

    </footer>


    <!-- JAVASCRIPT -->
    <script src="{{ asset('js/katalog.js') }}"></script>

    <script>
        const searchNavbar = document.getElementById('searchNavbar');
        const searchGame = document.getElementById('searchGame');

        if (searchNavbar && searchGame) {
            searchNavbar.addEventListener('input', function () {
                searchGame.value = this.value;
                searchGame.dispatchEvent(new Event('input'));
            });
        }
    </script>

</body>
</html>

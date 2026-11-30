
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tentang Kami - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
</head>

<body class="about-body">

    {{-- NAVBAR --}}
    <header class="about-navbar">
        <a href="{{ route('home') }}" class="about-brand">
            <span class="about-brand-icon">🎮</span>
            <strong>Pusat Rilis Gim</strong>
        </a>

        <nav class="about-navigation">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('katalog') }}">Katalog</a>
            <a href="{{ route('tentang') }}" class="active">Tentang</a>
        </nav>

        <div class="about-navbar-actions">
            <form action="{{ route('katalog') }}" method="GET" class="about-search">
                <input type="text" name="search" placeholder="Cari game...">
                <button type="submit">⌕</button>
            </form>

            @guest
                <a href="{{ route('login') }}" class="about-login">Login</a>
                <a href="{{ route('register') }}" class="about-register">Daftar</a>
            @else
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="about-login">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('home') }}" class="about-login">
                        Akun Saya
                    </a>
                @endif
            @endguest
        </div>
    </header>


    {{-- HERO TENTANG KAMI --}}
    <section class="about-hero">

        <div class="about-hero-container">

            <div class="about-hero-text">
                <h1>Tentang Kami</h1>

                <h2>Kenali lebih dekat Pusat Rilis Gim.</h2>

                <p>
                    Pusat Rilis Gim adalah platform untuk mendukung dan
                    mempromosikan game buatan anak bangsa, khususnya karya
                    developer lokal Indonesia.
                    Kami ingin setiap game berkualitas punya tempat untuk
                    ditemukan dan dimainkan.
                </p>
            </div>

            <div class="about-hero-illustration">

                <div class="gamepad-glow"></div>

                <svg class="about-gamepad"
                     viewBox="0 0 300 210"
                     xmlns="http://www.w3.org/2000/svg">

                    <path
                        d="M73 34
                           C95 24 190 13 220 27
                           C244 38 256 77 269 132
                           C280 177 252 193 229 183
                           L196 163
                           C187 158 176 155 165 158
                           L119 168
                           C109 171 101 179 93 190
                           C75 216 43 209 35 182
                           L18 117
                           C8 75 31 45 73 34Z"
                        fill="#21175b"
                        stroke="#9561ff"
                        stroke-width="2"
                    />

                    {{-- D-PAD --}}
                    <path d="M65 93V145"
                          stroke="#b7a0ff"
                          stroke-width="2"
                          stroke-linecap="round"/>

                    <path d="M39 119H91"
                          stroke="#b7a0ff"
                          stroke-width="2"
                          stroke-linecap="round"/>

                    {{-- BUTTONS --}}
                    <circle cx="207" cy="68" r="12" fill="#a78bfa"/>
                    <circle cx="237" cy="91" r="12" fill="#38bdf8"/>
                    <circle cx="219" cy="119" r="12" fill="#ec4899"/>
                    <circle cx="188" cy="96" r="12" fill="#fbbf24"/>

                </svg>

            </div>

        </div>

    </section>


    {{-- VISI DAN MISI --}}
    <section class="about-vision">

        <div class="about-section-heading">
            <span></span>
            <h2>Visi &amp; Misi</h2>
        </div>

        <div class="about-vision-grid">

            {{-- VISI --}}
            <div class="about-vision-card">

                <div class="about-card-icon">
                    ♥
                </div>

                <div>
                    <h3>Mendukung Developer Lokal</h3>

                    <p>
                        Memberikan ruang bagi developer game Indonesia
                        untuk menampilkan dan merilis karya terbaik mereka.
                    </p>
                </div>

            </div>


            {{-- MISI --}}
            <div class="about-vision-card">

                <div class="about-card-icon">
                    ♧
                </div>

                <div>
                    <h3>Membangun Komunitas Gamer</h3>

                    <p>
                        Menghubungkan pemain dan developer dalam satu
                        komunitas yang saling mendukung.
                    </p>
                </div>

            </div>

        </div>

    </section>


    {{-- FOOTER --}}
    <footer class="about-footer">

        <div class="about-footer-brand">
            <a href="{{ route('home') }}">
                <span>🎮</span>
                <strong>Pusat Rilis Gim</strong>
            </a>

            <p>Dukung karya game lokal!</p>
        </div>


        <div class="about-footer-navigation">
            <h4>Navigasi</h4>

            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('katalog') }}">Katalog</a>
            <a href="{{ route('tentang') }}">Tentang</a>
        </div>


        <div class="about-footer-social">
            <h4>Ikuti Kami</h4>

            <div class="about-social-links">
                <a href="#" aria-label="Youtube">▷</a>
                <a href="#" aria-label="Discord">♧</a>
                <a href="#" aria-label="Instagram">◎</a>
            </div>
        </div>


        <div class="about-copyright">
            © 2025 Pusat Rilis Gim. Semua Hak Dilindungi.
        </div>

    </footer>

</body>
</html>

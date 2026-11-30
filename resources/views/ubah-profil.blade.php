<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ubah Profil - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ubah-profil.css') }}">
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

    <!-- UBAH PROFIL -->
    <main class="edit-profile-page">

        <div class="edit-profile-heading">
            <h1>Ubah Profil</h1>
            <p>Perbarui informasi akun kamu.</p>
        </div>

        <section class="edit-profile-card">

            <div class="edit-profile-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <form action="{{ route('profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', Auth::user()->name) }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >

                    @error('name')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', Auth::user()->email) }}"
                        placeholder="Masukkan email"
                        required
                    >

                    @error('email')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-buttons">
                    <a href="{{ route('pengaturan') }}" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-save">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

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
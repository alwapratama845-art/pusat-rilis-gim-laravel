<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ganti Password - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ganti-password.css') }}">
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

    <!-- HALAMAN GANTI PASSWORD -->
    <main class="password-page">

        <div class="password-heading">
            <h1>Ganti Password</h1>
            <p>Perbarui password akun kamu untuk menjaga keamanan akun.</p>
        </div>

        <section class="password-card">

            <div class="password-icon">🔒</div>

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- PASSWORD LAMA -->
                <div class="form-group">
                    <label for="current_password">Password Lama</label>

                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="Masukkan password lama"
                        required
                    >

                    @error('current_password')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <!-- PASSWORD BARU -->
                <div class="form-group">
                    <label for="password">Password Baru</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        required
                    >

                    @error('password')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <!-- KONFIRMASI PASSWORD -->
                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        required
                    >
                </div>

                <div class="password-note">
                    Password baru harus terdiri dari minimal 8 karakter.
                </div>

                <!-- TOMBOL -->
                <div class="form-buttons">
                    <a href="{{ route('pengaturan') }}" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-save">
                        Simpan Password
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

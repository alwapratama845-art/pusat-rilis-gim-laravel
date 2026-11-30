
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Pusat Rilis Gim</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-body">

    <main class="auth-container">
        <section class="auth-card register-card">

            <a href="/" class="auth-game-icon">🎮</a>

            <h1>Daftar Akun</h1>
            <p class="auth-subtitle">
                Bergabunglah dengan komunitas Pusat Rilis Gim.
            </p>

            @if ($errors->any())
                <div class="auth-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="auth-input-group">
                    <span>♙</span>
                    <input
                        type="text"
                        name="name"
                        placeholder="Nama Lengkap"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="auth-input-group">
                    <span>✉</span>
                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="auth-input-group">
                    <span>♙</span>
                    <input
                        type="password"
                        name="password"
                        id="registerPassword"
                        placeholder="Password (minimal 8 karakter)"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="password-toggle"
                        onclick="togglePassword('registerPassword', this)">
                        ◉
                    </button>
                </div>

                <div class="auth-input-group">
                    <span>♙</span>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="confirmPassword"
                        placeholder="Konfirmasi Password"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="password-toggle"
                        onclick="togglePassword('confirmPassword', this)">
                        ◉
                    </button>
                </div>

                <button type="submit" class="auth-submit">
                    Daftar
                </button>
            </form>

            <p class="auth-switch">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </p>

        </section>
    </main>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);

            if (input.type === "password") {
                input.type = "text";
                button.textContent = "◎";
            } else {
                input.type = "password";
                button.textContent = "◉";
            }
        }
    </script>

</body>
</html>

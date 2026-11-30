
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pusat Rilis Gim</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-body">

    <main class="auth-container">
        <section class="auth-card login-card">

            <a href="/" class="auth-game-icon">🎮</a>

            <h1>Masuk ke Akun</h1>
            <p class="auth-subtitle">
                Lanjutkan untuk mengakses fitur lebih lengkap.
            </p>

            @if ($errors->any())
                <div class="auth-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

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
                        id="loginPassword"
                        placeholder="Password"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="password-toggle"
                        onclick="togglePassword('loginPassword', this)">
                        ◉
                    </button>
                </div>

                <div class="auth-options">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" value="1">
                        <span>Ingat Saya</span>
                    </label>

                    <a href="#" class="forgot-link">Lupa Password?</a>
                </div>

                <button type="submit" class="auth-submit">
                    Masuk
                </button>
            </form>

            <div class="auth-divider">
                <span>atau</span>
            </div>

            <button type="button" class="social-login">
                <span class="google-icon">G</span>
                Masuk dengan Google
            </button>

            <button type="button" class="social-login">
                <span>♜</span>
                Masuk dengan GitHub
            </button>

            <p class="auth-switch">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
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

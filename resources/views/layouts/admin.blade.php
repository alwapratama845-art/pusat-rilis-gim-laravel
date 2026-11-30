
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel - Pusat Rilis Gim</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>

<div class="admin-layout">

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar">

        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="admin-brand-icon">🎮</span>

            <span>
                <strong>Pusat Rilis Gim</strong>
                <small>Admin Panel</small>
            </span>
        </a>

        <nav class="sidebar-menu">

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span>▦</span>
                Dashboard
            </a>

            {{-- Kelola Game --}}
            <a href="{{ route('admin.games.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.games.*') ? 'active' : '' }}">
                <span>🎮</span>
                Kelola Game
            </a>

            {{-- Kelola Kategori --}}
            <a href="{{ route('admin.categories.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <span>▣</span>
                Kelola Kategori
            </a>

            {{-- Kelola User --}}
            <a href="{{ route('admin.users.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <span>♙</span>
                Kelola User
            </a>

            {{-- Pengaturan --}}
            <a href="#"
               class="sidebar-link">
                <span>⚙</span>
                Pengaturan
            </a>

        </nav>

        {{-- LOGOUT --}}
        <div class="sidebar-logout">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit">
                    <span>↪</span>
                    Logout
                </button>
            </form>

        </div>

    </aside>


    {{-- MAIN CONTENT --}}
    <main class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">

            <div class="admin-search">
                <span>⌕</span>

                <input
                    type="text"
                    placeholder="Cari sesuatu..."
                >
            </div>

            <div class="admin-profile">

                <div class="admin-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <span>{{ Auth::user()->name }}</span>

                <span class="profile-arrow">⌄</span>

            </div>

        </header>


        {{-- HALAMAN --}}
        @yield('content')


    </main>

</div>

</body>
</html>

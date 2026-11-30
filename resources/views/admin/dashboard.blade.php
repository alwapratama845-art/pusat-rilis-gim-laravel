@extends('layouts.admin')

@section('content')

<div class="dashboard-heading">
    <h1>Dashboard</h1>
    <p>Selamat datang kembali, Administrator!</p>
</div>

<div class="statistics-grid">

    <div class="stat-card">
        <div class="stat-icon game-icon">🎮</div>
        <div>
            <p>Total Game</p>
            <h2>{{ $totalGame }}</h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon category-icon">📁</div>
        <div>
            <p>Total Kategori</p>
            <h2>{{ $totalKategori }}</h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon user-icon">👥</div>
        <div>
            <p>Total User</p>
            <h2>{{ $totalUser }}</h2>
        </div>
    </div>

</div>

<div class="dashboard-content">

    <div class="dashboard-panel">

        <div class="panel-heading">
            <h2>Game Terbaru</h2>
            <a href="#">Lihat Semua</a>
        </div>

        <div class="recent-game-list">

            @forelse ($gameTerbaru as $game)

                <div class="recent-game-item">

                    @if ($game->cover)
                        <img
                            src="{{ asset('storage/' . $game->cover) }}"
                            class="recent-game-cover"
                            alt="{{ $game->nama_game }}"
                        >
                    @else
                        <div class="recent-game-cover default-cover cover-1"></div>
                    @endif

                    <div class="recent-game-info">
                        <h3>{{ $game->nama_game }}</h3>
                        <p>
                            {{ $game->category->nama_category ?? 'Tanpa kategori' }}
                        </p>
                    </div>

                </div>

            @empty
                <p class="empty-games">Belum ada game yang ditambahkan.</p>
            @endforelse

        </div>

    </div>

    <div class="dashboard-panel">

        <div class="panel-heading">
            <h2>Statistik Pengunjung</h2>
            <a href="#">7 Hari Terakhir</a>
        </div>

        <div class="visitor-chart">

            <div class="chart-y-labels">
                <span>100</span>
                <span>75</span>
                <span>50</span>
                <span>25</span>
                <span>0</span>
            </div>

            <div class="chart-area">

                <svg class="chart-svg" viewBox="0 0 400 190"
                     preserveAspectRatio="none">

                    <line x1="0" y1="10" x2="400" y2="10"
                          class="chart-grid-line"/>

                    <line x1="0" y1="52" x2="400" y2="52"
                          class="chart-grid-line"/>

                    <line x1="0" y1="95" x2="400" y2="95"
                          class="chart-grid-line"/>

                    <line x1="0" y1="137" x2="400" y2="137"
                          class="chart-grid-line"/>

                    <line x1="0" y1="180" x2="400" y2="180"
                          class="chart-grid-line"/>

                    <polyline
                        points="0,140 65,110 130,125 195,65 260,90 325,35 400,55"
                        class="chart-line"
                    />

                    <circle cx="0" cy="140" r="4" class="chart-point"/>
                    <circle cx="65" cy="110" r="4" class="chart-point"/>
                    <circle cx="130" cy="125" r="4" class="chart-point"/>
                    <circle cx="195" cy="65" r="4" class="chart-point"/>
                    <circle cx="260" cy="90" r="4" class="chart-point"/>
                    <circle cx="325" cy="35" r="4" class="chart-point"/>
                    <circle cx="400" cy="55" r="4" class="chart-point"/>

                </svg>

                <div class="chart-x-labels">
                    <span>Sen</span>
                    <span>Sel</span>
                    <span>Rab</span>
                    <span>Kam</span>
                    <span>Jum</span>
                    <span>Sab</span>
                    <span>Min</span>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
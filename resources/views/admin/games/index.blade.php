@extends('layouts.admin')

@section('content')

<div class="game-page">

    <div class="game-page-header">
        <div>
            <h1>Kelola Game</h1>
            <p>Kelola data game yang tersedia.</p>
        </div>

        <a href="{{ route('admin.games.create') }}" class="game-add-button">
            <span>＋</span> Tambah Game
        </a>
    </div>

    @if (session('success'))
        <div class="game-alert">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.games.index') }}" method="GET"
          class="game-search">
        <span>⌕</span>
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari game..."
        >
        <button type="submit">Cari</button>
    </form>

    <div class="game-table-wrapper">
        <table class="game-table">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Nama Game</th>
                    <th>Kategori</th>
                    <th>Rating</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($games as $game)
                    <tr>
                        <td>
                            @if ($game->cover)
                                <img
                                    src="{{ asset('storage/' . $game->cover) }}"
                                    class="game-cover"
                                    alt="{{ $game->nama_game }}"
                                >
                            @else
                                <div class="game-cover game-cover-empty"></div>
                            @endif
                        </td>

                        <td class="game-name">
                            {{ $game->nama_game }}
                        </td>

                        <td>
                            <span class="game-category">
                                {{ $game->category->nama_category ?? '-' }}
                            </span>
                        </td>

                        <td class="game-rating">
                            <span>★</span>
                            {{ number_format((float) $game->rating, 1) }}
                        </td>

                        <td>
                            <div class="game-actions">
                                <a
                                    href="{{ route('admin.games.edit', $game->id_game) }}"
                                    class="game-edit-button"
                                    title="Edit"
                                >✎</a>

                                <form
                                    action="{{ route('admin.games.destroy', $game->id_game) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus game ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="game-delete-button"
                                        title="Hapus"
                                    >▣</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="game-empty">
                            @if (request('search'))
                                Game yang dicari tidak ditemukan.
                            @else
                                Belum ada game. Silakan tambahkan game baru.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="game-pagination">
        {{ $games->links() }}
    </div>

</div>

@endsection

@extends('layouts.admin')

@section('content')

<div class="category-page">

    <div class="category-header">
        <div>
            <h1>Kelola Kategori</h1>
            <p>Kelola kategori game yang tersedia.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="category-add-btn">
            + Tambah Kategori
        </a>
    </div>

    @if (session('success'))
        <div class="category-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="category-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="category-alert error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.categories.index') }}" method="GET"
        class="category-search">
        <span>⌕</span>
        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari kategori..."
        >
        <button type="submit">Cari</button>
    </form>

    <div class="category-table-wrapper">
        <table class="category-table">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Jumlah Game</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>
                            <div class="category-name">
                                <div class="category-icon">
                                    @php
                                        $icons = [
                                            'Adventure' => '🎮',
                                            'RPG' => '⚔️',
                                            'Racing' => '🏁',
                                            'Simulation' => '⬡',
                                            'Action' => '⚡',
                                        ];
                                    @endphp

                                    {{ $icons[$category->nama_category] ?? '🎮' }}
                                </div>

                                <strong>{{ $category->nama_category }}</strong>
                            </div>
                        </td>

                        <td>{{ $category->games_count }} Game</td>

                        <td>{{ $category->deskripsi ?? '-' }}</td>

                        <td>
                            <div class="category-actions">
                                <a
                                    href="{{ route('admin.categories.edit', $category->id_category) }}"
                                    class="category-edit-btn"
                                    title="Edit"
                                >✎</a>

                                <form
                                    action="{{ route('admin.categories.destroy', $category->id_category) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="category-delete-btn"
                                        title="Hapus"
                                    >▣</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="category-empty">
                            Belum ada kategori yang tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="category-pagination">
        {{ $categories->links() }}
    </div>

</div>

@endsection

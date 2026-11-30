
@extends('layouts.admin')

@section('content')

<div class="game-page">

    <div class="game-page-header">
        <div>
            <h1>Edit Game</h1>
            <p>Perbarui informasi game.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="game-alert-error">
            Periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <form action="{{ route('admin.games.update', $game->id_game) }}"
          method="POST"
          enctype="multipart/form-data"
          class="add-game-form">

        @csrf
        @method('PUT')

        {{-- UPLOAD COVER --}}
        <div class="upload-game-area">

            <label for="cover" class="upload-game-box">
                <div id="upload-preview">

                    @if ($game->cover)
                        <img
                            src="{{ asset('storage/' . $game->cover) }}"
                            class="upload-preview-image"
                            alt="Cover {{ $game->nama_game }}"
                        >
                        <strong>Ganti Gambar</strong>
                        <small>Upload gambar baru</small>
                    @else
                        <span class="upload-image-icon">▧</span>
                        <strong>Upload Gambar</strong>
                        <small>PNG, JPG maks 2 MB</small>
                    @endif

                </div>
            </label>

            <input
                type="file"
                name="cover"
                id="cover"
                accept="image/png,image/jpeg,image/webp"
                hidden
            >

            @error('cover')
                <small class="game-error">{{ $message }}</small>
            @enderror

        </div>

        {{-- FORM INPUT --}}
        <div class="game-fields">

            <div class="form-group">
                <label>Nama Game <span>*</span></label>

                <input
                    type="text"
                    name="nama_game"
                    value="{{ old('nama_game', $game->nama_game) }}"
                    placeholder="Masukkan nama game..."
                    required
                >

                @error('nama_game')
                    <small class="game-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Kategori <span>*</span></label>

                <select name="id_category" required>
                    <option value="">Pilih kategori</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id_category }}"
                            @selected(old('id_category', $game->id_category) == $category->id_category)
                        >
                            {{ $category->nama_category }}
                        </option>
                    @endforeach
                </select>

                @error('id_category')
                    <small class="game-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi <span>*</span></label>

                <textarea
                    name="deskripsi"
                    rows="4"
                    placeholder="Deskripsi game..."
                    required
                >{{ old('deskripsi', $game->deskripsi) }}</textarea>

                @error('deskripsi')
                    <small class="game-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Rating <span>*</span></label>

                <input
                    type="number"
                    name="rating"
                    value="{{ old('rating', $game->rating) }}"
                    min="0"
                    max="5"
                    step="0.1"
                    placeholder="Contoh: 4.8"
                    required
                >

                @error('rating')
                    <small class="game-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Link Itch.io</label>

                <input
                    type="url"
                    name="link_itchio"
                    value="{{ old('link_itchio', $game->link_itchio) }}"
                    placeholder="https://nama-game.itch.io"
                >

                @error('link_itchio')
                    <small class="game-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Link GitHub</label>

                <input
                    type="url"
                    name="link_github"
                    value="{{ old('link_github', $game->link_github) }}"
                    placeholder="https://github.com/username/repository"
                >

                @error('link_github')
                    <small class="game-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- BUTTON --}}
            <div class="game-form-actions">

                <a
                    href="{{ route('admin.games.index') }}"
                    class="game-cancel-button"
                >
                    Batal
                </a>

                <button type="submit" class="game-add-button">
                    Simpan Perubahan
                </button>

            </div>

        </div>

    </form>

</div>

{{-- PREVIEW GAMBAR --}}
<script>
    const coverInput = document.getElementById('cover');
    const uploadPreview = document.getElementById('upload-preview');

    coverInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (event) {
            uploadPreview.innerHTML = `
                <img src="${event.target.result}"
                     class="upload-preview-image">
                <strong>Ganti Gambar</strong>
                <small>${file.name}</small>
            `;
        };

        reader.readAsDataURL(file);
    });
</script>

@endsection


@extends('layouts.admin')

@section('content')

<div class="category-form-page">

    <div class="category-form-header">
        <div>
            <h1>Edit Kategori</h1>
            <p>Perbarui informasi kategori game.</p>
        </div>

        <a href="{{ route('admin.categories.index') }}" class="category-back-btn">
            ← Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="category-alert error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="category-form-card">

        <form
            action="{{ route('admin.categories.update', $category->id_category) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="category-form-group">
                <label for="nama_category">Nama Kategori</label>

                <input
                    type="text"
                    id="nama_category"
                    name="nama_category"
                    value="{{ old('nama_category', $category->nama_category) }}"
                    placeholder="Masukkan nama kategori"
                    required
                >
            </div>

            <div class="category-form-group">
                <label for="deskripsi">Deskripsi Kategori</label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="5"
                    placeholder="Masukkan deskripsi kategori..."
                >{{ old('deskripsi', $category->deskripsi) }}</textarea>
            </div>

            <div class="category-form-buttons">
                <a
                    href="{{ route('admin.categories.index') }}"
                    class="category-cancel-btn"
                >
                    Batal
                </a>

                <button type="submit" class="category-save-btn">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection

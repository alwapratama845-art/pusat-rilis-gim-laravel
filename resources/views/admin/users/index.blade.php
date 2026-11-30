
@extends('layouts.admin')

@section('content')

<div class="category-page">

    {{-- HEADER --}}
    <div class="category-header">
        <div>
            <h1>Kelola User</h1>
            <p>Kelola akun pengguna yang terdaftar di Pusat Rilis Gim.</p>
        </div>

        <button type="button" class="category-add-btn" onclick="bukaModalTambah()">
            + Tambah User
        </button>
    </div>

    {{-- PESAN --}}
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

    {{-- STATISTIK --}}
    <div class="user-statistics">

        <div class="user-stat-card">
            <div class="user-stat-icon">♙</div>
            <div>
                <p>Total User</p>
                <h2>{{ $totalUser }}</h2>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-icon admin">♛</div>
            <div>
                <p>Administrator</p>
                <h2>{{ $totalAdmin }}</h2>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-icon regular">♧</div>
            <div>
                <p>Pengguna Biasa</p>
                <h2>{{ $totalPengguna }}</h2>
            </div>
        </div>

    </div>

    {{-- PENCARIAN --}}
    <form action="{{ route('admin.users.index') }}" method="GET"
          class="category-search">
        <span>⌕</span>

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama atau email..."
        >

        <button type="submit">Cari</button>
    </form>

    {{-- TABEL --}}
    <div class="category-table-wrapper">

        <table class="category-table">

            <thead>
                <tr>
                    <th>Foto Profil</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tanggal Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($users as $user)

                    <tr>

                        {{-- FOTO PROFIL --}}
                        <td>
                            <div class="user-avatar">
                                @if ($user->foto_profil)
                                    <img
                                        src="{{ asset('storage/' . $user->foto_profil) }}"
                                        alt="Foto {{ $user->name }}"
                                    >
                                @else
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                @endif
                            </div>
                        </td>

                        {{-- NAMA --}}
                        <td>
                            <strong>{{ $user->name }}</strong>
                        </td>

                        {{-- EMAIL --}}
                        <td>{{ $user->email }}</td>

                        {{-- ROLE --}}
                        <td>
                            <span class="user-role {{ $user->role }}">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>

                        {{-- TANGGAL BERGABUNG --}}
                        <td>
                            {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div class="category-actions">

                                <button
                                    type="button"
                                    class="category-edit-btn"
                                    title="Edit"
                                    onclick="bukaModalEdit(
                                        {{ $user->id }},
                                        {{ Js::from($user->name) }},
                                        {{ Js::from($user->email) }},
                                        {{ Js::from($user->role) }}
                                    )"
                                >✎</button>

                                <form
                                    action="{{ route('admin.users.destroy', $user->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus user ini?')"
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
                        <td colspan="6" class="category-empty">
                            Belum ada pengguna yang tersedia.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="category-pagination">
        {{ $users->links() }}
    </div>

</div>


{{-- MODAL TAMBAH USER --}}
<div class="user-modal" id="modalTambah">

    <div class="user-modal-content">

        <div class="user-modal-header">
            <div>
                <h2>Tambah User</h2>
                <p>Tambahkan akun pengguna baru.</p>
            </div>

            <button type="button" onclick="tutupModal('modalTambah')">×</button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="user-form-group">
                <label>Foto Profil</label>
                <input type="file" name="foto_profil" accept="image/*">
            </div>

            <div class="user-form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="user-form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email" required>
            </div>

            <div class="user-form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter" required>
            </div>

            <div class="user-form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="user">Pengguna Biasa</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>

            <div class="user-modal-buttons">
                <button type="button" class="category-cancel-btn"
                        onclick="tutupModal('modalTambah')">
                    Batal
                </button>

                <button type="submit" class="category-save-btn">
                    + Tambah User
                </button>
            </div>

        </form>

    </div>

</div>


{{-- MODAL EDIT USER --}}
<div class="user-modal" id="modalEdit">

    <div class="user-modal-content">

        <div class="user-modal-header">
            <div>
                <h2>Edit User</h2>
                <p>Perbarui informasi akun pengguna.</p>
            </div>

            <button type="button" onclick="tutupModal('modalEdit')">×</button>
        </div>

        <form id="formEdit" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="user-form-group">
                <label>Foto Profil Baru</label>
                <input type="file" name="foto_profil" accept="image/*">
            </div>

            <div class="user-form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" id="editNama" required>
            </div>

            <div class="user-form-group">
                <label>Email</label>
                <input type="email" name="email" id="editEmail" required>
            </div>

            <div class="user-form-group">
                <label>Password Baru</label>
                <input type="password" name="password"
                       placeholder="Kosongkan jika tidak ingin mengubah">
            </div>

            <div class="user-form-group">
                <label>Role</label>
                <select name="role" id="editRole" required>
                    <option value="user">Pengguna Biasa</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>

            <div class="user-modal-buttons">
                <button type="button" class="category-cancel-btn"
                        onclick="tutupModal('modalEdit')">
                    Batal
                </button>

                <button type="submit" class="category-save-btn">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>


{{-- JAVASCRIPT MODAL --}}
<script>
    function bukaModalTambah() {
        document.getElementById('modalTambah').classList.add('show');
    }

    function bukaModalEdit(id, nama, email, role) {
        document.getElementById('formEdit').action = '/admin/users/' + id;
        document.getElementById('editNama').value = nama;
        document.getElementById('editEmail').value = email;
        document.getElementById('editRole').value = role;

        document.getElementById('modalEdit').classList.add('show');
    }

    function tutupModal(id) {
        document.getElementById(id).classList.remove('show');
    }

    document.querySelectorAll('.user-modal').forEach(function(modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.classList.remove('show');
            }
        });
    });
</script>

@endsection

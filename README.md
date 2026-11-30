# Pusat Rilis Gim

## Tentang Project

Pusat Rilis Gim adalah website yang dibuat untuk menampilkan berbagai informasi tentang game. Melalui website ini, pengguna bisa melihat daftar game, mencari game, melihat detail game, dan menambahkan game ke daftar favorit.

Website ini dibuat untuk memenuhi tugas ASAS.

## Fitur

- Login dan Register
- Mengelola data game
- Mengelola kategori game
- Melihat daftar game
- Mencari game
- Melihat detail game
- Membuka link itch.io dan GitHub
- Menambahkan dan menghapus game favorit
- Mengelola profil pengguna

## Teknologi

- Laravel 12
- PHP
- PostgreSQL
- HTML
- CSS
- JavaScript

## Database

Website ini menggunakan PostgreSQL untuk menyimpan data pengguna, game, kategori, dan data lainnya.

File backup database dapat ditemukan di:

`database/dump.sql`

## Cara Menjalankan Website

1. Clone repository dari GitHub.
2. Buka folder project melalui terminal.
3. Install dependency:

```bash
composer install
npm install
```

4. Salin `.env.example` menjadi `.env`.
5. Atur koneksi database PostgreSQL di file `.env`.
6. Buat application key:

```bash
php artisan key:generate
```

7. Pastikan database sudah disiapkan dan datanya sudah di-restore jika menggunakan `dump.sql`.
8. Jalankan website:

```bash
php artisan serve
```

9. Jalankan frontend:

```bash
npm run dev
```

Website dapat dibuka melalui `http://127.0.0.1:8000`.

## Struktur Folder

```text
project/
├── app/
├── database/
│   ├── factories/
│   ├── migrations/
│   ├── seeders/
│   └── dump.sql
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## Penutup

Project Pusat Rilis Gim dibuat sebagai salah satu tugas ASAS. Dengan adanya website ini, pengguna dapat melihat dan memperoleh informasi mengenai game yang tersedia.
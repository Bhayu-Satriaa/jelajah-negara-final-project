# JelajahNegara — Proyek Akhir Pemrograman Web Lanjut

Aplikasi Laravel untuk mencari data negara dari **REST Countries** lalu menyimpannya ke daftar perjalanan pribadi.

## Anggota Kelompok

| Nama | NIM | Peran |
|------|-----|-------|
| (isi) | (isi) | Ketua / Integrator |
| (isi) | (isi) | Database |
| (isi) | (isi) | Integrasi API |
| (isi) | (isi) | CRUD & Validasi |
| (isi) | (isi) | Keamanan |
| (isi) | (isi) | File & API Sendiri |

## API yang Dipakai

- REST Countries (versi 5) — https://restcountries.com/docs
- Endpoint: `https://api.restcountries.com/`
- Autentikasi: `Authorization: Bearer <API_KEY>` di header.
  Daftar gratis di https://restcountries.com/sign-up, lalu isi `RESTCOUNTRIES_KEY` di `.env`.
- **Catatan:** versi lama (v3.1) sudah dimatikan oleh penyedianya. Key demo `rc_live_demo`
  hanya mengembalikan contoh data Kanada, jadi untuk data asli wajib pakai API key gratis.

## Langkah Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_DATABASE=jelajah_negara
DB_USERNAME=root
DB_PASSWORD=

RESTCOUNTRIES_URL=https://api.restcountries.com/
RESTCOUNTRIES_KEY=isi_api_key_gratis_anda
```

Buat database `jelajah_negara` di MySQL/Laragon sebelum `migrate`.

## Akun Uji

| Role | Email | Password |
|------|-------|----------|
| admin | admin@jelajah.test | password |
| user | user@jelajah.test | password |

## Fitur

- [x] Struktur MVC, semua halaman lewat Controller, named route
- [x] Layout Blade + partial navbar + `_form.blade.php`
- [x] 4 tabel (`users`, `daftar`, `negara`, `kunjungan`), 3 foreign key
- [x] Model & relasi Eloquent (`hasMany`, `belongsTo`) + `with()` bebas N+1
- [x] CRUD 3 entitas: daftar perjalanan, negara, kunjungan
- [x] Validasi pesan Bahasa Indonesia, `old()`, flash sukses/gagal, konfirmasi hapus
- [x] Register, login, logout; halaman olah data wajib login
- [x] 2 role (admin, user), middleware `role`, Gate `kelola-daftar` & `kelola-negara`, halaman 403
- [x] Upload foto negara (JPG/PNG maks 2 MB), disk public, file lama dihapus saat diganti
- [x] API sendiri: `GET /api/negara` dan `GET /api/negara/{id}` dengan API Resource (200/404)
- [x] Konsumsi REST Countries via Guzzle di `App\Services\CountryService`, URL & key di `.env` + `config/services.php`, timeout, try/catch `GuzzleException`, pesan ramah
- [x] Alur API ke database: cari negara → simpan ke daftar → edit catatan/status/foto → catat kunjungan
- [x] Bonus: cache hasil pencarian dengan `Cache::remember` (10 menit)

## Endpoint API Milik Sendiri

- `GET /api/negara` — daftar semua negara tersimpan (200)
- `GET /api/negara/{id}` — detail satu negara (200) / JSON 404 jika tidak ada

## Demo Online (Vercel)

- URL: https://jelajah-negara.vercel.app
- Login: `user@jelajah.test` / `password` atau `admin@jelajah.test` / `password`
- API: https://jelajah-negara.vercel.app/api/negara dan `/api/negara/{id}`

Catatan Vercel:
- Vercel menjalankan Laravel lewat `vercel-php` + snapshot SQLite (`database/demo.sqlite`, isi sama dengan seeder).
- Halaman baca, login, cari negara (API eksternal), dan CRUD berjalan, tetapi **perubahan data di Vercel bersifat sementara** (disimpan di `/tmp` per instance; hilang saat instance dingin/redeploy). Untuk data permanen pakai MySQL publik.
- Upload foto di Vercel memakai **Vercel Blob** (store `jelajah-negara-blob`, env `BLOB_READ_WRITE_TOKEN` otomatis dari Vercel): file tersimpan persisten di Blob, URL-nya disimpan di kolom `negara.foto`, foto lama dihapus dari Blob saat diganti.
- Catatan: database Vercel tetap snapshot SQLite sementara per instance, jadi referensi foto di database bisa kembali ke snapshot saat instance dingin/redeploy (file fotonya sendiri tetap ada di Blob). Untuk data yang benar-benar permanen di Vercel, pakai MySQL publik (TiDB/Aiven).
- Di lokal (tanpa env `BLOB_READ_WRITE_TOKEN`), upload tetap memakai disk `public` seperti biasa.

Langkah deploy ulang:

```bash
composer install --no-dev --optimize-autoloader
php tests/setup_demo_sqlite.php
php tests/make_demo_sqlite.php
vercel deploy --prod --yes
```

`composer install` biasa (dengan dev) sebelum deploy akan memunculkan error `PailServiceProvider not found`; jalankan `--no-dev` dulu atau hapus `bootstrap/cache/packages.php` sebelum upload.

## Struktur Tabel (ERD ringkas)

```
users (1) ──── (N) daftar (1) ──── (N) negara (1) ──── (N) kunjungan
```

- `users`: id, name, email, password, role
- `daftar`: id, user_id, nama_daftar, deskripsi
- `negara`: id, daftar_id, kode, nama, ibu_kota, bendera, region, populasi, mata_uang, status, catatan, foto
- `kunjungan`: id, negara_id, tanggal, rating, catatan

Gambar ERD lengkap: `docs/erd.png` (sumber: `docs/erd.html`).

Panduan implementasi fitur per peran: `docs/Panduan-Fitur-Per-Role.pdf` (sumber: `docs/panduan-per-role.html`).

## Screenshot

Ada di folder `docs/screenshots/`:

1. `01-login.png`
2. `02-dashboard.png`
3. `03-daftar-index.png`
4. `04-daftar-detail.png`
5. `05-cari-negara.png`
6. `06-negara-tersimpan.png`
7. `07-kunjungan.png`
8. `08-admin-pengguna.png`

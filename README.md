# FlipPlay REST API (Laravel 12) + Frontend - Modul 6

Demo Praktikum Pemrograman Web.

## Deskripsi Proyek

FlipPlay adalah aplikasi pengelolaan media yang terdiri dari REST API (Laravel 12) dan
frontend HTML/CSS/JavaScript murni. Pengguna dapat mendaftar, login, melihat media, dan
mengelola koleksi pribadi. Creator dapat mengelola konten melalui Creator Studio,
termasuk mengunggah thumbnail.

Fitur dasar:
- Autentikasi JWT (register, login, profil, logout)
- Hak akses berdasarkan role (`user` dan `creator`)
- Daftar dan detail media dengan pencarian serta filter
- Koleksi pribadi pengguna
- Creator Studio (CRUD konten dan upload thumbnail)

## Fitur Baru (Development Challenge UAP)

| Fitur | Deskripsi | File/endpoint terkait |
|---|---|---|
| [creator mode] | [hanya kreator yang nantinya dapat mengedit, menghapus da menambahkan media baru] |

## Fitur Belum Selesai / Kendala

Tidak ada kendala yang diketahui.

## Frontend (Modul 6)

Frontend HTML/CSS/JavaScript murni ada di folder `frontend/`, tanpa proses build.
Jalankan **setelah backend aktif**, di terminal kedua:

```bash
php -S 127.0.0.1:5500 -t frontend
```

Buka http://127.0.0.1:5500 (Live Server pada port 5500 juga bisa).

- Alamat API diatur di `frontend/config.js`.
- Alamat frontend yang diizinkan CORS diatur lewat `FRONTEND_URL` di `.env`, lalu `php artisan config:clear`.
- Dokumentasi endpoint: [API.md](API.md). Postman: `FlipPlay-API.postman_collection.json`.
- Akun demo: user `aira@email.com` / `12345678`, creator `creator@flipplay.com` / `creator123`.

## Cara menjalankan

```bash
# 1. Buat database kosong "flipplay" (HeidiSQL / phpMyAdmin), lalu:
copy .env.example .env                # Linux/Mac: cp .env.example .env
composer install
php artisan key:generate

# 2. Install package JWT + buat secret key
composer require php-open-source-saver/jwt-auth
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret

# 3. Tabel + data awal (user, creator, media)
php artisan migrate:fresh --seed

# 4. Agar file upload bisa dibuka lewat URL
php artisan storage:link

# 5. Jalankan -> http://127.0.0.1:8000
php artisan serve
```

> Ketik perintah `vendor:publish` secara manual (jangan copy-paste dari PDF) agar tanda `--` dan kutipnya benar.

Pengujian: import **`FlipPlay-API.postman_collection.json`** ke Postman, lalu jalankan folder 1 (AUTH) terlebih dahulu
agar `user_token` dan `creator_token` tersimpan otomatis. Folder 8 (LOGOUT) jalankan paling akhir.

## Akun dari seeder

| Role | Email | Password |
|---|---|---|
| user | `aira@email.com` | `12345678` |
| user | `budi@email.com` | `12345678` |
| **creator** | `creator@flipplay.com` | `creator123` |

Akun creator hanya bisa dibuat lewat seeder (`CreatorSeeder`). Register selalu menghasilkan role `user`.

## Peta endpoint

Base URL: `http://127.0.0.1:8000/api` - kirim header `Accept: application/json`.
Token dikirim lewat header `Authorization: Bearer <token>`.

### Public (tanpa token)

| Method | Endpoint | Fungsi | Status |
|---|---|---|---|
| POST | `/auth/register` | Daftar (role otomatis `user`) | 201 / 422 |
| POST | `/auth/login` | Login, mengembalikan token | 200 / 401 / 422 |
| GET | `/media` | Daftar media + filter `search`, `aura`, `type`, `per_page` | 200 / 422 |
| GET | `/media/{media}` | Detail media | 200 / 404 |

### Protected - semua yang login (user & creator), middleware `auth:api`

| Method | Endpoint | Fungsi | Status |
|---|---|---|---|
| GET | `/auth/me` | Profil pengguna yang login | 200 / 401 |
| POST | `/auth/logout` | Logout, token masuk blacklist | 200 / 401 |
| GET | `/users/{user}/collection` | Lihat koleksi **sendiri** | 200 / 403 |
| POST | `/users/{user}/collection` | Tambah media ke koleksi `{"media_id": 4}` | 201 / 403 / 409 / 422 |
| DELETE | `/users/{user}/collection/{media}` | Hapus media dari koleksi | 200 / 403 / 404 |

### Khusus creator - middleware `auth:api` lalu `role:creator`

| Method | Endpoint | Fungsi | Status |
|---|---|---|---|
| GET | `/creator/media` | Creator Studio: daftar konten | 200 |
| GET | `/creator/media/{media}` | Creator Studio: detail konten | 200 / 404 |
| POST | `/creator/media` | Tambah konten (+ upload `thumbnail`) | 201 / 422 |
| PATCH | `/creator/media/{media}` | Ubah konten (dengan file: POST + `_method=PATCH`) | 200 / 404 / 422 |
| DELETE | `/creator/media/{media}` | Hapus konten + file thumbnail | 200 / 404 |
| GET, PATCH, DELETE | `/users`, `/users/{user}` | Manajemen pengguna | 200 / 404 / 422 |

Penolakan: **401** = belum login / token tidak valid / token sudah logout (ditolak `auth:api`),
**403** = sudah login tetapi role tidak berhak (ditolak `role`).

## Upload thumbnail

- Field form-data: `thumbnail` (tipe **File**). Genre dikirim sebagai `genres[]` (boleh diulang).
- Validasi: `nullable | image | mimes:jpg,jpeg,png,webp | max:2048` (maksimal 2 MB).
- Disimpan di disk **public** -> `storage/app/public/thumbnails`; database hanya menyimpan path.
- Respons memuat `thumbnail` (path) dan `thumbnail_url` (URL yang bisa dibuka di browser, butuh `storage:link`).

## Struktur kode yang ditambah/diubah

```
app/Http/Controllers/AuthController.php        register, login, me, logout
app/Http/Middleware/CheckRole.php              middleware role (alias "role" di bootstrap/app.php)
app/Http/Requests/RegisterRequest.php, LoginRequest.php, StoreMediaRequest.php (+ aturan thumbnail)
app/Http/Controllers/MediaController.php       store/update/destroy menangani file thumbnail
app/Http/Controllers/UserController.php        koleksi hanya milik sendiri; store diganti register
app/Models/User.php                            Authenticatable + JWTSubject, role tidak di $fillable
database/migrations/2026_12_10_*               kolom password+role (users), thumbnail (media)
database/seeders/CreatorSeeder.php             akun creator
routes/api.php                                 public / protected / creator (route group)
config/auth.php                                guard "api" (driver jwt)
```

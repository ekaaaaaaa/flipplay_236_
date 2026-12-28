# Dokumentasi Endpoint FlipPlay

Base URL: `http://127.0.0.1:8000/api`. Protected route memakai `Authorization: Bearer <token>`.

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | /auth/register | Tidak | - | Daftar akun (role otomatis user) |
| POST | /auth/login | Tidak | - | Login, mengembalikan token JWT |
| GET | /auth/me | Ya | user, creator | Profil pengguna login |
| POST | /auth/logout | Ya | user, creator | Logout, token di-blacklist |
| GET | /media | Tidak | - | Daftar konten (search, aura, type, per_page, page) |
| GET | /media/{media} | Tidak | - | Detail konten |
| GET | /users/{user}/collection | Ya | pemilik koleksi | Lihat koleksi sendiri |
| POST | /users/{user}/collection | Ya | pemilik koleksi | Tambah ke koleksi (media_id) |
| DELETE | /users/{user}/collection/{media} | Ya | pemilik koleksi | Hapus dari koleksi |
| GET | /creator/media | Ya | creator | Daftar konten di Creator Studio |
| GET | /creator/media/{media} | Ya | creator | Detail konten |
| POST | /creator/media | Ya | creator | Tambah konten + upload thumbnail |
| PATCH | /creator/media/{media} | Ya | creator | Ubah konten (dengan file: POST + _method=PATCH) |
| DELETE | /creator/media/{media} | Ya | creator | Hapus konten + thumbnail |
| GET | /users | Ya | creator | Daftar pengguna |
| GET | /users/{user} | Ya | creator | Detail pengguna |
| PATCH | /users/{user} | Ya | creator | Ubah pengguna |
| DELETE | /users/{user} | Ya | creator | Hapus pengguna |

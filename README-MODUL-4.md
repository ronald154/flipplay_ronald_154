# FlipPlay - Demo Modul 4 (Laravel 12 REST API)

Lanjutan FlipPlay Modul 3 (simulasi OOP terminal) menjadi REST API dengan database.
Entitas **Media** (Anime/Manga di Modul 3 -> kolom `type`) dan **User/Pengguna** (koleksi media),
dihubungkan relasi **many-to-many** lewat pivot table `media_user`.

## Menjalankan
```bash
composer install
cp .env.example .env        # lewati jika .env sudah ada
php artisan key:generate
touch database/database.sqlite   # jika memakai SQLite dan file belum ada
php artisan migrate:fresh --seed
php artisan route:list --path=api
php artisan serve
```
Import `FlipPlay-Laravel-Modul4.postman_collection.json` ke Postman (variable `base_url` = `http://127.0.0.1:8000/api`).

## Endpoint
| Method | Endpoint | Fungsi | Status |
|---|---|---|---|
| GET | /api/media?search=&type= | Daftar media (pagination 10, cari judul, filter jenis, eager loading) | 200 |
| GET | /api/media/{media} | Detail media + pengguna yang mengoleksi | 200 / 404 |
| POST | /api/media | Tambah media (Form Request) | 201 / 422 |
| PATCH | /api/media/{media} | Ubah sebagian data media | 200 / 404 / 422 |
| DELETE | /api/media/{media} | Hapus media | 200 / 404 |
| GET | /api/users | Daftar pengguna | 200 |
| POST | /api/users | Tambah pengguna | 201 / 422 |
| GET | /api/users/{user} | Pengguna + koleksi media | 200 / 404 |
| GET | /api/users/{user}/collection | Koleksi media pengguna | 200 |
| POST | /api/users/{user}/collection | Custom action: attach media `{ "media_id": 1 }` | 201 / 409 / 422 |
| DELETE | /api/users/{user}/collection/{media} | Custom action: detach media | 200 / 404 |

## Pemetaan Rubrik
| Aspek | Bobot | Letak di proyek |
|---|---|---|
| CRUD lengkap + status code tepat | 20 | `MediaController`, `routes/api.php` |
| Eloquent Relationship | 20 | migration `media` & `media_user`, `Media::users()`, `User::media()`, `with('users')` / `load()` |
| Form Request & error 422 | 15 | `StoreMediaRequest` (required vs sometimes, unique), `StoreUserRequest`, `AddToCollectionRequest` |
| API Resource + whenLoaded | 10 | `MediaResource`, `UserResource` |
| Custom action attach/detach | 10 | `UserController::addToCollection / removeFromCollection` |
| Pengujian Postman happy + failure | 5 | `FlipPlay-Laravel-Modul4.postman_collection.json` |

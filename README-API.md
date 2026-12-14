# Dokumentasi API Artikel (Praktikum 12)

Base URL: `http://localhost/Lab10Web/api/artikel.php`

| Method | URL | Auth | Body (JSON) | Sukses | Error |
|--------|-----|------|-------------|--------|-------|
| GET | `/api/artikel.php` | Tidak | - | 200 `{success,data[]}` | 500 |
| POST | `/api/artikel.php` | Login + CSRF | `{judul,isi}` | 201 `{success,message,id}` | 400, 401, 403, 500 |
| PUT | `/api/artikel.php?id=5` | Login + CSRF | `{judul,isi}` | 200 `{success,message}` | 400, 401, 403, 404 |
| DELETE | `/api/artikel.php?id=5` | Login + CSRF | - | 200 `{success,message}` | 400, 401, 403, 404 |
| lainnya | - | - | - | - | 405 |

Header untuk request tulis: `Content-Type: application/json` dan `X-CSRF-Token: <token dari meta csrf-token>`.

Contoh response GET:
```json
{"success":true,"data":[{"id":1,"judul":"Belajar API","isi":"..."}]}
```

## Cara menjalankan
1. Jalankan Apache dan MySQL (XAMPP/Laragon).
2. Pastikan project berada di `htdocs/Lab10Web` dan database/tabel `artikel` tersedia.
3. Login lewat modul auth (Praktikum 11).
4. Buka `http://localhost/Lab10Web/index.php?page=artikel/api-demo` (sesuaikan pola route Anda).
5. Uji endpoint di `http://localhost/Lab10Web/api/artikel.php`.

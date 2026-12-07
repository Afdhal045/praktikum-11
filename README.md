# Lab10Web - Praktikum 11: Autentikasi & Manajemen Sesi PHP

## Struktur
class/{Database,Form,Auth}.php, module/{artikel,auth,dashboard,profil,admin}, template/{header,sidebar,footer}.php, config.php, index.php, .htaccess

## Konfigurasi database
1. Buat database & tabel `users` dari Praktikum 10, atur kredensial di `config.php`.
2. Jalankan `sql/praktikum11.sql`.

## Skema tabel users
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PK, AI | |
| nama | VARCHAR | |
| email | VARCHAR, UNIQUE | |
| password_hash | VARCHAR(255) | hasil password_hash() |
| role | VARCHAR(20) | default 'user' |

## Daftar route
| Route | Akses |
|---|---|
| /artikel/index | publik |
| /artikel/tambah, /artikel/ubah, /artikel/hapus | login |
| /auth/register, /auth/login | publik |
| /auth/logout | login |
| /dashboard/index, /profil/index | login |
| /admin/kelola | login + role admin |

## Akun uji
- user biasa: registrasi lewat form (password diisi sendiri, tidak dicantumkan)
- admin: registrasi lalu `UPDATE users SET role='admin' WHERE email='admin@example.com';`

## Menjalankan
Letakkan folder di htdocs/www, aktifkan mod_rewrite, nyalakan Apache & MySQL, buka http://localhost/Lab10Web/

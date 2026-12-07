-- Jika tabel users masih KOSONG:
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Pastikan email unik
ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);

-- Jika tabel SUDAH berisi data (migrasi bertahap):
-- ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL,
--                   ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- (isi hash akun lama lewat skrip PHP password_hash(), lalu:)
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- Pengayaan: jadikan satu akun sebagai admin (setelah registrasi lewat form)
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';

<?php
// module/artikel/api-demo.php - halaman pemanggil API (Praktikum 12)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
// Token CSRF untuk request tulis (POST/PUT/DELETE)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

<h2>Daftar Artikel dari API</h2>
<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<h2>Tambah Artikel (tanpa reload)</h2>
<form id="form-artikel">
    <label for="judul">Judul</label>
    <input type="text" id="judul" required>
    <label for="isi">Isi</label>
    <textarea id="isi" required></textarea>
    <button type="submit">Simpan Artikel</button>
</form>
<p id="pesan-api" aria-live="polite"></p>

<script src="/Lab10Web/assets/js/artikel-api.js" defer></script>

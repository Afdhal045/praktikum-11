<?php
// Pemeriksaan ganda di level modul (router juga sudah memeriksa)
Auth::requireRole("admin");
?>
<h2>Kelola Sistem (Admin)</h2>
<p>Halaman ini hanya dapat dibuka oleh pengguna dengan role <b>admin</b>.</p>

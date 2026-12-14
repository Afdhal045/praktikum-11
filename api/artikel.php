<?php
/**
 * api/artikel.php - REST API artikel (Praktikum 12)
 * GET    : daftar artikel (publik)
 * POST   : tambah artikel   (login + CSRF)
 * PUT    : ubah artikel ?id= (login + CSRF)
 * DELETE : hapus artikel ?id= (login + CSRF)
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function jsonResponse(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($method, ['GET', 'POST', 'PUT', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, DELETE');
    jsonResponse(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

// Endpoint tulis: wajib login + token CSRF
if ($method !== 'GET') {
    if (!isset($_SESSION['user'])) {
        jsonResponse(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        jsonResponse(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
    }
}

try {
    $db   = new Database();
    // Butuh method publik getConnection() di class/Database.php (lihat penjelasan).
    $conn = $db->getConnection();

    // ---------- GET ----------
    if ($method === 'GET') {
        $result = $conn->query('SELECT id, judul, isi FROM artikel ORDER BY id DESC');
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        jsonResponse(200, ['success' => true, 'data' => $data]);
    }

    // ---------- POST ----------
    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $judul = trim($input['judul'] ?? '');
        $isi   = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            jsonResponse(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
        }

        $stmt = $conn->prepare('INSERT INTO artikel (judul, isi) VALUES (?, ?)');
        $stmt->bind_param('ss', $judul, $isi);

        if ($stmt->execute()) {
            jsonResponse(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id'      => $stmt->insert_id,
            ]);
        }
        jsonResponse(500, ['success' => false, 'message' => 'Gagal menyimpan artikel']);
    }

    // ---------- PUT & DELETE butuh ID ----------
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        jsonResponse(400, ['success' => false, 'message' => 'ID tidak valid']);
    }

    // ---------- PUT ----------
    if ($method === 'PUT') {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $judul = trim($input['judul'] ?? '');
        $isi   = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            jsonResponse(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
        }

        $stmt = $conn->prepare('UPDATE artikel SET judul = ?, isi = ? WHERE id = ?');
        $stmt->bind_param('ssi', $judul, $isi, $id);
        $stmt->execute();

        // affected_rows = 0 bisa berarti data sama persis; cek keberadaan ID
        $cek = $conn->prepare('SELECT id FROM artikel WHERE id = ?');
        $cek->bind_param('i', $id);
        $cek->execute();
        $cek->store_result();
        if ($cek->num_rows === 0) {
            jsonResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
        }
        jsonResponse(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);
    }

    // ---------- DELETE ----------
    if ($method === 'DELETE') {
        $stmt = $conn->prepare('DELETE FROM artikel WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            jsonResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
        }
        jsonResponse(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    jsonResponse(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}

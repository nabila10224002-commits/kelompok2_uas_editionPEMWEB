<?php
function is_https() { return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'; }
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Lax']);
session_start();
header('X-Frame-Options: DENY'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data:; script-src 'self'");
if (is_https()) header('Strict-Transport-Security: max-age=31536000');
require_once __DIR__ . '/../backend/antrean.php';
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function role() { return $_SESSION['role'] ?? ''; }
function wajib($r) { if (role() !== $r) { header('Location: login.php'); exit; } }
function form($aksi) {
    return '<form method="post" action="router.php?r=' . $aksi . '"><input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function tombol($aksi, $id, $label, $kelas = '', $extra = '') {
    return form($aksi) . "<input type='hidden' name='id' value='" . (int)$id . "'>$extra<button class='btn $kelas'>$label</button></form>";
}
function badge($s) { return "<span class='badge " . strtolower(strtok($s, ' ')) . "'>" . e($s) . "</span>"; }
function kepala($judul) {
    $f = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($judul) . ' - Uno Barbershop</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css"></head><body><header><a class="logo" href="landing.php">UNO BARBERSHOP</a><nav>';
    if (role()) echo '<span>' . e($_SESSION['nama']) . '</span>' . '<form method="post" action="logout.php"><input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">' . '<button class="btn ghost">Keluar</button></form>';
    else echo '<a href="landing.php#gaya">Gaya</a><a href="landing.php#layanan">Layanan</a><a class="btn" href="login.php">Masuk</a>';
    echo '</nav></header>';
    if ($f) echo '<div class="flash" role="status">' . e($f) . '</div>';
}
function kaki() { echo '<footer>Uno Barbershop. Semua jadwal dalam WIB.</footer><script src="assets/js/app.js"></script></body></html>'; }

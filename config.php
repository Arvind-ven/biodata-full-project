<?php
declare(strict_types=1);
// Local XAMPP defaults. Change these only if your database credentials differ.
const DB_HOST = '127.0.0.1';
const DB_NAME = 'biodata_lab';
const DB_USER = 'root';
const DB_PASS = '';
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
}
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    return $pdo;
}
function h(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function check_token(): void {
    if (!hash_equals(token(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403); exit('Invalid form token. Go back, reload and try again.');
    }
}
function signed_in(): bool { return isset($_SESSION['user_id']); }
function require_login(): void { if (!signed_in()) { header('Location: login.php'); exit; } }
function redirect(string $path): never { header('Location: '.$path); exit; }
function current_biodata(): ?array {
    $stmt = db()->prepare('SELECT * FROM biodata WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}
function valid_font(string $s): string { return in_array($s, ['Arial','Georgia','Verdana','Times New Roman'], true) ? $s : 'Arial'; }
function valid_layout(string $s): string { return in_array($s, ['modern','classic','compact'], true) ? $s : 'modern'; }
function valid_color(string $s): string { return preg_match('/^#[0-9a-fA-F]{6}$/D', $s) ? $s : '#244f9e'; }
function page_header(string $title): void {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.h($title).'</title><link rel="stylesheet" href="style.css"></head><body><header class="site"><a href="index.php">Bio-data Studio</a><nav>';
    if (signed_in()) echo '<a href="dashboard.php">Dashboard</a><a href="preview.php">Preview</a><a href="logout.php">Logout</a>';
    else echo '<a href="login.php">Login</a><a href="register.php">Register</a>';
    echo '</nav></header><main class="container">';
}
function page_footer(): void { echo '</main></body></html>'; }

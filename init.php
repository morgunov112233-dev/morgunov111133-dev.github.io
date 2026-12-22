<?php
require __DIR__ . '/config.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'");

const STATUSES = ['new' => 'Новое', 'diag' => 'Рассматривается', 'work' => 'В работе', 'ready' => 'Есть ответ', 'done' => 'Закрыто', 'cancel' => 'Отменено'];

function db(): PDO {
    static $pdo;
    if (!$pdo) {
        $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function post(string $k): string { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }
function money($v): string { return number_format((float)$v, 0, ',', ' ') . ' ₽'; }
function redirect(string $to): void { header("Location: $to"); exit; }

function csrf(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function check_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', post('csrf'))) fail(403);
}
function fail(int $code): void {
    http_response_code($code);
    require dirname(__DIR__) . "/$code.php";
    exit;
}
function user(): ?array {
    if (empty($_SESSION['uid'])) return null;
    static $u;
    $u ??= q('SELECT id, name, email, phone, role FROM users WHERE id = ?', [$_SESSION['uid']])->fetch() ?: null;
    return $u;
}
function require_login(): array { return user() ?? redirect('/login.php'); }
function require_admin(): array { $u = require_login(); if ($u['role'] !== 'admin') fail(403); return $u; }

<?php
require_once __DIR__ . '/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
}
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function db(): PDO {
    return new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}
function validate(array $in, array $programs): array {
    $d = $err = [];
    foreach (['name', 'email', 'company', 'phone', 'team_size', 'interest', 'message'] as $f) {
        $d[$f] = is_string($in[$f] ?? null) ? trim($in[$f]) : '';
        if ($d[$f] === '') $err[$f] = 'This field is required.';
        elseif (strlen($d[$f]) > ($f === 'message' ? 2000 : 150)) $err[$f] = 'This is too long.';
    }
    $free = ['gmail.com','googlemail.com','yahoo.com','yahoo.co.in','outlook.com','hotmail.com','live.com','icloud.com','aol.com','proton.me','protonmail.com','rediffmail.com'];
    if (!isset($err['email'])) {
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err['email'] = 'Enter a valid email address.';
        elseif (in_array(strtolower(substr(strrchr($d['email'], '@'), 1)), $free, true)) $err['email'] = 'Use your work email, not a personal one.';
    }
    if (!isset($err['phone']) && !preg_match('/^\+?[0-9 ()-]{7,20}$/', $d['phone'])) $err['phone'] = 'Enter a valid phone number.';
    if (!isset($err['team_size']) && !in_array($d['team_size'], TEAM_SIZES, true)) $err['team_size'] = 'Choose a team size.';
    if (!isset($err['interest']) && !in_array($d['interest'], array_column($programs, 'title'), true)) $err['interest'] = 'Choose a program.';
    return [$d, $err];
}
const TEAM_SIZES = ['1-10', '11-50', '51-200', '200+'];

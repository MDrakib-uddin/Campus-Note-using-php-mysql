<?php
function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . $path); exit; }
function csrfToken(): string { if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32)); return $_SESSION['_csrf']; }
function verifyCsrf(): void {
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) { http_response_code(419); exit('Invalid form token. Please go back and try again.'); }
}
function flash(string $type, string $message): void { $_SESSION['_flash'] = ['type'=>$type, 'message'=>$message]; }
function takeFlash(): ?array { $f = $_SESSION['_flash'] ?? null; unset($_SESSION['_flash']); return $f; }
function user(): ?array { return $_SESSION['user'] ?? null; }
function requireLogin(): void { if (!user()) redirect('login.php'); }
function requireRole(array $roles): void { requireLogin(); if (!in_array(user()['role'], $roles, true)) { http_response_code(403); exit('You do not have permission to access this page.'); } }
function isAdmin(): bool { return user() && user()['role'] === 'admin'; }
function excerpt(string $s, int $n=120): string { $s = trim(strip_tags($s)); return mb_strlen($s) > $n ? mb_substr($s,0,$n).'…' : $s; }
function currentPage(): string { return basename($_SERVER['PHP_SELF'] ?? 'index.php'); }

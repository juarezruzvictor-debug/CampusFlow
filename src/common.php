<?php
declare(strict_types=1);
require_once __DIR__.'/auth.php';
if (PHP_SAPI !== 'cli' && session_status() !== PHP_SESSION_ACTIVE) {
    session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
}
function h(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function urlTo(string $page): void {
    header('Location: ' . $page, true, 303);
    exit;
}
function startPage(string $title): void {
    require __DIR__ . '/../templates/header.php';
}
function endPage(): void {
    require __DIR__ . '/../templates/footer.php';
}

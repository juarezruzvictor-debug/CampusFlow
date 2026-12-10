<?php
declare(strict_types=1);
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

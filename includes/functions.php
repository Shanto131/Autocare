<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function postString(string $key, int $maxLength = 1000): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) return '';
    $value = trim($value);
    return mb_strlen($value, 'UTF-8') <= $maxLength ? $value : '';
}
function validEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false && mb_strlen($email, 'UTF-8') <= 150;
}
function validPositiveId(mixed $value): ?int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : (int)$id;
}
function validDateTime(string $value): bool
{
    $date = DateTime::createFromFormat('Y-m-d\\TH:i', $value);
    return $date instanceof DateTime && $date->format('Y-m-d\\TH:i') === $value;
}
function setFlash(string $type, string $message): void
{
    if (!in_array($type, ['success','error','warning','info'], true)) $type = 'info';
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function getFlash(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
function formatCurrency(int|float|string|null $amount, string $currency = 'EUR'): string
{
    return number_format(is_numeric($amount) ? (float)$amount : 0.0, 2, '.', ',') . ' ' . $currency;
}
function formatDate(?string $date, string $format = 'd M Y, H:i'): string
{
    if (!$date) return '—';
    try { return (new DateTime($date))->format($format); }
    catch (Exception) { return '—'; }
}
function redirect(string $path): never { header('Location: ' . $path); exit; }
function statusBadgeClass(string $status): string
{
    return match ($status) {
        'Pending' => 'text-bg-warning', 'Approved' => 'text-bg-primary',
        'In Progress' => 'text-bg-info', 'Completed' => 'text-bg-success',
        'Cancelled' => 'text-bg-secondary', default => 'text-bg-dark'
    };
}

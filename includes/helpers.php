<?php
/**
 * Small helper functions used across the whole application:
 * output escaping, reading and validating input, formatting and redirects.
 */

declare(strict_types=1);

/* ---------------------------------------------------------------------
 * Output
 * ------------------------------------------------------------------- */

/**
 * Escapes a value before it is printed in HTML (prevents XSS).
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Full URL path of a page inside /public, for example url('/login.php').
 */
function url(string $path = ''): string
{
    return BASE_URL . $path;
}

/**
 * Full URL path of a file inside /public/assets, for example asset('css/base.css').
 */
function asset(string $path): string
{
    return BASE_URL . '/assets/' . $path;
}

/* ---------------------------------------------------------------------
 * Requests and responses
 * ------------------------------------------------------------------- */

function isPostRequest(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/**
 * Sends the browser to another page and stops the script.
 */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/**
 * Stops the script with an HTTP error code and a short message,
 * for example abortWith(404, 'Vehicle not found.').
 */
function abortWith(int $statusCode, string $message): never
{
    http_response_code($statusCode);
    exit($message);
}

/* ---------------------------------------------------------------------
 * Reading input
 * ------------------------------------------------------------------- */

/**
 * Reads a text field from a submitted form (POST).
 * Returns an empty string if the field is missing or longer than $maxLength.
 */
function postString(string $key, int $maxLength = 1000): string
{
    $value = $_POST[$key] ?? '';

    if (!is_string($value)) {
        return '';
    }

    $value = trim($value);

    return mb_strlen($value, 'UTF-8') <= $maxLength ? $value : '';
}

/**
 * Reads a value from the address bar (GET), for example ?status=Pending.
 * Returns $default if the value is missing or not text.
 */
function queryString(string $key, string $default = ''): string
{
    $value = $_GET[$key] ?? $default;

    return is_string($value) ? trim($value) : $default;
}

/* ---------------------------------------------------------------------
 * Validation
 * ------------------------------------------------------------------- */

function validEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false
        && mb_strlen($email, 'UTF-8') <= 150;
}

/**
 * Returns the value as a whole number of 1 or more, or null if it is not valid.
 */
function validPositiveId(mixed $value): ?int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return $id === false ? null : (int) $id;
}

/**
 * Checks a date and time from an <input type="datetime-local">, e.g. 2026-12-20T14:30.
 */
function validDateTime(string $value): bool
{
    $date = DateTime::createFromFormat('Y-m-d\TH:i', $value);

    return $date instanceof DateTime && $date->format('Y-m-d\TH:i') === $value;
}

/**
 * Checks a date from an <input type="date">, e.g. 2026-12-20.
 */
function validDate(string $value): bool
{
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
        return false;
    }

    $date = DateTime::createFromFormat('!Y-m-d', $value);

    return $date instanceof DateTime && $date->format('Y-m-d') === $value;
}

/**
 * Checks a money amount: up to 8 digits and up to 2 decimals, e.g. 45 or 45.50.
 */
function validMoney(string $value): bool
{
    return preg_match('/^\d{1,8}(\.\d{1,2})?$/', $value) === 1;
}

/* ---------------------------------------------------------------------
 * Messages shown after a redirect ("flash" messages)
 * ------------------------------------------------------------------- */

/**
 * Saves a message that is shown once on the next page.
 * Type is one of: success, error, warning, info.
 */
function setFlash(string $type, string $message): void
{
    if (!in_array($type, ['success', 'error', 'warning', 'info'], true)) {
        $type = 'info';
    }

    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Returns the saved message (if any) and removes it.
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/* ---------------------------------------------------------------------
 * Formatting
 * ------------------------------------------------------------------- */

/**
 * Formats an amount of money, e.g. 1250.5 becomes "1,250.50 EUR".
 */
function formatCurrency(int|float|string|null $amount, string $currency = 'EUR'): string
{
    $number = is_numeric($amount) ? (float) $amount : 0.0;

    return number_format($number, 2, '.', ',') . ' ' . $currency;
}

/**
 * Formats a date from the database, e.g. "2026-12-15 09:00:00" becomes "15 Dec 2026, 09:00".
 */
function formatDate(?string $date, string $format = 'd M Y, H:i'): string
{
    if (!$date) {
        return '—';
    }

    try {
        return (new DateTime($date))->format($format);
    } catch (Exception) {
        return '—';
    }
}

/**
 * Short vehicle name with its registration number, e.g. "Toyota Corolla · AUT-1001".
 * The row must contain brand, model and registration_number.
 */
function vehicleLabel(array $row): string
{
    return $row['brand'] . ' ' . $row['model'] . ' · ' . $row['registration_number'];
}

/**
 * Bootstrap colour class for an appointment status badge.
 */
function statusBadgeClass(string $status): string
{
    return match ($status) {
        'Pending' => 'text-bg-warning',
        'Approved' => 'text-bg-primary',
        'In Progress' => 'text-bg-info',
        'Completed' => 'text-bg-success',
        'Cancelled' => 'text-bg-secondary',
        default => 'text-bg-dark',
    };
}

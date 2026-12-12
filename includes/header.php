<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
$pageTitle = isset($pageTitle) && is_string($pageTitle) ? $pageTitle : 'AUTOCARE';
$fullTitle = $pageTitle === 'AUTOCARE' ? $pageTitle : $pageTitle . ' | AUTOCARE';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="AUTOCARE vehicle service and maintenance management system.">
<title><?= e($fullTitle) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
<link href="<?= e(BASE_URL) ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>
<?php require __DIR__ . '/navigation.php'; ?>
<main id="main-content" class="container py-4">
<?php
$flash = getFlash();
if ($flash !== null):
$alertClass = match ($flash['type']) {
 'success' => 'alert-success', 'error' => 'alert-danger',
 'warning' => 'alert-warning', default => 'alert-info'
};
?>
<div class="alert <?= e($alertClass) ?> alert-dismissible fade show" role="alert">
<?= e($flash['message']) ?>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

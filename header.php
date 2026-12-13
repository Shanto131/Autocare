<?php
/**
 * Top of every page: <head>, navigation bar and flash message.
 *
 * @var string   $pageTitle Text for the browser tab
 * @var string[] $styles    Extra CSS files for this page (from assets/css/pages/)
 */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="AUTOCARE vehicle service and maintenance management system.">
    <title><?= e(fullPageTitle($pageTitle)) ?></title>

    <!-- Bootstrap 5 (layout and components) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <!-- Shared AUTOCARE styles -->
    <link href="<?= e(asset('css/base.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/dark-theme.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/print.css')) ?>" rel="stylesheet">

    <!-- Styles for this page only -->
    <?php foreach ($styles as $style): ?>
        <link href="<?= e(asset('css/pages/' . $style)) ?>" rel="stylesheet">
    <?php endforeach; ?>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>

<?php partial('layout/navigation'); ?>

<main id="main-content" class="container py-4">
<?php partial('layout/flash'); ?>

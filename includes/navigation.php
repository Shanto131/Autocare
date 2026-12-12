<?php
declare(strict_types=1);
$user = currentUser();
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<nav class="navbar navbar-expand-lg navbar-dark autocare-navbar">
<div class="container">
<a class="navbar-brand fw-bold" href="<?= e(BASE_URL) ?>/index.php"><span class="brand-mark">A</span> AUTO<span class="brand-accent">CARE</span><span class="brand-subtitle d-none d-sm-inline">PRIVATE MOTORING CARE</span></a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="mainNavbar">
<ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
<li class="nav-item me-lg-2"><button type="button" class="btn btn-outline-light btn-sm theme-toggle" id="themeToggle" aria-label="Switch to dark theme" title="Switch theme"><span class="theme-icon" aria-hidden="true">☾</span> <span class="theme-label">Dark mode</span></button></li>
<li class="nav-item"><a class="nav-link <?= $currentScript === 'index.php' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>/index.php">Home</a></li>
<li class="nav-item"><a class="nav-link <?= $currentScript === 'about.php' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>/about.php">About</a></li>
<li class="nav-item"><a class="nav-link <?= $currentScript === 'services.php' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>/services.php">Services</a></li>
<li class="nav-item"><a class="nav-link <?= $currentScript === 'contact.php' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>/contact.php">Contact</a></li>
<?php if ($user === null): ?>
<li class="nav-item"><a class="nav-link <?= $currentScript === 'login.php' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>/login.php">Login</a></li>
<li class="nav-item ms-lg-2"><a class="btn btn-autocare btn-sm" href="<?= e(BASE_URL) ?>/register.php">Register</a></li>
<?php else: ?>
<li class="nav-item"><a class="nav-link" href="<?= e(dashboardPathForRole($user['role'])) ?>">Dashboard</a></li>
<?php if (($user['role'] ?? '') === 'admin'): ?>
<li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/admin/users.php">Users</a></li><li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/admin/services.php">Services</a></li><li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/admin/appointments.php">Appointments</a></li><li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/admin/reports.php">Reports</a></li>
<?php endif; ?>
<?php if (($user['role'] ?? '') === 'customer'): ?><li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/customer/vehicles.php">Vehicles</a></li><li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/customer/appointments.php">Appointments</a></li><?php endif; ?>
<?php if (($user['role'] ?? '') === 'mechanic'): ?><li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/mechanic/assigned-jobs.php">Assigned jobs</a></li><?php endif; ?>
<li class="nav-item"><span class="navbar-text px-lg-3"><?= e($user['full_name']) ?> (<?= e(ucfirst($user['role'])) ?>)</span></li>
<li class="nav-item"><form method="post" action="<?= e(BASE_URL) ?>/logout.php" class="d-inline"><?= csrfField() ?><button type="submit" class="btn btn-outline-light btn-sm">Logout</button></form></li>
<?php endif; ?>
</ul></div></div></nav>

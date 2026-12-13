<?php
/**
 * Main navigation bar. The links change with the role of the logged-in user.
 */

$user = currentUser();
$role = $user['role'] ?? '';

// Links for each role: address => label
$roleLinks = match ($role) {
    'admin' => [
        '/admin/users.php' => 'Users',
        '/admin/services.php' => 'Services',
        '/admin/appointments.php' => 'Appointments',
        '/admin/reports.php' => 'Reports',
        '/admin/messages.php' => 'Messages',
    ],
    'customer' => [
        '/customer/vehicles.php' => 'Vehicles',
        '/customer/appointments.php' => 'Appointments',
    ],
    'mechanic' => [
        '/mechanic/assigned-jobs.php' => 'Assigned jobs',
    ],
    default => [],
};

// Links shown to everyone
$publicLinks = [
    '/index.php' => 'Home',
    '/about.php' => 'About',
    '/services.php' => 'Services',
    '/contact.php' => 'Contact',
];

// The admin has many links, so they may continue on a second row (see base.css)
$listClass = 'navbar-nav ms-auto align-items-lg-center gap-lg-1';

if ($role === 'admin') {
    $listClass .= ' navbar-nav-wrap';
}
?>
<nav class="navbar navbar-expand-lg navbar-dark autocare-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(url('/index.php')) ?>">
            <span class="brand-mark">A</span> AUTO<span class="brand-accent">CARE</span>
            <span class="brand-subtitle d-none d-sm-inline">PRIVATE MOTORING CARE</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="<?= e($listClass) ?>">
                <!-- Light / dark theme switch (see assets/js/app.js) -->
                <li class="nav-item me-lg-2">
                    <button type="button" class="btn btn-outline-light btn-sm theme-toggle" id="themeToggle"
                            aria-label="Switch to dark theme" title="Switch theme">
                        <span class="theme-icon" aria-hidden="true">☾</span> <span class="theme-label">Dark mode</span>
                    </button>
                </li>

                <?php foreach ($publicLinks as $path => $label): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= navActiveClass($path) ?>" href="<?= e(url($path)) ?>"><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>

                <?php if ($user === null): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= navActiveClass('/login.php') ?>" href="<?= e(url('/login.php')) ?>">Login</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-autocare btn-sm" href="<?= e(url('/register.php')) ?>">Register</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e(dashboardPathForRole($role)) ?>">Dashboard</a>
                    </li>

                    <?php foreach ($roleLinks as $path => $label): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= e(url($path)) ?>"><?= e($label) ?></a>
                        </li>
                    <?php endforeach; ?>

                    <li class="nav-item">
                        <span class="navbar-text px-lg-3"><?= e($user['full_name']) ?> (<?= e(ucfirst($role)) ?>)</span>
                    </li>
                    <li class="nav-item">
                        <form method="post" action="<?= e(url('/logout.php')) ?>" class="d-inline">
                            <?= csrfField() ?>
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

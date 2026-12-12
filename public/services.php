<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Services';
$services = getPDO()->query(
    'SELECT service_id, service_name, description, price FROM services ORDER BY service_name ASC'
)->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="mb-4"><p class="section-eyebrow mb-2">AUTOCARE</p><h1 class="section-title">Vehicle services</h1><p class="text-secondary">Browse the services currently offered by AUTOCARE.</p></div>
<?php if ($services): ?>
<div class="row g-3">
<?php foreach ($services as $service): ?>
<div class="col-md-6 col-lg-4"><article class="card service-card h-100"><div class="card-body">
<h2 class="h5"><?= e($service['service_name']) ?></h2>
<p class="text-secondary"><?= e($service['description'] ?: 'Professional vehicle service.') ?></p>
<p class="price-tag"><?= e(formatCurrency($service['price'])) ?></p>
<?php if (isLoggedIn() && currentUser()['role'] === 'customer'): ?>
<a class="btn btn-autocare btn-sm" href="<?= e(BASE_URL) ?>/customer/book-service.php">Book this service</a>
<?php elseif (!isLoggedIn()): ?>
<a class="btn btn-outline-success btn-sm" href="<?= e(BASE_URL) ?>/login.php">Log in to book</a>
<?php endif; ?>
</div></article></div>
<?php endforeach; ?>
</div>
<?php else: ?>
<div class="alert alert-info">There are currently no services to display.</div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>

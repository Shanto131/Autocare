<?php
/**
 * Services page.
 *
 * @var array $services All services (service_name, description, price)
 */

$user = currentUser();
?>
<div class="mb-4">
    <p class="section-eyebrow mb-2">AUTOCARE</p>
    <h1 class="section-title">Vehicle services</h1>
    <p class="text-secondary">Browse the services currently offered by AUTOCARE.</p>
</div>

<?php if ($services): ?>
    <div class="row g-3">
        <?php foreach ($services as $service): ?>
            <div class="col-md-6 col-lg-4">
                <article class="card service-card h-100">
                    <div class="card-body">
                        <h2 class="h5"><?= e($service['service_name']) ?></h2>
                        <p class="text-secondary"><?= e($service['description'] ?: 'Professional vehicle service.') ?></p>
                        <p class="price-tag"><?= e(formatCurrency($service['price'])) ?></p>

                        <?php if ($user === null): ?>
                            <a class="btn btn-outline-success btn-sm" href="<?= e(url('/login.php')) ?>">Log in to book</a>
                        <?php elseif ($user['role'] === 'customer'): ?>
                            <a class="btn btn-autocare btn-sm" href="<?= e(url('/customer/book-service.php')) ?>">Book this service</a>
                        <?php endif; ?>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-info">There are currently no services to display.</div>
<?php endif; ?>

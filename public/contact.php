<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Contact';
require __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8">
<p class="section-eyebrow mb-2">GET SUPPORT</p><h1 class="section-title">Contact AUTOCARE</h1>
<div class="card"><div class="card-body p-4">
<p>For help with an appointment, vehicle, or account, please sign in and use the relevant customer dashboard feature.</p>
<p class="mb-0 text-secondary">A public telephone number or email address has not been configured for this installation. The administrator can publish verified contact details when they become available.</p>
<div class="mt-4"><a class="btn btn-autocare" href="<?= e(BASE_URL) ?>/login.php">Go to login</a></div>
</div></div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

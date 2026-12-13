<?php
/**
 * One-time message saved with setFlash(), e.g. "Vehicle added."
 */

$flash = getFlash();

if ($flash === null) {
    return;
}

$alertClass = match ($flash['type']) {
    'success' => 'alert-success',
    'error' => 'alert-danger',
    'warning' => 'alert-warning',
    default => 'alert-info',
};
?>
<div class="alert <?= e($alertClass) ?> alert-dismissible fade show" role="alert">
    <?= e($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>

<?php
/**
 * List of validation errors shown above a form.
 *
 * @var string[] $errors
 */

if (!$errors) {
    return;
}
?>
<div class="alert alert-danger" role="alert">
    <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
</div>

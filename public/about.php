<?php
/**
 * About page (public). Static information about AUTOCARE.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

render('public/about', [
    'pageTitle' => 'About AUTOCARE',
    'styles' => ['marketing.css', 'about.css'],
]);

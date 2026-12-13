<?php
/**
 * Services page (public). Lists every service in the catalogue with its price.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$services = getPDO()->query(
    'SELECT service_id, service_name, description, price
     FROM services
     ORDER BY service_name ASC'
)->fetchAll();

render('public/services', [
    'pageTitle' => 'Services',
    'styles' => ['services.css'],
    'services' => $services,
]);

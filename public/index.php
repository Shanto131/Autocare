<?php
/**
 * Home page (public).
 * Shows the welcome banner and up to six services from the catalogue.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

/**
 * Picks a small symbol for a service card from words in the service name.
 */
function serviceIcon(string $serviceName): string
{
    $icons = [
        'oil' => '◈',
        'battery' => '▣',
        'brake' => '◎',
        'tyre' => '◉',
        'diagnostic' => '⌘',
        'maintenance' => '⚙',
        'ac' => '❄',
    ];

    $name = strtolower($serviceName);

    foreach ($icons as $keyword => $icon) {
        if (str_contains($name, $keyword)) {
            return $icon;
        }
    }

    return '✧';
}

$services = getPDO()->query(
    'SELECT service_id, service_name, description, price
     FROM services
     ORDER BY service_name ASC
     LIMIT 6'
)->fetchAll();

foreach ($services as $index => $service) {
    $services[$index]['icon'] = serviceIcon((string) $service['service_name']);
}

render('public/home', [
    'pageTitle' => 'Home',
    'styles' => ['marketing.css', 'home.css'],
    'services' => $services,
]);

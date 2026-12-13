<?php
/**
 * Customer – Add vehicle.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/vehicle-form.php';

requireRole('customer');

$pdo = getPDO();
$errors = [];

// Empty form; the production year starts at the current year.
$vehicle = [
    'brand' => '',
    'model' => '',
    'registration_number' => '',
    'production_year' => date('Y'),
];

if (isPostRequest()) {
    verifyCsrfToken();

    [$vehicle, $errors] = readVehicleForm($pdo);

    if (!$errors) {
        $insert = $pdo->prepare(
            'INSERT INTO vehicles (owner_id, brand, model, registration_number, production_year)
             VALUES (?, ?, ?, ?, ?)'
        );
        $insert->execute([
            currentUserId(),
            $vehicle['brand'],
            $vehicle['model'],
            $vehicle['registration_number'],
            (int) $vehicle['production_year'],
        ]);

        setFlash('success', 'Vehicle added.');
        redirect(url('/customer/vehicles.php'));
    }
}

render('customer/vehicle-form', [
    'pageTitle' => 'Add vehicle',
    'scripts' => ['vehicle-form.js'],
    'formAction' => url('/customer/add-vehicle.php'),
    'submitLabel' => 'Save vehicle',
    'vehicleId' => null,
    'vehicle' => $vehicle,
    'errors' => $errors,
]);

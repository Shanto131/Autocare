<?php
/**
 * Customer – Edit vehicle. A customer can only edit their own vehicles.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/vehicle-form.php';

requireRole('customer');

$pdo = getPDO();
$customerId = currentUserId();
$errors = [];

$vehicleId = validPositiveId($_GET['id'] ?? $_POST['vehicle_id'] ?? null);

if ($vehicleId === null) {
    abortWith(400, 'Invalid vehicle ID.');
}

// Load the vehicle (only if it belongs to this customer)
$statement = $pdo->prepare('SELECT * FROM vehicles WHERE vehicle_id = ? AND owner_id = ?');
$statement->execute([$vehicleId, $customerId]);
$vehicle = $statement->fetch();

if (!$vehicle) {
    abortWith(404, 'Vehicle not found.');
}

if (isPostRequest()) {
    verifyCsrfToken();

    [$vehicle, $errors] = readVehicleForm($pdo, $vehicleId);

    if (!$errors) {
        $update = $pdo->prepare(
            'UPDATE vehicles
             SET brand = ?, model = ?, registration_number = ?, production_year = ?
             WHERE vehicle_id = ? AND owner_id = ?'
        );
        $update->execute([
            $vehicle['brand'],
            $vehicle['model'],
            $vehicle['registration_number'],
            (int) $vehicle['production_year'],
            $vehicleId,
            $customerId,
        ]);

        setFlash('success', 'Vehicle updated.');
        redirect(url('/customer/vehicles.php'));
    }
}

render('customer/vehicle-form', [
    'pageTitle' => 'Edit vehicle',
    'scripts' => ['vehicle-form.js'],
    'formAction' => url('/customer/edit-vehicle.php?id=' . $vehicleId),
    'submitLabel' => 'Update vehicle',
    'vehicleId' => $vehicleId,
    'vehicle' => $vehicle,
    'errors' => $errors,
]);

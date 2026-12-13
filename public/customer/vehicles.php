<?php
/**
 * Customer – My vehicles.
 * Lists the customer's vehicles and handles the Delete button.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('customer');

$pdo = getPDO();
$customerId = currentUserId();
$errors = [];

// Delete a vehicle
if (isPostRequest()) {
    verifyCsrfToken();

    $vehicleId = validPositiveId($_POST['vehicle_id'] ?? null);

    if ($vehicleId === null) {
        $errors[] = 'Invalid vehicle.';
    } else {
        // The vehicle must belong to this customer.
        $statement = $pdo->prepare('SELECT vehicle_id FROM vehicles WHERE vehicle_id = ? AND owner_id = ?');
        $statement->execute([$vehicleId, $customerId]);

        if (!$statement->fetch()) {
            abortWith(404, 'Vehicle not found.');
        }

        // A vehicle with appointments is kept, so its service history is not lost.
        $statement = $pdo->prepare('SELECT COUNT(*) FROM appointments WHERE vehicle_id = ?');
        $statement->execute([$vehicleId]);

        if ((int) $statement->fetchColumn() > 0) {
            $errors[] = 'This vehicle cannot be deleted because it has appointment or service history records.';
        } else {
            $delete = $pdo->prepare('DELETE FROM vehicles WHERE vehicle_id = ? AND owner_id = ?');
            $delete->execute([$vehicleId, $customerId]);

            setFlash('success', 'Vehicle deleted.');
            redirect(url('/customer/vehicles.php'));
        }
    }
}

// The customer's vehicles
$statement = $pdo->prepare(
    'SELECT vehicle_id, brand, model, registration_number, production_year
     FROM vehicles
     WHERE owner_id = ?
     ORDER BY brand, model'
);
$statement->execute([$customerId]);

render('customer/vehicles', [
    'pageTitle' => 'My vehicles',
    'errors' => $errors,
    'vehicles' => $statement->fetchAll(),
]);

<?php
/**
 * Customer – Book a service for one of the customer's own vehicles.
 * New appointments start with the status "Pending".
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('customer');

$pdo = getPDO();
$customerId = currentUserId();
$errors = [];

// Values shown in the form
$form = [
    'vehicle_id' => '',
    'service_id' => '',
    'appointment_date' => '',
    'notes' => '',
];

// Choices for the two drop-down lists
$statement = $pdo->prepare(
    'SELECT vehicle_id, brand, model, registration_number
     FROM vehicles
     WHERE owner_id = ?
     ORDER BY brand, model'
);
$statement->execute([$customerId]);
$vehicles = $statement->fetchAll();

$services = $pdo->query('SELECT service_id, service_name, price FROM services ORDER BY service_name')->fetchAll();

if (isPostRequest()) {
    verifyCsrfToken();

    $form = [
        'vehicle_id' => postString('vehicle_id', 20),
        'service_id' => postString('service_id', 20),
        'appointment_date' => postString('appointment_date', 16),
        'notes' => postString('notes', 2000),
    ];

    $vehicleId = validPositiveId($form['vehicle_id']);
    $serviceId = validPositiveId($form['service_id']);

    if ($vehicleId === null) {
        $errors[] = 'Select a valid vehicle.';
    }

    if ($serviceId === null) {
        $errors[] = 'Select a service.';
    }

    if (!validDateTime($form['appointment_date'])) {
        $errors[] = 'Select a valid date and time.';
    } elseif (strtotime($form['appointment_date']) <= time()) {
        $errors[] = 'Appointment must be in the future.';
    }

    // The vehicle must belong to this customer
    if ($vehicleId !== null) {
        $statement = $pdo->prepare('SELECT vehicle_id FROM vehicles WHERE vehicle_id = ? AND owner_id = ?');
        $statement->execute([$vehicleId, $customerId]);

        if (!$statement->fetch()) {
            $errors[] = 'Selected vehicle is not owned by your account.';
        }
    }

    // The service must exist
    if ($serviceId !== null) {
        $statement = $pdo->prepare('SELECT service_id FROM services WHERE service_id = ?');
        $statement->execute([$serviceId]);

        if (!$statement->fetch()) {
            $errors[] = 'Selected service is unavailable.';
        }
    }

    if (!$errors) {
        // "2026-12-20T14:30" from the form becomes "2026-12-20 14:30:00" for the database
        $appointmentDate = str_replace('T', ' ', $form['appointment_date']) . ':00';

        $insert = $pdo->prepare(
            "INSERT INTO appointments (vehicle_id, service_id, appointment_date, notes, status)
             VALUES (?, ?, ?, ?, 'Pending')"
        );
        $insert->execute([$vehicleId, $serviceId, $appointmentDate, $form['notes'] ?: null]);

        setFlash('success', 'Appointment request submitted.');
        redirect(url('/customer/appointments.php'));
    }
}

render('customer/book-service', [
    'pageTitle' => 'Book a service',
    'scripts' => ['book-service.js'],
    'vehicles' => $vehicles,
    'services' => $services,
    'form' => $form,
    'errors' => $errors,
]);

<?php
/**
 * Customer dashboard: counters and the five most recent appointments.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('customer');

$pdo = getPDO();
$customerId = currentUserId();

// Number of vehicles
$statement = $pdo->prepare('SELECT COUNT(*) FROM vehicles WHERE owner_id = ?');
$statement->execute([$customerId]);
$vehicleCount = (int) $statement->fetchColumn();

// Appointments that are not finished yet
$statement = $pdo->prepare(
    "SELECT COUNT(*)
     FROM appointments a
     JOIN vehicles v ON v.vehicle_id = a.vehicle_id
     WHERE v.owner_id = ? AND a.status IN ('Pending', 'Approved', 'In Progress')"
);
$statement->execute([$customerId]);
$activeCount = (int) $statement->fetchColumn();

// Completed appointments
$statement = $pdo->prepare(
    "SELECT COUNT(*)
     FROM appointments a
     JOIN vehicles v ON v.vehicle_id = a.vehicle_id
     WHERE v.owner_id = ? AND a.status = 'Completed'"
);
$statement->execute([$customerId]);
$completedCount = (int) $statement->fetchColumn();

// Five most recent appointments
$statement = $pdo->prepare(
    'SELECT a.appointment_date, a.status, v.brand, v.model, s.service_name
     FROM appointments a
     JOIN vehicles v ON v.vehicle_id = a.vehicle_id
     JOIN services s ON s.service_id = a.service_id
     WHERE v.owner_id = ?
     ORDER BY a.appointment_date DESC
     LIMIT 5'
);
$statement->execute([$customerId]);

render('customer/dashboard', [
    'pageTitle' => 'Customer dashboard',
    'counters' => [
        ['label' => 'Your vehicles', 'value' => $vehicleCount, 'page' => 'vehicles.php'],
        ['label' => 'Active appointments', 'value' => $activeCount, 'page' => 'appointments.php'],
        ['label' => 'Completed appointments', 'value' => $completedCount, 'page' => 'history.php'],
    ],
    'quickLinks' => [
        'vehicles.php' => 'My vehicles',
        'book-service.php' => 'Book service',
        'appointments.php' => 'Appointments',
        'history.php' => 'Service history',
        'profile.php' => 'My profile',
    ],
    'recentAppointments' => $statement->fetchAll(),
]);

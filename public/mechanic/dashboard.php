<?php
/**
 * Mechanic dashboard: number of jobs per status and the next jobs to do.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('mechanic');

$pdo = getPDO();
$mechanicId = currentUserId();

// Number of assigned jobs for each status (0 when there are none)
$counts = ['Pending' => 0, 'Approved' => 0, 'In Progress' => 0, 'Completed' => 0];

$statement = $pdo->prepare(
    "SELECT status, COUNT(*) AS total
     FROM appointments
     WHERE mechanic_id = :mechanic AND status IN ('Pending', 'Approved', 'In Progress', 'Completed')
     GROUP BY status"
);
$statement->execute(['mechanic' => $mechanicId]);

foreach ($statement->fetchAll() as $row) {
    $counts[$row['status']] = (int) $row['total'];
}

// Up to eight jobs: work in progress first, then approved, then pending
$statement = $pdo->prepare(
    "SELECT a.appointment_id, a.appointment_date, a.status,
            v.brand, v.model, v.registration_number,
            s.service_name
     FROM appointments a
     INNER JOIN vehicles v ON v.vehicle_id = a.vehicle_id
     INNER JOIN services s ON s.service_id = a.service_id
     WHERE a.mechanic_id = :mechanic AND a.status <> 'Cancelled'
     ORDER BY FIELD(a.status, 'In Progress', 'Approved', 'Pending', 'Completed'), a.appointment_date ASC
     LIMIT 8"
);
$statement->execute(['mechanic' => $mechanicId]);

render('mechanic/dashboard', [
    'pageTitle' => 'Mechanic dashboard',
    'counts' => $counts,
    'jobs' => $statement->fetchAll(),
]);

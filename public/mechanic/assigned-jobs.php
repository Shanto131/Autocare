<?php
/**
 * Mechanic – Assigned jobs. A mechanic only sees the jobs assigned to them.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('mechanic');

$statement = getPDO()->prepare(
    "SELECT a.appointment_id, a.appointment_date, a.status, a.notes,
            v.brand, v.model, v.registration_number,
            s.service_name, s.price,
            customer.full_name AS customer_name
     FROM appointments a
     INNER JOIN vehicles v ON v.vehicle_id = a.vehicle_id
     INNER JOIN users customer ON customer.user_id = v.owner_id
     INNER JOIN services s ON s.service_id = a.service_id
     WHERE a.mechanic_id = :mechanic
     ORDER BY FIELD(a.status, 'In Progress', 'Approved', 'Pending', 'Completed', 'Cancelled'), a.appointment_date ASC"
);
$statement->execute(['mechanic' => currentUserId()]);

render('mechanic/assigned-jobs', [
    'pageTitle' => 'Assigned jobs',
    'jobs' => $statement->fetchAll(),
]);

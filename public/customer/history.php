<?php
/**
 * Customer – Service history.
 * Completed repairs for the customer's vehicles, with labour and final cost.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('customer');

$statement = getPDO()->prepare(
    "SELECT sr.record_id, sr.repair_description, sr.labour_cost, sr.final_cost, sr.completed_at,
            a.appointment_date,
            v.brand, v.model, v.registration_number,
            s.service_name
     FROM service_records sr
     JOIN appointments a ON a.appointment_id = sr.appointment_id
     JOIN vehicles v ON v.vehicle_id = a.vehicle_id
     JOIN services s ON s.service_id = a.service_id
     WHERE v.owner_id = ? AND a.status = 'Completed'
     ORDER BY sr.completed_at DESC"
);
$statement->execute([currentUserId()]);
$records = $statement->fetchAll();

// Total of all final costs
$totalCost = 0.0;
foreach ($records as $record) {
    $totalCost += (float) $record['final_cost'];
}

render('customer/history', [
    'pageTitle' => 'Service history',
    'records' => $records,
    'totalCost' => $totalCost,
]);

<?php
/**
 * Admin dashboard: totals, revenue this month, appointments per status
 * and the eight newest appointments.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

$pdo = getPDO();

$customerCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$mechanicCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'mechanic'")->fetchColumn();
$appointmentCount = (int) $pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn();

// Revenue from jobs completed in the current calendar month
$monthRevenue = (float) $pdo->query(
    "SELECT COALESCE(SUM(sr.final_cost), 0)
     FROM service_records sr
     INNER JOIN appointments a ON a.appointment_id = sr.appointment_id
     WHERE a.status = 'Completed'
       AND sr.completed_at >= DATE_FORMAT(CURRENT_DATE, '%Y-%m-01')
       AND sr.completed_at < DATE_ADD(DATE_FORMAT(CURRENT_DATE, '%Y-%m-01'), INTERVAL 1 MONTH)"
)->fetchColumn();

$statusCounts = $pdo->query('SELECT status, COUNT(*) AS total FROM appointments GROUP BY status')->fetchAll();

$recentAppointments = $pdo->query(
    'SELECT a.appointment_id, a.appointment_date, a.status,
            v.brand, v.model, v.registration_number,
            customer.full_name AS customer_name,
            s.service_name,
            mechanic.full_name AS mechanic_name
     FROM appointments a
     JOIN vehicles v ON v.vehicle_id = a.vehicle_id
     JOIN users customer ON customer.user_id = v.owner_id
     JOIN services s ON s.service_id = a.service_id
     LEFT JOIN users mechanic ON mechanic.user_id = a.mechanic_id
     ORDER BY a.created_at DESC, a.appointment_id DESC
     LIMIT 8'
)->fetchAll();

render('admin/dashboard', [
    'pageTitle' => 'Admin dashboard',
    'statCards' => [
        ['label' => 'Customers', 'value' => $customerCount, 'page' => 'users.php'],
        ['label' => 'Mechanics', 'value' => $mechanicCount, 'page' => 'users.php'],
        ['label' => 'Appointments', 'value' => $appointmentCount, 'page' => 'appointments.php'],
        ['label' => 'This month revenue', 'value' => formatCurrency($monthRevenue), 'page' => 'reports.php'],
    ],
    'statusCounts' => $statusCounts,
    'recentAppointments' => $recentAppointments,
]);

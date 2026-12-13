<?php
/**
 * Admin – Reports (print-friendly).
 *  - Revenue report: completed jobs, total and average cost, grouped by service
 *  - Vehicle service history report: every completed repair in the period
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

$pdo = getPDO();

$reportType = queryString('report', 'revenue');

if (!in_array($reportType, ['revenue', 'history'], true)) {
    $reportType = 'revenue';
}

// Default period: from the first day of this month until today
$from = queryString('from', date('Y-m-01'));
$to = queryString('to', date('Y-m-d'));

$errors = [];

if (!validDate($from) || !validDate($to) || $from > $to) {
    $errors[] = 'Choose a valid date range.';
}

$summary = ['count' => 0, 'revenue' => 0.0, 'average' => 0.0];
$byService = [];
$records = [];

if (!$errors) {
    // Whole days: from 00:00 on the first day until 00:00 the day after the last day
    $start = $from . ' 00:00:00';
    $end = (new DateTime($to))->modify('+1 day')->format('Y-m-d') . ' 00:00:00';

    if ($reportType === 'revenue') {
        $statement = $pdo->prepare(
            "SELECT COUNT(*) AS completed_count,
                    COALESCE(SUM(sr.final_cost), 0) AS total_revenue,
                    COALESCE(AVG(sr.final_cost), 0) AS average_cost
             FROM service_records sr
             JOIN appointments a ON a.appointment_id = sr.appointment_id
             WHERE a.status = 'Completed' AND sr.completed_at >= ? AND sr.completed_at < ?"
        );
        $statement->execute([$start, $end]);
        $row = $statement->fetch();

        $summary = [
            'count' => (int) $row['completed_count'],
            'revenue' => (float) $row['total_revenue'],
            'average' => (float) $row['average_cost'],
        ];

        $statement = $pdo->prepare(
            "SELECT s.service_name,
                    COUNT(*) AS completed_count,
                    COALESCE(SUM(sr.final_cost), 0) AS revenue,
                    COALESCE(AVG(sr.final_cost), 0) AS average_cost
             FROM service_records sr
             JOIN appointments a ON a.appointment_id = sr.appointment_id
             JOIN services s ON s.service_id = a.service_id
             WHERE a.status = 'Completed' AND sr.completed_at >= ? AND sr.completed_at < ?
             GROUP BY s.service_id, s.service_name
             ORDER BY revenue DESC"
        );
        $statement->execute([$start, $end]);
        $byService = $statement->fetchAll();
    } else {
        $statement = $pdo->prepare(
            "SELECT sr.record_id, sr.repair_description, sr.labour_cost, sr.final_cost, sr.completed_at,
                    a.appointment_id, a.appointment_date,
                    customer.full_name AS customer_name, customer.email AS customer_email,
                    v.brand, v.model, v.registration_number,
                    s.service_name, s.price AS service_price,
                    mechanic.full_name AS mechanic_name
             FROM service_records sr
             JOIN appointments a ON a.appointment_id = sr.appointment_id
             JOIN vehicles v ON v.vehicle_id = a.vehicle_id
             JOIN users customer ON customer.user_id = v.owner_id
             JOIN services s ON s.service_id = a.service_id
             LEFT JOIN users mechanic ON mechanic.user_id = a.mechanic_id
             WHERE a.status = 'Completed' AND sr.completed_at >= ? AND sr.completed_at < ?
             ORDER BY sr.completed_at DESC"
        );
        $statement->execute([$start, $end]);
        $records = $statement->fetchAll();
    }
}

render('admin/reports', [
    'pageTitle' => 'Reports',
    'styles' => ['reports.css'],
    'scripts' => ['reports.js'],
    'reportType' => $reportType,
    'from' => $from,
    'to' => $to,
    'errors' => $errors,
    'summary' => $summary,
    'byService' => $byService,
    'records' => $records,
]);

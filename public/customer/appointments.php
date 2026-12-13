<?php
/**
 * Customer – My appointments.
 * Lists all appointments for the customer's vehicles. Pending ones can be cancelled.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('customer');

$pdo = getPDO();
$customerId = currentUserId();
$errors = [];

// Cancel a pending appointment
if (isPostRequest()) {
    verifyCsrfToken();

    $appointmentId = validPositiveId($_POST['appointment_id'] ?? null);

    if ($appointmentId === null) {
        $errors[] = 'Invalid appointment.';
    } else {
        // Only works if the appointment is Pending and belongs to this customer
        $cancel = $pdo->prepare(
            "UPDATE appointments a
             JOIN vehicles v ON v.vehicle_id = a.vehicle_id
             SET a.status = 'Cancelled'
             WHERE a.appointment_id = ? AND v.owner_id = ? AND a.status = 'Pending'"
        );
        $cancel->execute([$appointmentId, $customerId]);

        if ($cancel->rowCount() === 1) {
            setFlash('success', 'Pending appointment cancelled.');
            redirect(url('/customer/appointments.php'));
        }

        // Nothing changed: find out why
        $statement = $pdo->prepare(
            'SELECT a.status
             FROM appointments a
             JOIN vehicles v ON v.vehicle_id = a.vehicle_id
             WHERE a.appointment_id = ? AND v.owner_id = ?'
        );
        $statement->execute([$appointmentId, $customerId]);

        if (!$statement->fetch()) {
            abortWith(404, 'Appointment not found.');
        }

        $errors[] = 'Only pending appointments can be cancelled.';
    }
}

// All appointments of this customer, newest first
$statement = $pdo->prepare(
    'SELECT a.appointment_id, a.appointment_date, a.notes, a.status,
            v.brand, v.model, v.registration_number,
            s.service_name, s.price,
            mechanic.full_name AS mechanic_name
     FROM appointments a
     JOIN vehicles v ON v.vehicle_id = a.vehicle_id
     JOIN services s ON s.service_id = a.service_id
     LEFT JOIN users mechanic ON mechanic.user_id = a.mechanic_id
     WHERE v.owner_id = ?
     ORDER BY a.appointment_date DESC'
);
$statement->execute([$customerId]);

render('customer/appointments', [
    'pageTitle' => 'My appointments',
    'errors' => $errors,
    'appointments' => $statement->fetchAll(),
]);

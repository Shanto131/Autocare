<?php
/**
 * Admin – Appointments.
 * Search and filter appointments, assign a mechanic, approve or cancel.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

const APPOINTMENT_STATUSES = ['Pending', 'Approved', 'In Progress', 'Completed', 'Cancelled'];

/**
 * Assigns a mechanic to an appointment that is not completed or cancelled.
 */
function assignMechanic(PDO $pdo, int $appointmentId, array &$errors): void
{
    $mechanicId = validPositiveId($_POST['mechanic_id'] ?? null);

    if ($mechanicId === null) {
        $errors[] = 'Select a mechanic.';
        return;
    }

    // Only accounts with the role "mechanic" can be assigned
    $statement = $pdo->prepare("SELECT user_id FROM users WHERE user_id = ? AND role = 'mechanic'");
    $statement->execute([$mechanicId]);

    if (!$statement->fetch()) {
        $errors[] = 'Selected account is not a mechanic.';
        return;
    }

    $update = $pdo->prepare(
        "UPDATE appointments
         SET mechanic_id = ?
         WHERE appointment_id = ? AND status NOT IN ('Completed', 'Cancelled')"
    );
    $update->execute([$mechanicId, $appointmentId]);

    // 0 changed rows: the appointment is missing, closed, or already had this mechanic
    if ($update->rowCount() === 0) {
        $statement = $pdo->prepare('SELECT status FROM appointments WHERE appointment_id = ?');
        $statement->execute([$appointmentId]);
        $appointment = $statement->fetch();

        if (!$appointment) {
            $errors[] = 'Appointment not found.';
            return;
        }

        if (in_array($appointment['status'], ['Completed', 'Cancelled'], true)) {
            $errors[] = 'Completed or cancelled appointments cannot be reassigned.';
            return;
        }
    }

    setFlash('success', 'Mechanic assigned.');
    redirect(url('/admin/appointments.php'));
}

/**
 * Approves or cancels a pending or approved appointment.
 */
function changeStatus(PDO $pdo, int $appointmentId, array &$errors): void
{
    $status = (string) ($_POST['status'] ?? '');

    if (!in_array($status, ['Approved', 'Cancelled'], true)) {
        $errors[] = 'Admin can set status to Approved or Cancelled here.';
        return;
    }

    $update = $pdo->prepare(
        "UPDATE appointments
         SET status = ?
         WHERE appointment_id = ? AND status IN ('Pending', 'Approved')"
    );
    $update->execute([$status, $appointmentId]);

    if ($update->rowCount() === 1) {
        setFlash('success', 'Appointment status updated.');
        redirect(url('/admin/appointments.php'));
    }

    $statement = $pdo->prepare('SELECT status FROM appointments WHERE appointment_id = ?');
    $statement->execute([$appointmentId]);

    $errors[] = $statement->fetch()
        ? 'Only pending or approved appointments can be approved or cancelled here.'
        : 'Appointment not found.';
}

$pdo = getPDO();
$errors = [];

// ---------- Buttons: assign mechanic / approve / cancel ----------

if (isPostRequest()) {
    verifyCsrfToken();

    $action = (string) ($_POST['action'] ?? '');
    $appointmentId = validPositiveId($_POST['appointment_id'] ?? null);

    if ($appointmentId === null) {
        $errors[] = 'Invalid appointment.';
    } elseif ($action === 'assign') {
        assignMechanic($pdo, $appointmentId, $errors);
    } elseif ($action === 'status') {
        changeStatus($pdo, $appointmentId, $errors);
    } else {
        $errors[] = 'Invalid action.';
    }
}

// ---------- Search filters (from the address bar) ----------

$filters = [
    'customer' => queryString('customer'),
    'registration' => queryString('registration'),
    'brand' => queryString('brand'),
    'service' => queryString('service'),
    'mechanic' => queryString('mechanic'),
    'status' => queryString('status'),
    'date_from' => queryString('date_from'),
    'date_to' => queryString('date_to'),
];

$filterErrors = [];
$datesAreValid = ($filters['date_from'] === '' || validDate($filters['date_from']))
    && ($filters['date_to'] === '' || validDate($filters['date_to']));

if (!$datesAreValid
    || ($filters['date_from'] !== '' && $filters['date_to'] !== '' && $filters['date_from'] > $filters['date_to'])) {
    $filterErrors[] = 'Enter a valid date range. The start date must not be after the end date.';
}

if ($filters['status'] !== '' && !in_array($filters['status'], APPOINTMENT_STATUSES, true)) {
    $filterErrors[] = 'Select a valid appointment status.';
}

// ---------- Build the search query ----------

$appointments = [];

if (!$filterErrors) {
    $sql = 'SELECT a.appointment_id, a.appointment_date, a.status, a.mechanic_id,
                   v.brand, v.model, v.registration_number,
                   customer.full_name AS customer_name,
                   s.service_name, s.price AS service_price,
                   mechanic.full_name AS mechanic_name
            FROM appointments a
            JOIN vehicles v ON v.vehicle_id = a.vehicle_id
            JOIN users customer ON customer.user_id = v.owner_id
            JOIN services s ON s.service_id = a.service_id
            LEFT JOIN users mechanic ON mechanic.user_id = a.mechanic_id
            WHERE 1 = 1';
    $params = [];

    // Text filters: "contains" search. The column names come from this fixed list only.
    $textFilters = [
        'customer' => 'customer.full_name',
        'registration' => 'v.registration_number',
        'brand' => 'v.brand',
        'service' => 's.service_name',
        'mechanic' => 'mechanic.full_name',
    ];

    foreach ($textFilters as $key => $column) {
        if ($filters[$key] !== '') {
            $sql .= " AND $column LIKE ?";
            $params[] = '%' . $filters[$key] . '%';
        }
    }

    if ($filters['status'] !== '') {
        $sql .= ' AND a.status = ?';
        $params[] = $filters['status'];
    }

    if ($filters['date_from'] !== '') {
        $sql .= ' AND a.appointment_date >= ?';
        $params[] = $filters['date_from'] . ' 00:00:00';
    }

    if ($filters['date_to'] !== '') {
        $sql .= ' AND a.appointment_date <= ?';
        $params[] = $filters['date_to'] . ' 23:59:59';
    }

    $sql .= ' ORDER BY a.appointment_date DESC LIMIT 500';

    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    $appointments = $statement->fetchAll();
}

// Mechanics for the "Assign mechanic" drop-down lists
$mechanics = $pdo->query("SELECT user_id, full_name FROM users WHERE role = 'mechanic' ORDER BY full_name")->fetchAll();

render('admin/appointments', [
    'pageTitle' => 'Manage appointments',
    'errors' => array_merge($errors, $filterErrors),
    'filters' => $filters,
    'statuses' => APPOINTMENT_STATUSES,
    'appointments' => $appointments,
    'mechanics' => $mechanics,
]);

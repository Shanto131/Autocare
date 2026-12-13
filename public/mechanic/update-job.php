<?php
/**
 * Mechanic – Job details and repair update.
 *
 * A job moves one step at a time: Pending → Approved → In Progress → Completed.
 * When it is completed, the repair description and labour cost are saved in
 * service_records and the final cost (service price + labour) is calculated here
 * on the server, so it cannot be changed in the browser.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('mechanic');

// The only allowed next status for each current status
const NEXT_STATUS = [
    'Pending' => 'Approved',
    'Approved' => 'In Progress',
    'In Progress' => 'Completed',
];

// Largest amount that fits in the DECIMAL(10,2) columns
const MAX_AMOUNT = 99999999.99;

$pdo = getPDO();
$mechanicId = currentUserId();

$appointmentId = validPositiveId($_GET['id'] ?? $_POST['appointment_id'] ?? null);

if ($appointmentId === null) {
    abortWith(400, 'Invalid appointment ID.');
}

/**
 * Loads the job with its customer, vehicle, service and (if completed) service record.
 * Returns null if the job does not exist or is assigned to another mechanic.
 */
function loadJob(PDO $pdo, int $appointmentId, int $mechanicId): ?array
{
    $statement = $pdo->prepare(
        'SELECT a.appointment_id, a.vehicle_id, a.service_id, a.mechanic_id,
                a.appointment_date, a.notes, a.status,
                v.brand, v.model, v.registration_number, v.production_year,
                customer.full_name AS customer_name, customer.email AS customer_email,
                s.service_name, s.price AS service_price, s.description AS service_description,
                sr.repair_description, sr.labour_cost, sr.final_cost, sr.completed_at
         FROM appointments a
         INNER JOIN vehicles v ON v.vehicle_id = a.vehicle_id
         INNER JOIN users customer ON customer.user_id = v.owner_id
         INNER JOIN services s ON s.service_id = a.service_id
         LEFT JOIN service_records sr ON sr.appointment_id = a.appointment_id
         WHERE a.appointment_id = :appointment AND a.mechanic_id = :mechanic
         LIMIT 1'
    );
    $statement->execute(['appointment' => $appointmentId, 'mechanic' => $mechanicId]);

    return $statement->fetch() ?: null;
}

$job = loadJob($pdo, $appointmentId, $mechanicId);

if ($job === null) {
    abortWith(404, 'Job not found or it is not assigned to your account.');
}

$errors = [];
$repairDescription = (string) ($job['repair_description'] ?? '');
$labourCost = (string) ($job['labour_cost'] ?? '0.00');

if (isPostRequest()) {
    verifyCsrfToken();

    $requestedStatus = postString('status', 20);
    $repairDescription = postString('repair_description', 10000);
    $labourCost = postString('labour_cost', 20);

    // 1. Check the form
    $allowedStatus = NEXT_STATUS[$job['status']] ?? null;

    if ($requestedStatus !== $allowedStatus) {
        $errors[] = 'Invalid status transition. Jobs must move from Pending to Approved, then In Progress, then Completed.';
    }

    if ($requestedStatus === 'Completed' && $repairDescription === '') {
        $errors[] = 'Enter a repair description before completing the job.';
    }

    if (!validMoney($labourCost)) {
        $errors[] = 'Labour cost must be a non-negative amount with up to 2 decimal places.';
    }

    // 2. Save everything in one transaction (all or nothing)
    if (!$errors) {
        try {
            $pdo->beginTransaction();

            // Lock the appointment so two updates cannot happen at the same time
            $lock = $pdo->prepare(
                'SELECT appointment_id, status, mechanic_id
                 FROM appointments
                 WHERE appointment_id = :appointment AND mechanic_id = :mechanic
                 FOR UPDATE'
            );
            $lock->execute(['appointment' => $appointmentId, 'mechanic' => $mechanicId]);
            $locked = $lock->fetch();

            if (!$locked) {
                throw new DomainException('This job is no longer assigned to your account.');
            }

            if ($locked['status'] !== $job['status']) {
                throw new DomainException('The job status changed. Reload the page and try again.');
            }

            if ($requestedStatus === 'Completed') {
                $labour = (float) $labourCost;
                $finalCost = round((float) $job['service_price'] + $labour, 2);

                if ($finalCost > MAX_AMOUNT) {
                    throw new DomainException('The calculated final cost exceeds the supported amount.');
                }

                // Update the service record if one exists, otherwise create it
                $existing = $pdo->prepare('SELECT record_id FROM service_records WHERE appointment_id = :appointment FOR UPDATE');
                $existing->execute(['appointment' => $appointmentId]);

                if ($existing->fetch()) {
                    $save = $pdo->prepare(
                        'UPDATE service_records
                         SET repair_description = :description, labour_cost = :labour,
                             final_cost = :final, completed_at = NOW()
                         WHERE appointment_id = :appointment'
                    );
                } else {
                    $save = $pdo->prepare(
                        'INSERT INTO service_records (appointment_id, repair_description, labour_cost, final_cost, completed_at)
                         VALUES (:appointment, :description, :labour, :final, NOW())'
                    );
                }

                $save->execute([
                    'appointment' => $appointmentId,
                    'description' => $repairDescription,
                    'labour' => number_format($labour, 2, '.', ''),
                    'final' => number_format($finalCost, 2, '.', ''),
                ]);
            }

            $update = $pdo->prepare(
                'UPDATE appointments
                 SET status = :status
                 WHERE appointment_id = :appointment AND mechanic_id = :mechanic'
            );
            $update->execute([
                'status' => $requestedStatus,
                'appointment' => $appointmentId,
                'mechanic' => $mechanicId,
            ]);

            if ($update->rowCount() !== 1) {
                throw new DomainException('The job could not be updated.');
            }

            $pdo->commit();

            setFlash(
                'success',
                $requestedStatus === 'Completed'
                    ? 'Job completed and service record saved.'
                    : 'Job status updated to ' . $requestedStatus . '.'
            );
            redirect(url('/mechanic/update-job.php?id=' . $appointmentId));
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('AUTOCARE mechanic update job: ' . $exception->getMessage());

            // Our own messages are safe to show; database errors are not.
            $errors[] = $exception instanceof DomainException
                ? $exception->getMessage()
                : 'The job could not be saved. Please try again.';

            $job = loadJob($pdo, $appointmentId, $mechanicId);

            if ($job === null) {
                abortWith(404, 'Job not found or it is not assigned to your account.');
            }
        }
    }
}

render('mechanic/update-job', [
    'pageTitle' => 'Update job',
    'scripts' => ['update-job.js'],
    'job' => $job,
    'nextStatus' => NEXT_STATUS[$job['status']] ?? null,
    'repairDescription' => $repairDescription,
    'labourCost' => $labourCost,
    'errors' => $errors,
]);

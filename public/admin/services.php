<?php
/**
 * Admin – Service catalogue. Add, edit and delete services.
 * A service that is used by appointments cannot be deleted.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

/**
 * Deletes a service. Adds an error if it is still used by appointments.
 */
function deleteService(PDO $pdo, ?int $serviceId, array &$errors): void
{
    if ($serviceId === null) {
        $errors[] = 'Invalid service.';
        return;
    }

    $statement = $pdo->prepare('SELECT service_id FROM services WHERE service_id = ?');
    $statement->execute([$serviceId]);

    if (!$statement->fetch()) {
        $errors[] = 'Service not found.';
        return;
    }

    try {
        $delete = $pdo->prepare('DELETE FROM services WHERE service_id = ?');
        $delete->execute([$serviceId]);
    } catch (PDOException $exception) {
        // The foreign key on appointments.service_id blocks the delete.
        $errors[] = 'This service is used by appointments and cannot be deleted. Edit its details or leave it in the catalogue.';
        return;
    }

    setFlash('success', 'Service deleted.');
    redirect(url('/admin/services.php'));
}

/**
 * Checks the form and adds a new service or updates an existing one.
 */
function saveService(PDO $pdo, ?int $serviceId, array $form, array &$errors): void
{
    if ($form['service_name'] === '') {
        $errors[] = 'Service name is required.';
    }

    if ($form['description'] === '') {
        $errors[] = 'Description is required.';
    }

    if (!validMoney($form['price'])) {
        $errors[] = 'Enter a valid non-negative price with up to 2 decimal places.';
    }

    // Service names are unique
    if (!$errors) {
        $statement = $pdo->prepare('SELECT service_id FROM services WHERE service_name = ? AND service_id <> ?');
        $statement->execute([$form['service_name'], $serviceId ?? 0]);

        if ($statement->fetch()) {
            $errors[] = 'A service with that name already exists.';
        }
    }

    if ($errors) {
        return;
    }

    try {
        if ($serviceId !== null) {
            $statement = $pdo->prepare(
                'UPDATE services SET service_name = ?, description = ?, price = ? WHERE service_id = ?'
            );
            $statement->execute([$form['service_name'], $form['description'], $form['price'], $serviceId]);
        } else {
            $statement = $pdo->prepare(
                'INSERT INTO services (service_name, description, price) VALUES (?, ?, ?)'
            );
            $statement->execute([$form['service_name'], $form['description'], $form['price']]);
        }
    } catch (PDOException $exception) {
        error_log('AUTOCARE admin service save: ' . $exception->getMessage());
        $errors[] = 'Service could not be saved.';
        return;
    }

    setFlash('success', $serviceId !== null ? 'Service updated.' : 'Service created.');
    redirect(url('/admin/services.php'));
}

$pdo = getPDO();
$errors = [];

// Empty form for a new service
$form = ['service_id' => '', 'service_name' => '', 'description' => '', 'price' => ''];

// ?edit=ID opens an existing service in the form
$editId = validPositiveId($_GET['edit'] ?? null);

if ($editId !== null) {
    $statement = $pdo->prepare('SELECT service_id, service_name, description, price FROM services WHERE service_id = ?');
    $statement->execute([$editId]);
    $form = $statement->fetch();

    if (!$form) {
        abortWith(404, 'Service not found.');
    }
}

if (isPostRequest()) {
    verifyCsrfToken();

    $action = (string) ($_POST['action'] ?? '');
    $serviceId = validPositiveId($_POST['service_id'] ?? null);

    if ($action === 'delete') {
        deleteService($pdo, $serviceId, $errors);
    } elseif ($action === 'save') {
        $form = [
            'service_id' => $serviceId ?? '',
            'service_name' => postString('service_name', 100),
            'description' => postString('description', 5000),
            'price' => postString('price', 20),
        ];
        saveService($pdo, $serviceId, $form, $errors);
    } else {
        $errors[] = 'Invalid action.';
    }
}

$services = $pdo->query(
    'SELECT service_id, service_name, description, price FROM services ORDER BY service_name'
)->fetchAll();

render('admin/services', [
    'pageTitle' => 'Manage services',
    'errors' => $errors,
    'isEditing' => $form['service_id'] !== '',
    'form' => $form,
    'services' => $services,
]);

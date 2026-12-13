<?php
/**
 * Shared code for the "Add vehicle" and "Edit vehicle" pages.
 */

declare(strict_types=1);

/**
 * Reads and checks the vehicle form.
 *
 * @param int|null $vehicleId ID of the vehicle being edited, or null when adding a new one
 * @return array{0: array, 1: string[]} The form values and a list of errors
 */
function readVehicleForm(PDO $pdo, ?int $vehicleId = null): array
{
    $vehicle = [
        'brand' => postString('brand', 60),
        'model' => postString('model', 60),
        'registration_number' => strtoupper(postString('registration_number', 30)),
        'production_year' => postString('production_year', 4),
    ];

    $errors = [];
    $year = $vehicle['production_year'];
    $latestYear = (int) date('Y') + 1;

    if ($vehicle['brand'] === '') {
        $errors[] = 'Brand is required.';
    }

    if ($vehicle['model'] === '') {
        $errors[] = 'Model is required.';
    }

    // Letters, numbers, spaces and dashes, 2–30 characters, e.g. "ABC 123" or "AUT-1001"
    if (preg_match('/^[A-Z0-9 -]{2,30}$/', $vehicle['registration_number']) !== 1) {
        $errors[] = 'Enter a valid registration number.';
    }

    // 1886 is the year the first car was built
    if (!ctype_digit($year) || (int) $year < 1886 || (int) $year > $latestYear) {
        $errors[] = 'Enter a valid production year.';
    }

    // Registration numbers are unique
    if (!$errors) {
        $statement = $pdo->prepare(
            'SELECT vehicle_id FROM vehicles WHERE registration_number = ? AND vehicle_id <> ?'
        );
        $statement->execute([$vehicle['registration_number'], $vehicleId ?? 0]);

        if ($statement->fetch()) {
            $errors[] = 'Registration number already exists.';
        }
    }

    return [$vehicle, $errors];
}

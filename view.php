<?php
/**
 * Showing pages (templates).
 *
 * The PHP files in /public do the work (read the form, talk to the database)
 * and then call render(). The HTML lives in the /templates folder.
 */

declare(strict_types=1);

/**
 * Shows a full page: header, the page template, footer.
 *
 * Example:
 *     render('customer/vehicles', [
 *         'pageTitle' => 'My vehicles',
 *         'styles'    => ['vehicles.css'],   // optional, from assets/css/pages/
 *         'scripts'   => ['vehicles.js'],    // optional, from assets/js/pages/
 *         'vehicles'  => $vehicles,          // any data the template needs
 *     ]);
 *
 * Every key of $data becomes a variable inside the template ($vehicles, ...).
 */
function render(string $template, array $data = []): never
{
    $pageTitle = (string) ($data['pageTitle'] ?? 'AUTOCARE');
    $styles = $data['styles'] ?? [];
    $scripts = $data['scripts'] ?? [];

    extract($data, EXTR_SKIP);

    require TEMPLATE_DIR . '/layout/header.php';
    require TEMPLATE_DIR . '/' . $template . '.php';
    require TEMPLATE_DIR . '/layout/footer.php';
    exit;
}

/**
 * Shows a smaller piece of HTML, for example the navigation bar or a list of errors.
 * It gets its own variables, so it cannot change the variables of the page.
 * Example: partial('partials/form-errors', ['errors' => $errors]);
 */
function partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);

    require TEMPLATE_DIR . '/' . $name . '.php';
}

/**
 * Coloured badge for an appointment status, e.g. a yellow "Pending" badge.
 */
function statusBadge(string $status): string
{
    return '<span class="badge ' . e(statusBadgeClass($status)) . '">' . e($status) . '</span>';
}

/**
 * Text for the browser tab, e.g. "My vehicles | AUTOCARE".
 */
function fullPageTitle(string $pageTitle): string
{
    return $pageTitle === 'AUTOCARE' ? $pageTitle : $pageTitle . ' | AUTOCARE';
}

/**
 * Returns "active" when a navigation link points to the page that is open now.
 * Example: navActiveClass('/about.php')
 */
function navActiveClass(string $path): string
{
    return ($_SERVER['SCRIPT_NAME'] ?? '') === url($path) ? 'active' : '';
}

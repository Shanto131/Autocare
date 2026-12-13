<?php
/**
 * Loads everything a page needs.
 *
 * Every page in the /public folder starts with this file, so settings,
 * helper functions, the session and the login checks are always available.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/view.php';

sendSecurityHeaders();
startSecureSession();

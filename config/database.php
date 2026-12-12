<?php
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_NAME = 'vehicle_service_db';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';
const BASE_URL = '/vehicle-service-management/public';

function getPDO(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false
        ]);
    } catch (PDOException $exception) {
        error_log('AUTOCARE database connection failed: ' . $exception->getMessage());
        http_response_code(500);
        exit('The application is temporarily unavailable. Please try again later.');
    }
    return $pdo;
}

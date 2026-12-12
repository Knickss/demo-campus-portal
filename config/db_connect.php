<?php

require_once __DIR__ . '/../includes/settings.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(
        app_setting('DB_HOST', '127.0.0.1'),
        app_setting('DB_USER', 'demo_campus'),
        app_setting('DB_PASSWORD'),
        app_setting('DB_NAME', 'demo_campus'),
        (int) app_setting('DB_PORT', '3306')
    );
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $error) {
    error_log('Database connection failed: ' . $error->getMessage());
    http_response_code(503);
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Database connection failed. Check the local database settings.\n");
        exit(1);
    }
    exit('The database is currently unavailable.');
}

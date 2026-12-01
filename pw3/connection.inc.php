<?php

if (!extension_loaded('mysqli')) {
    throw new RuntimeException('Enable the mysqli PHP extension.');
}

$settings = getenv();

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $mysqliObject = new mysqli(
        $settings['PRODUCTS_DB_HOST'] ?? '127.0.0.1',
        $settings['PRODUCTS_DB_USER'] ?? 'root',
        $settings['PRODUCTS_DB_PASSWORD'] ?? '',
        $settings['PRODUCTS_DB_NAME'] ?? 'ufaz_pw3',
        (int) ($settings['PRODUCTS_DB_PORT'] ?? 3306)
    );
    $mysqliObject->set_charset('utf8mb4');
} catch (mysqli_sql_exception $error) {
    throw new RuntimeException('The products database connection failed.', 0, $error);
}

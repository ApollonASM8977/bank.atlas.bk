<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
// The single database connection. Local defaults match XAMPP; a server sets DB_HOST, DB_USER, DB_PASSWORD and
// DB_NAME instead of editing this file (never commit real credentials).
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = mysqli_connect(
        getenv('DB_HOST') ?: 'localhost',
        getenv('DB_USER') ?: 'root',
        getenv('DB_PASSWORD') ?: '',
        getenv('DB_NAME') ?: 'atlasmoney'
    );
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Atlas Money: database connection failed: ' . $e->getMessage());
    http_response_code(503);
    exit('Service unavailable. Please try again later.');
}

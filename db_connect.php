<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
// The single database connection. Credentials never live in the code: config.local.php (ignored by Git, copied
// from config.example.php), otherwise the environment variables DB_HOST, DB_USER, DB_PASSWORD and DB_NAME,
// otherwise XAMPP's local defaults.
$config = is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : [];
$setting = static fn (string $name, string $default): string => (string) (($config[$name] ?? getenv($name)) ?: $default);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = mysqli_connect(
        $setting('DB_HOST', 'localhost'),
        $setting('DB_USER', 'root'),
        $setting('DB_PASSWORD', ''),
        $setting('DB_NAME', 'atlasmoney')
    );
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Atlas Money: database connection failed: ' . $e->getMessage());
    http_response_code(503);
    exit('Service unavailable. Please try again later.');
}

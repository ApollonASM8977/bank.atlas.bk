<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
// Shared start of every page: hardened session, database connection, output escaping, CSRF and access checks.

ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1');
}
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/db_connect.php';

/** Text written into HTML (element content or a quoted attribute). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Value written into a <script> block: a JavaScript literal that cannot close the tag. */
function js($value): string
{
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Stops the request unless the form carries this session's token. */
function csrf_check(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Invalid request. Please reload the page and try again.');
    }
}

/** A string field of the posted form, trimmed ('' when missing or not a string). */
function post_text(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function require_login(): int
{
    if (empty($_SESSION['id'])) {
        header('Location: index.php');
        exit();
    }
    return (int) $_SESSION['id'];
}

/** Admin rights come from the database on every request, never from the session alone. */
function require_admin(mysqli $conn): int
{
    $id = require_login();
    $row = db_row($conn, 'SELECT is_admin FROM atlasin WHERE id = ?', 'i', $id);
    if (!$row || (int) $row['is_admin'] !== 1) {
        http_response_code(403);
        exit('Access denied.');
    }
    return $id;
}

/** Runs a prepared statement and returns its result set (or true for a statement without rows). */
function db_query(mysqli $conn, string $sql, string $types = '', ...$params)
{
    $stmt = mysqli_prepare($conn, $sql);
    if ($types !== '') {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return $result === false ? true : $result;
}

function db_row(mysqli $conn, string $sql, string $types = '', ...$params): ?array
{
    $result = db_query($conn, $sql, $types, ...$params);
    $row = $result === true ? null : mysqli_fetch_assoc($result);
    return $row ?: null;
}

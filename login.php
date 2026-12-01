<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
require_once __DIR__ . '/security.php';

const MAX_LOGIN_ATTEMPTS = 3;          // failed attempts before the account is locked
const SUSPENSION_MINUTES = 60;         // how long the lock lasts

function back_to_login(string $message): void
{
    header('Location: index.php?error=' . urlencode($message));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}
csrf_check();

$phone = post_text('phone');
$pass  = $_POST['password'] ?? '';
if ($phone === '') {
    back_to_login('Phone number is required');
}
if (!is_string($pass) || $pass === '') {
    back_to_login('Password is required');
}

// The lock is kept in the database, per account: clearing the browser's cookies no longer resets it.
$row = db_row($conn, 'SELECT id, name, phone, password, is_admin, failed_logins, locked_until > NOW() AS locked,
                             TIMESTAMPDIFF(SECOND, NOW(), locked_until) AS wait FROM atlasin WHERE phone = ?', 's', $phone);

if ($row && (int) $row['locked'] === 1) {
    back_to_login('Your account is suspended for ' . (int) $row['wait'] . ' seconds after too many failed attempts. Please try again later.');
}

if ($row && password_verify($pass, $row['password'])) {
    db_query($conn, 'UPDATE atlasin SET failed_logins = 0, locked_until = NULL WHERE id = ?', 'i', $row['id']);
    if (password_needs_rehash($row['password'], PASSWORD_DEFAULT)) {
        db_query($conn, 'UPDATE atlasin SET password = ? WHERE id = ?', 'si', password_hash($pass, PASSWORD_DEFAULT), $row['id']);
    }
    session_regenerate_id(true);          // a session id known before the sign-in is worth nothing after it
    $_SESSION['id']    = (int) $row['id'];
    $_SESSION['phone'] = $row['phone'];
    $_SESSION['name']  = $row['name'];
    header('Location: ' . ((int) $row['is_admin'] === 1 ? 'AdminPage.php' : 'atlasmoney.php'));
    exit();
}

if ($row) {
    // Each failure counts; the third one locks the account and starts the count again.
    db_query($conn, 'UPDATE atlasin SET failed_logins = failed_logins + 1,
                         locked_until = IF(failed_logins >= ?, NOW() + INTERVAL ? MINUTE, locked_until),
                         failed_logins = IF(failed_logins >= ?, 0, failed_logins)
                     WHERE id = ?', 'iiii', MAX_LOGIN_ATTEMPTS, SUSPENSION_MINUTES, MAX_LOGIN_ATTEMPTS, $row['id']);
}
// Same answer whether the number exists or not: nobody learns which phone numbers have an account.
back_to_login('Incorrect Phone Number or Password');

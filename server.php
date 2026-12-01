<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
// Registration (form: register.php). Text is stored as typed and escaped when it is displayed.
require_once __DIR__ . '/security.php';

function back_to_register(string $message): void
{
    header('Location: register.php?error=' . urlencode($message));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit();
}
csrf_check();

$name         = post_text('name');
$email        = post_text('email');
$phone        = post_text('phone');
$Pass         = $_POST['password'] ?? '';
$confirm_Pass = $_POST['repeatPassword'] ?? '';

if ($name === '' || mb_strlen($name) > 100) {
    back_to_register('Name is required (100 characters at most)');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    back_to_register('Please enter a valid email address');
}
if (!preg_match('/^\+?[0-9]{8,14}$/', $phone)) {
    back_to_register('Please enter a valid phone number (8 to 14 digits)');
}
if (!is_string($Pass) || strlen($Pass) < 8 || strlen($Pass) > 64) {
    back_to_register('Password must be 8 to 64 characters');
}
if ($Pass !== $confirm_Pass) {
    back_to_register('Passwords do not match');
}

$existing = db_row($conn, 'SELECT email FROM atlasin WHERE email = ? OR phone = ?', 'ss', $email, $phone);
if ($existing) {
    back_to_register($existing['email'] === $email ? 'Email already exists' : 'Phone number already registered');
}

db_query($conn, 'INSERT INTO atlasin (name, email, phone, password, balance) VALUES (?, ?, ?, ?, 0)',
    'ssss', $name, $email, $phone, password_hash($Pass, PASSWORD_DEFAULT));

session_regenerate_id(true);
$_SESSION['id']    = (int) mysqli_insert_id($conn);
$_SESSION['name']  = $name;
$_SESSION['phone'] = $phone;
header('Location: atlasmoney.php');
exit();

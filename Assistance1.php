<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
require_once __DIR__ . '/security.php';
$id = require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Assistance.php');
    exit();
}
csrf_check();

$date        = post_text('date');
$issue       = post_text('issue');
$expectation = post_text('expectation');
$day = DateTime::createFromFormat('!Y-m-d', $date);
if (!$day || $day->format('Y-m-d') !== $date || $issue === '' || $expectation === ''
    || mb_strlen($issue) > 2000 || mb_strlen($expectation) > 2000) {
    http_response_code(400);
    exit('Please fill in the date, the issue and the expectation (2000 characters at most each).');
}

$user = db_row($conn, 'SELECT name, phone FROM atlasin WHERE id = ?', 'i', $id);
db_query($conn, 'INSERT INTO assistance (name, phone, date, issue, expectation) VALUES (?, ?, ?, ?, ?)',
    'sssss', $user['name'], $user['phone'], $date, $issue, $expectation);
header('Location: RequestSend.html');
exit();

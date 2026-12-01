<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
require_once __DIR__ . '/security.php';
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();
header('Location: index.php');
exit();

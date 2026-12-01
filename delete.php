<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
require_once __DIR__ . '/security.php';
$id = require_login();

if (isset($_POST['delete'])) {
    csrf_check();
    db_query($conn, 'DELETE FROM atlasin WHERE id = ?', 'i', $id);
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Delete Account</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    header {
			background-color: #333;
			color: #fff;
			padding: 20px;
			text-align: center;
			margin-bottom: 30px;
		}
		h1 {
			margin: 0;
			font-size: 36px;
			font-weight: bold;
			text-transform: uppercase;
		}
    p {
      margin: 10px 0;
      text-align: center;
      color:red ;
      font-size: larger;
      font-family: Arial, Helvetica, sans-serif;
    }
    form {
  display: flex;
  justify-content: center;
  margin-top: 20px;
}

    input[type="submit"], input[type="button"] {
      background-color: gray;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-right: 90px;
    }
    input[type="button"] {
      background-color: gray;
      margin-left: 1000px;
    }
    input[type="submit"]:hover {
			background-color: red;
    }
    input[type="button"]:hover {
			background-color: #0ce631;
    }
  </style>
</head>
<body>
  <header>
  <h1>Delete Account</h1>
  </header>
  <p>Are you sure you want to delete your account? This action cannot be undone.</p>
  <form method="post">
    <?= csrf_field() ?>
    <input type="submit" name="delete" value="Delete Account">
    <input type="button" value="Cancel" onclick="window.location.href='atlasmoney.php'">
  </form>
</body>
</html>

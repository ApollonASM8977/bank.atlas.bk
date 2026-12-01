<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
require_once __DIR__ . '/security.php';
$id = require_login();

if (isset($_POST['reset'])) {
    csrf_check();
    $old_password     = $_POST['old_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $stored = db_row($conn, 'SELECT password FROM atlasin WHERE id = ?', 'i', $id)['password'] ?? '';

    if (!is_string($new_password) || $new_password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match";
    } elseif (strlen($new_password) < 8 || strlen($new_password) > 64) {
        $_SESSION['error'] = "Password must be 8 to 64 characters long";
    } elseif (!is_string($old_password) || !password_verify($old_password, $stored)) {
        $_SESSION['error'] = "Old password is incorrect";
    } else {
        db_query($conn, 'UPDATE atlasin SET password = ? WHERE id = ?', 'si', password_hash($new_password, PASSWORD_DEFAULT), $id);
        session_regenerate_id(true);
        $_SESSION['success'] = "Password changed successfully. Redirecting to home page...";
        header("Refresh: 3; url=atlasmoney.php");
    }
    if (isset($_SESSION['error'])) {
        header('Location: ResetPassword.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Reset Password</title>
  <style>
    /* center the form on the screen */
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-color: #f2f2f2;
    }
    
    /* style the form container */
    .form-container {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      padding: 30px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    
    /* style the form inputs */
    form label {
      font-size: 18px;
    }
    
    form input[type="password"] {
      font-size: 16px;
      padding: 10px;
      border-radius: 5px;
      border: none;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
      margin-bottom: 20px;
      width: 100%;
      max-width: 400px;
    }
    
    form input[type="submit"] {
      background-color: #4CAF50;
      color: white;
      font-size: 18px;
      border: none;
      border-radius: 5px;
      padding: 10px 20px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    
    form input[type="submit"]:hover {
      background-color: #0ce631;
    }
    input[type="button"] {
			background-color: #333;
			color: #fff;
			border: none;
			padding: 10px 20px;
			font-size: 18px;
			font-weight: bold;
			border-radius: 5px;
			cursor: pointer;
		}
		input[type="button"]:hover {
			background-color: #0ce631;
		}
    
    a {
      font-size: 16px;
      margin-top: 10px;
      color: #4CAF50;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    
    a:hover {
      color: #3e8e41;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h1>Reset Password</h1>
    <?php if (isset($_SESSION['error'])): ?>
      <div style="color: red;"><?= e($_SESSION['error']) ?></div>
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
  <div style="color: green;"><?= e($_SESSION['success']) ?></div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

    <form method="post">
  <?= csrf_field() ?>
  <label for="old_password">Old Password:</label>
  <input type="password" name="old_password" maxlength="64" required >  <br>
  <label for="new_password">New Password:</label>
  <input type="password" name="new_password" minlength="8" maxlength="64" required > <br>
  <label for="confirm_password">Confirm Password:</label>
  <input type="password" name="confirm_password" minlength="8" maxlength="64" required>
  <input type="submit" name="reset" value="Reset Password">
  <input type="button" value="Back" onclick="window.location.href='updateProfile.php'">
</form>

  </div>
</body>
</html>
    
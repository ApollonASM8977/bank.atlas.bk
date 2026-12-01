<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
require_once __DIR__ . '/security.php';
$id = require_login();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    $current = db_row($conn, 'SELECT name, email, phone FROM atlasin WHERE id = ?', 'i', $id);
    $new_name  = post_text('name')  !== '' ? post_text('name')  : $current['name'];
    $new_email = post_text('email') !== '' ? post_text('email') : $current['email'];
    $new_phone = post_text('phone') !== '' ? post_text('phone') : $current['phone'];

    if (mb_strlen($new_name) > 100) {
        $message = "Name is too long (100 characters at most).";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (!preg_match('/^\+?[0-9]{8,14}$/', $new_phone)) {
        $message = "Please enter a valid phone number (8 to 14 digits).";
    } elseif (db_row($conn, 'SELECT id FROM atlasin WHERE (email = ? OR phone = ?) AND id != ?', 'ssi', $new_email, $new_phone, $id)) {
        $message = "Email or phone already used.";
    } else {
        db_query($conn, 'UPDATE atlasin SET name = ?, email = ?, phone = ? WHERE id = ?', 'sssi', $new_name, $new_email, $new_phone, $id);
        $_SESSION['name'] = $new_name;
        $_SESSION['phone'] = $new_phone;
        $message = "Profile updated successfully.";
        header("Refresh: 3; url=atlasmoney.php");
    }
}

$row = db_row($conn, 'SELECT name, email, phone FROM atlasin WHERE id = ?', 'i', $id);
$name = $row['name'] ?? '';
$email = $row['email'] ?? '';
$phone = $row['phone'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }
        header {
			background-color: #333;
			color: #fff;
			padding: 20px;
			text-align: center;
			margin-bottom: 30px;
		}
        form {
            background-color: #fff;
            padding: 20px;
            width: 400px;
            margin: 0 auto;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }
        h2 {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
			text-transform: uppercase;
        }
        input[type=text] {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 0;
            box-sizing: border-box;
            border: 2px solid #ccc;
            border-radius: 4px;
        }
        input[type=submit] {
            background-color: #4CAF50;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        input[type=submit]:hover {
            background-color: #45a049;
        }
        a {
            text-decoration: none;
            color: #0077b5;
            font-size: 16px;
        }
        a:hover {
            color: #004471;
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
    </style>
</head>
<body>
    <header>
    <h2>Profile</h2>
    <?php if (!empty($message)) { ?>
    <p><?= e($message) ?></p>
<?php } ?>

    </header>
    <form method="post" action="updateProfile.php">
        <?= csrf_field() ?>
        <label for="name"> <b> Old Name :  <?= e($name) ?> </b> <br>New Name : </label>
        <input type="text" id="name" name="name" value="">

        <label for="email"> <b> Old Email : <?= e($email) ?></b><br>New Email : </label>
        <input type="text" id="email" name="email" value="">

        <label for="phone"><b> Old Phone: <?= e($phone) ?></b><br>New Phone : </label>
        <input type="text" id="phone" name="phone" value="" maxlength="15">

        <input type="submit" name="submit" value="Update"> <br> <br>
        <input type="button" value="Back" onclick="window.location.href='atlasmoney.php'">

        <p><a href="delete.php">Delete account</a></p>
        <p><a href="ResetPassword.php">Change password</a></p>
      
    </form>
</body>
</html>
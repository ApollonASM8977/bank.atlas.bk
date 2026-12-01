<?php // © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved ?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Reset Password</title>
  <style>
    body {
      background-color: #f2f2f2;
      font-family: Arial, sans-serif;
    }

    .container {
      margin: 0 auto;
      width: 400px;
      padding: 20px;
      background-color: #fff;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      text-align: center;
      position: relative;
    }

    h1 {
      margin-top: 0;
    }

    form {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    label,
    input {
      margin: 10px;
    }

    input[type=submit] {
      margin-top: 20px;
    }

    .error,
    .success {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      margin-top: 10px;
    }

    .error {
      color: red;
    }

    .success {
      color: green;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Reset Password</h1>
    <p>For your security, a password can only be reset after your identity is checked.</p>
    <p>Please visit an Atlas Money agent with your ID card, or contact the support team.</p>
    <input type="button" value="Back" onclick="window.location.href='index.php'">
  </div>
</body>

</html>

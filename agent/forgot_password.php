<?php
session_start();
include '../includes/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    $result = mysqli_query($conn, "SELECT * FROM agents WHERE email = '$email'");

    if (mysqli_num_rows($result) === 1) {
        if ($new_pass !== $confirm_pass) {
            $message = "<span style='color:red;'>❌ Passwords do not match.</span>";
        } else {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE agents SET password = '$hashed' WHERE email = '$email'");
            $message = "<span style='color:limegreen;'>✅ Password updated! <a href='login.php' style='color:#f09819;'>Login now</a></span>";
        }
    } else {
        $message = "<span style='color:red;'>❌ Email not found.</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Forgot Password - Agent</title>
  <link rel="stylesheet" href="../css/style.css" />
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #2b2b2b, #1c1c1c);
      font-family: 'Roboto', sans-serif;
    }

    .login-glass {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      backdrop-filter: blur(10px);
      padding: 25px;
      width: 380px;
      text-align: center;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      position: relative;
    }

    .login-glass h2 {
      color: #fff;
      margin-bottom: 30px;
      margin-top:10px;
    }

    .login-glass label {
      display: block;
      color: #ddd;
      text-align: left;
      margin-top: 10px;
    }

    .login-glass input[type="email"],
    .login-glass input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 8px;
      outline: none;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
    }

    .login-glass input[type="submit"] {
      margin-top: 40px;
      padding: 10px 20px;
      border: none;
      background: linear-gradient(90deg, #ff512f, #f09819);
      color: white;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
      transition: transform 0.2s ease;
      margin-bottom: 25px;
    }

    .login-glass input[type="submit"]:hover {
      transform: scale(1.05);
    }

    .bubbles {
      position: absolute;
      top: -40px;
      left: -40px;
      width: 100px;
      height: 100px;
      background: linear-gradient(45deg, #ff512f, #f09819);
      border-radius: 50%;
      z-index: -1;
      filter: blur(1px);
    }

    .bubbles.right {
      top: auto;
      bottom: -30px;
      left: auto;
      right: -30px;
      background: linear-gradient(45deg, #f09819, #ff512f);
    }

    .login-glass p a {
      color: #f09819;
      text-decoration: none;
    
    }

    .login-glass p a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="login-glass">
  <div class="bubbles"></div>
  <div class="bubbles right"></div>
  <h2>🔒 Reset Agent Password</h2>

  <?php if ($message) echo "<p>$message</p>"; ?>

  <form method="POST" action="" onsubmit="return validateForm();">
    <label>Email:</label>
    <input type="email" name="email" id="email" required>

    <label>New Password:</label>
    <input type="password" name="new_password" id="new_password" required>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password" id="confirm_password" required>

    <input type="submit" value="Update Password">

    <p><a href="login.php">← Back to Login</a></p>
  </form>
</div>

<script>
function validateForm() {
  const pass = document.getElementById("new_password").value;
  const confirm = document.getElementById("confirm_password").value;

  if (pass.length < 6) {
    alert("Password must be at least 6 characters.");
    return false;
  }

  if (pass !== confirm) {
    alert("Passwords do not match.");
    return false;
  }

  return true;
}
</script>

</body>
</html>

<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$user_id = $_SESSION['user'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    $sql = "SELECT password FROM users WHERE id = $user_id";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if (!password_verify($old_pass, $user['password'])) {
        $message = "<div class='alert alert-danger'>❌ Old password is incorrect.</div>";
    } elseif ($new_pass !== $confirm_pass) {
        $message = "<div class='alert alert-danger'>❌ New passwords do not match.</div>";
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password = '$hashed' WHERE id = $user_id");
        $message = "<div class='alert alert-success'>✅ Password updated successfully.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Change Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    .page-header {
      background: linear-gradient(90deg, #2e3e4e, #34495e);
      padding: 50px 20px 30px;
      color: #fff;
      text-align: center;
      border-bottom: 4px solid #f39c12;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .page-header h1 {
      font-size: 30px;
      color: #f39c12;
      font-weight: bold;
      margin: 0;
      animation: fadeInDown 1s ease;
    }

    .container-box {
      background: #fff;
      border-radius: 16px;
      padding: 40px 30px;
      max-width: 550px;
      margin: 40px auto;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      animation: fadeInUp 0.5s ease;
    }

    form label {
      font-weight: bold;
      color: #2e3e4e;
      margin-bottom: 5px;
      display: block;
    }

    input[type="password"] {
      width: 100%;
      padding: 12px 14px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-bottom: 20px;
      font-size: 15px;
      transition: 0.3s ease;
    }

    input[type="password"]:focus {
      outline: none;
      border-color: #f39c12;
      background-color: #fef8e7;
    }

    .btn-update {
      background: linear-gradient(to right, #f6c90e, #f39c12);
      color: #fff;
      padding: 12px;
      border: none;
      width: 100%;
      font-weight: bold;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .btn-update:hover {
      background: linear-gradient(to right, #f1b105, #e67e22);
      transform: scale(1.02);
    }

    .alert {
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 6px;
      font-weight: bold;
      text-align: center;
    }

    .alert-danger {
      background-color: #fbeaea;
      color: #c0392b;
    }

    .alert-success {
      background-color: #e8f8f5;
      color: #1abc9c;
    }

    .back-link {
      text-align: center;
      margin-top: 20px;
    }

    .back-link a {
      background-color: #34495e;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s ease;
    }

    .back-link a:hover {
      background-color: #2c3e50;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 576px) {
      .container-box {
        padding: 30px 20px;
        margin: 30px 15px;
      }

      .btn-update {
        font-size: 15px;
      }
    }
  </style>
</head>
<body>

<div class="page-header my-5">
  <h1><i class="fas fa-lock"></i> Change Your Password</h1>
</div>

<div class="container-box">
  <?= $message ?>

  <form method="POST" action="">
    <label for="old_password">Old Password:</label>
    <input type="password" name="old_password" id="old_password" required>

    <label for="new_password">New Password:</label>
    <input type="password" name="new_password" id="new_password" required>

    <label for="confirm_password">Confirm New Password:</label>
    <input type="password" name="confirm_password" id="confirm_password" required>

    <button type="submit" class="btn-update my-4"><i class="fas fa-key"></i> Update Password</button>
  </form>

  <div class="back-link">
    <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>



<?php
include '../includes/db.php';
include '../includes/header.php';

$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $sql = "SELECT status FROM agents WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if ($row['status'] == 'approved') {
            $status = "<span class='text-success'>✅ Your account has been approved. You can now login.</span>";
        } elseif ($row['status'] == 'pending') {
            $status = "<span class='text-warning'>⏳ Your account is still pending approval.</span>";
        } elseif ($row['status'] == 'rejected') {
            $status = "<span class='text-danger'>❌ Your account has been rejected. Please contact admin.</span>";
        }
    } else {
        $status = "<span class='text-secondary'>⚠️ Email not found. Please check and try again.</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Check Approval Status</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background: #f8f9fc;
      font-family: 'Segoe UI', sans-serif;
      padding: 40px;
    }
    .status-box {
      background: #ffffff;
      max-width: 500px;
      margin: auto;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    h2 {
      text-align: center;
      color: #4e73df;
      margin-bottom: 25px;
    }
    .form-group label {
      font-weight: 600;
      color: #333;
    }
    .btn-check {
      background-color: #1cc88a;
      color: white;
      width: 100%;
    }
    .btn-check:hover {
      background-color: #17a673;
    }
    .status-message {
      margin-top: 20px;
      font-size: 16px;
      text-align: center;
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 20px;
    }
  </style>
</head>
<body>

<div class="status-box">
  <h2>Check Agent Approval Status</h2>

  <form method="POST" action="">
    <div class="form-group">
      <label for="email">Enter your registered email:</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-check">Check Status</button>
  </form>

  <?php if (!empty($status)) echo "<div class='status-message'>$status</div>"; ?>

  <a href="login.php" class="back-link">&larr; Back to Login</a>
</div>



<?php include '../includes/footer.php'; ?>
</body>
</html>



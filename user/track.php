<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';
include '../includes/header.php';

$consignment = "";
$data = null;
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $consignment = trim($_POST['consignment']);

    $sql = "SELECT * FROM couriers WHERE consignment_no = '$consignment'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $data = mysqli_fetch_assoc($result);

        // Optional tracking history logic
        $user_id = $_SESSION['user'];
        $check = mysqli_query($conn, "SELECT * FROM tracking_history WHERE user_id = $user_id AND consignment_no = '$consignment'");
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO tracking_history (user_id, consignment_no) VALUES ($user_id, '$consignment')");
        } else {
            mysqli_query($conn, "UPDATE tracking_history SET tracked_at = NOW() WHERE user_id = $user_id AND consignment_no = '$consignment'");
        }

    } else {
        $message = "❌ No shipment found for consignment number: <strong>" . htmlspecialchars($consignment) . "</strong>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Track Shipment</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    <?=  "" ?>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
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
      font-size: 32px;
      color: #f39c12;
      font-weight: bold;
      margin-bottom: 10px;
      animation: fadeInDown 1s ease;
    }

    .container-box {
      background: #fff;
      border-radius: 16px;
      padding: 40px 30px;
      max-width: 950px;
      margin: 40px auto;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      animation: fadeInUp 0.5s ease;
    }

    .track-form {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-bottom: 25px;
    }

    .track-form input[type="text"] {
      padding: 12px 14px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    .btn {
      padding: 10px 18px;
      border-radius: 8px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 14px;
    }

    .btn i {
      margin-right: 6px;
    }

    .btn-track {
      background: linear-gradient(to right, #f6c90e, #f39c12);
      color: #fff;
    }

    .btn-track:hover {
      background: linear-gradient(to right, #f1b105, #e67e22);
    }

    .btn-secondary, .btn-outline-dark {
      background-color: #2e3e4e;
      color: white;
      margin-top: 20px;
      border: none;
    }

    .btn-outline-dark:hover {
      background-color: #1c2833;
    }

    .btn-danger {
      background-color: #e74c3c;
      color: white;
    }

    .btn-danger:hover {
      background-color: #c0392b;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 25px;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background: #f39c12;
      color: white;
    }

    tr:hover {
      background-color: #f9f9f9;
    }

    .back-links {
      margin-top: 30px;
      text-align: center;
    }

    .alert-msg {
      text-align: center;
      color: red;
      margin-top: 20px;
      font-weight: bold;
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
      .track-form input,
      .btn {
        width: 100%;
      }

      table, thead, tbody, th, td, tr {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

<div class="page-header mt-5">
  <h1><i class="fas fa-search-location"></i> Track Your Shipment</h1>
</div>

<div class="container-box">
  <h3 style="text-align:center; color:#2e3e4e;">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h3>

  <form method="POST" class="track-form">
    <label for="consignment">Enter Consignment Number:</label>
    <input type="text" id="consignment" name="consignment" required value="<?= htmlspecialchars($consignment) ?>">
    <input type="submit" value="Track" class="btn btn-track">
  </form>

  <?php if ($message): ?>
    <p class="alert-msg"><?= $message ?></p>
  <?php endif; ?>

  <?php if ($data): ?>
    <table class="table table-bordered">
      <tr>
        <th>Consignment No</th><td><?= htmlspecialchars($data['consignment_no']) ?></td>
        <th>Status</th>
        <td><?= $data['status'] ? ucfirst($data['status']) : "<em style='color:gray;'>Unknown</em>" ?></td>
      </tr>
      <tr>
        <th>Sender Name</th><td><?= htmlspecialchars($data['sender_name']) ?></td>
        <th>Sender Address</th><td><?= htmlspecialchars($data['sender_address']) ?></td>
      </tr>
      <tr>
        <th>Receiver Name</th><td><?= htmlspecialchars($data['receiver_name']) ?></td>
        <th>Receiver Address</th><td><?= htmlspecialchars($data['receiver_address']) ?></td>
      </tr>
      <tr>
        <th>Origin City</th><td><?= htmlspecialchars($data['origin_city']) ?></td>
        <th>Destination City</th><td><?= htmlspecialchars($data['destination_city']) ?></td>
      </tr>
      <tr>
        <th>Booking Date</th><td><?= htmlspecialchars($data['booking_date']) ?></td>
        <th>Delivery Date</th><td><?= htmlspecialchars($data['delivery_date']) ?></td>
      </tr>
    </table>

    <div class="text-center">
      <a href="print.php?consignment=<?= urlencode($data['consignment_no']) ?>" target="_blank" class="btn btn-outline-dark">
        <i class="fas fa-print"></i> Print Shipment Info
      </a>
    </div>
  <?php endif; ?>

  <div class="back-links">
    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <a href="logout.php" class="btn btn-danger mt-4"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

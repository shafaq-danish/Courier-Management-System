<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$cid = $_GET['id'] ?? null;

if (!$cid) {
    header("Location: manage_couriers.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM couriers WHERE id = $cid");
if (mysqli_num_rows($result) != 1) {
    die("❌ Courier not found.");
}
$courier = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $consignment = $_POST['consignment_no'];
    $status = $_POST['status'];
    $sender = $_POST['sender_name'];
    $sender_address = $_POST['sender_address'];
    $receiver = $_POST['receiver_name'];
    $receiver_address = $_POST['receiver_address'];
    $origin = $_POST['origin_city'];
    $destination = $_POST['destination_city'];
    $booking = $_POST['booking_date'];
    $delivery = $_POST['delivery_date'];

    $update = "UPDATE couriers SET 
        consignment_no='$consignment',
        status='$status',
        sender_name='$sender',
        sender_address='$sender_address',
        receiver_name='$receiver',
        receiver_address='$receiver_address',
        origin_city='$origin',
        destination_city='$destination',
        booking_date='$booking',
        delivery_date='$delivery'
        WHERE id = $cid";

    mysqli_query($conn, $update);
    $_SESSION['success'] = "✅ Courier updated successfully.";
    header("Location: manage_couriers.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Courier</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
    }

    .page-header {
      background: linear-gradient(90deg, #2e3e4e, #34495e);
      padding: 40px 20px 25px;
      text-align: center;
      color: #fff;
      border-bottom: 4px solid #f39c12;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .page-header h1 {
      font-size: 32px;
      color: #f39c12;
      animation: fadeInDown 1s ease-in-out;
    }

    .form-container {
      max-width: 850px;
      margin: 50px auto;
      background: #ffffff;
      border-radius: 12px;
      padding: 35px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
      animation: fadeIn 0.5s ease-in-out;
    }

    .form-row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .form-group {
      flex: 1 1 100%;
      box-sizing: border-box;
    }

    @media (min-width: 768px) {
      .form-group {
        flex: 1 1 calc(50% - 10px);
      }
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
      color: #34495e;
    }

    .form-control {
      width: 100%;
      padding: 10px 14px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-bottom: 20px;
      font-size: 15px;
      box-sizing: border-box;
    }

    .form-control:focus {
      border-color: #f39c12;
      background-color: #fffdf2;
      outline: none;
    }

    .btn-submit {
      background: linear-gradient(to right, #f6c90e, #f39c12);
      border: none;
      padding: 12px;
      width: 100%;
      font-size: 16px;
      font-weight: bold;
      border-radius: 8px;
      color: white;
      transition: 0.3s ease;
      margin-top: 15px;
    }

    .btn-submit:hover {
      background: linear-gradient(to right, #e67e22, #f39c12);
      transform: scale(1.02);
    }

    .links {
      text-align: center;
      margin-top: 30px;
    }

    .links a {
      display: inline-block;
      margin: 10px 15px 0;
      background: #34495e;
      color: white;
      padding: 10px 25px;
      text-decoration: none;
      border-radius: 8px;
      transition: 0.3s;
    }

    .links a:hover {
      background-color: #2c3e50;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<div class="page-header my-5">
  <h1>✏️ Edit Courier (ID: <?= $courier['id'] ?>)</h1>
</div>

<div class="form-container">
  <form method="POST" action="">
    <div class="form-row">
      <div class="form-group">
        <label>Consignment No:</label>
        <input type="text" name="consignment_no" class="form-control" value="<?= $courier['consignment_no'] ?>" required>
      </div>
      <div class="form-group">
        <label>Status:</label>
        <select name="status" class="form-control" required>
          <option value="in progress" <?= $courier['status'] == 'in progress' ? 'selected' : '' ?>>In Progress</option>
          <option value="delivered" <?= $courier['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
          <option value="cancelled" <?= $courier['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Sender Name:</label>
        <input type="text" name="sender_name" class="form-control" value="<?= $courier['sender_name'] ?>" required>
      </div>
      <div class="form-group">
        <label>Sender Address:</label>
        <input type="text" name="sender_address" class="form-control" value="<?= $courier['sender_address'] ?>" required>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Receiver Name:</label>
        <input type="text" name="receiver_name" class="form-control" value="<?= $courier['receiver_name'] ?>" required>
      </div>
      <div class="form-group">
        <label>Receiver Address:</label>
        <input type="text" name="receiver_address" class="form-control" value="<?= $courier['receiver_address'] ?>" required>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Origin City:</label>
        <input type="text" name="origin_city" class="form-control" value="<?= $courier['origin_city'] ?>" required>
      </div>
      <div class="form-group">
        <label>Destination City:</label>
        <input type="text" name="destination_city" class="form-control" value="<?= $courier['destination_city'] ?>" required>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Booking Date:</label>
        <input type="date" name="booking_date" class="form-control" value="<?= $courier['booking_date'] ?>" required>
      </div>
      <div class="form-group">
        <label>Delivery Date:</label>
        <input type="date" name="delivery_date" class="form-control" value="<?= $courier['delivery_date'] ?>">
      </div>
    </div>

    <button type="submit" class="btn-submit"><i class="fas fa-edit"></i> Update Courier</button>
  </form>

  <div class="links">
    <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <a href="manage_couriers.php"><i class="fas fa-list"></i> Manage Couriers</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

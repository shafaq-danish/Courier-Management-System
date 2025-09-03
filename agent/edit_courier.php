<?php
session_start();
if (!isset($_SESSION['agent'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';


$agent_id = $_SESSION['agent'];
$cid = $_GET['id'] ?? null;

// Get agent's branch city
$agentQuery = mysqli_query($conn, "SELECT branch_city FROM agents WHERE id = $agent_id");
$agent = mysqli_fetch_assoc($agentQuery);
$branch_city = $agent['branch_city'];

if (!$cid) {
    header("Location: view_branch_couriers.php");
    exit();
}

// Fetch courier that belongs to this branch
$result = mysqli_query($conn, "SELECT * FROM couriers WHERE id = $cid AND origin_city = '$branch_city'");
if (mysqli_num_rows($result) != 1) {
    die("❌ Access denied or courier not found.");
}
$courier = mysqli_fetch_assoc($result);

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $consignment = $_POST['consignment_no'];
    $receiver    = $_POST['receiver_name'];
    $receiver_address = $_POST['receiver_address'] ?? ''; 
    $destination = $_POST['destination_city'];
    $status      = $_POST['status'];
    $booking     = $_POST['booking_date'];
    $delivery    = $_POST['delivery_date'];

    $update = "UPDATE couriers SET 
        consignment_no='$consignment',
        receiver_name='$receiver',
        receiver_address='$receiver_address',
        destination_city='$destination',
        status='$status',
        booking_date='$booking',
        delivery_date='$delivery'
        WHERE id = $cid AND origin_city = '$branch_city'";

    mysqli_query($conn, $update);
    $_SESSION['success'] = "✅ Courier updated successfully.";
    header("Location: view_branch_couriers.php");
    exit();
}
include '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Courier</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: linear-gradient(135deg, #f4f7fa, #e8edf3);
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

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-box {
      max-width: 850px;
      margin: 40px auto;
      background: #ffffff;
      border-radius: 12px;
      padding: 40px 30px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
      animation: fadeIn 0.5s ease-in-out;
    }

    .form-box h2 {
      display: none;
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
      margin-top: 10px;
    }

    .btn-submit:hover {
      background: linear-gradient(to right, #e67e22, #f39c12);
      transform: scale(1.02);
    }

    .back-link {
      display: inline-block;
      margin-top: 25px;
      background: #34495e;
      color: white;
      padding: 10px 25px;
      text-decoration: none;
      border-radius: 8px;
      transition: 0.3s;
    }

    .back-link:hover {
      background-color: #2c3e50;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 576px) {
      .form-box {
        padding: 25px 20px;
      }
    }
  </style>
</head>
<body>

<div class="page-header my-5">
  <h1>✏️ Edit Courier (ID: <?= $courier['id'] ?>)</h1>
</div>

<div class="form-box">
  <form method="POST" onsubmit="return validateForm();">
    <!-- Row 1 -->
    <div class="row">
      <div class="col-md-6">
        <label>Consignment No:</label>
        <input type="text" name="consignment_no" id="consignment_no" class="form-control" value="<?= $courier['consignment_no'] ?>">
      </div>
      <div class="col-md-6">
        <label>Status:</label>
        <select name="status" id="status" class="form-control">
          <option value="">-- Select Status --</option>
          <option value="in progress" <?= $courier['status'] == 'in progress' ? 'selected' : '' ?>>In Progress</option>
          <option value="delivered" <?= $courier['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
          <option value="cancelled" <?= $courier['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
      </div>
    </div>

    <!-- Row 2 -->
    <div class="row">
      <div class="col-md-6">
        <label>Receiver Name:</label>
        <input type="text" name="receiver_name" id="receiver_name" class="form-control" value="<?= $courier['receiver_name'] ?>">
      </div>
      <div class="col-md-6">
        <label>Receiver Address:</label>
        <input type="text" name="receiver_address" id="receiver_address" class="form-control" value="<?= $courier['receiver_address'] ?>">
      </div>
    </div>

    <!-- Row 3 -->
    <div class="row">
      <div class="col-md-6">
        <label>Origin City:</label>
        <input type="text" name="origin_city" class="form-control" value="<?= $branch_city ?>" readonly>
      </div>
      <div class="col-md-6">
        <label>Destination City:</label>
        <input type="text" name="destination_city" id="destination_city" class="form-control" value="<?= $courier['destination_city'] ?>">
      </div>
    </div>

    <!-- Row 4 -->
    <div class="row">
      <div class="col-md-6">
        <label>Booking Date:</label>
        <input type="date" name="booking_date" id="booking_date" class="form-control" value="<?= $courier['booking_date'] ?>">
      </div>
      <div class="col-md-6">
        <label>Delivery Date:</label>
        <input type="date" name="delivery_date" id="delivery_date" class="form-control" value="<?= $courier['delivery_date'] ?>">
      </div>
    </div>

    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Update Courier</button>
  </form>

  <div class="text-center">
    <a href="view_branch_couriers.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Couriers</a>
  </div>
</div>

<script>
  function validateForm() {
    const fields = [
      'consignment_no', 'status', 'receiver_name',
      'receiver_address', 'destination_city', 'booking_date'
    ];

    for (let id of fields) {
      const el = document.getElementById(id);
      if (!el.value.trim()) {
        alert(`${id.replace('_', ' ').toUpperCase()} is required.`);
        el.focus();
        return false;
      }
    }
    return true;
  }
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>

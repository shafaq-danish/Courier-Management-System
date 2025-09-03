<?php
session_start();
if (!isset($_SESSION['agent'])) {
    header("Location: login.php");
    exit();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../includes/db.php';


$agent_id = $_SESSION['agent'];
$agentQuery = mysqli_query($conn, "SELECT branch_city FROM agents WHERE id = $agent_id");
$agent = mysqli_fetch_assoc($agentQuery);
$branch_city = $agent['branch_city'];

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $consignment       = $_POST['consignment_no'];
    $status            = $_POST['status'];
    $sender            = $_POST['sender_name'];
    $sender_address    = $_POST['sender_address'];
    $receiver          = $_POST['receiver_name'];
    $receiver_address  = $_POST['receiver_address'];
    $origin            = $_POST['origin_city'];
    $destination       = $_POST['destination_city'];
    $booking           = $_POST['booking_date'];
    $delivery          = $_POST['delivery_date'];

    // ✅ Validate ENUM value
    $allowed_statuses = ['in transit', 'delivered', 'cancelled'];
    if (!in_array($status, $allowed_statuses)) {
        $status = 'in transit';
    }

    $sql = "INSERT INTO couriers 
            (consignment_no, status, sender_name, sender_address, receiver_name, receiver_address, origin_city, destination_city, booking_date, delivery_date, agent_id)
            VALUES 
            ('$consignment', '$status', '$sender', '$sender_address', '$receiver', '$receiver_address', '$origin', '$destination', '$booking', '$delivery', '$agent_id')";

   if (mysqli_query($conn, $sql)) {
     echo "<script>
         alert('Courier added successfully!');
        window.location.href = 'dashboard.php';
         </script>";
    exit(); // 🚫 Stop further output
} else {
    // Show raw SQL error directly for debugging
    die("❌ SQL Error: " . mysqli_error($conn));
}
}
include '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Courier</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
    }

    .page-header {
      background: linear-gradient(90deg, #2e3e4e, #34495e);
      padding: 50px 20px 30px;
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

    .form-box {
      max-width: 850px;
      margin: 40px auto;
      background: #ffffff;
      border-radius: 12px;
      padding: 40px 30px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
      animation: fadeIn 0.5s ease-in-out;
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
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
      margin-top: 15px;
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

    .alert {
      background: #eafaf1;
      border-left: 4px solid #28a745;
      color: #155724;
      padding: 12px;
      font-weight: bold;
      margin-bottom: 25px;
      border-radius: 6px;
      text-align: center;
    }

    @keyframes fadeInDown {
      0% { opacity: 0; transform: translateY(-30px); }
      100% { opacity: 1; transform: translateY(0); }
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

  <div class="page-header text-center my-5">
    <h1>📦 Add Courier (<?= $branch_city ?> Branch)</h1>
  </div>

  <div class="form-box">
    <?php if (!empty($message)) echo "<div class='alert'>$message</div>"; ?>

    <form method="POST" onsubmit="return validateForm()">
      <div class="row">
        <div class="col-md-6">
          <label>Consignment No</label>
          <input type="text" name="consignment_no" id="consignment_no" class="form-control">
        </div>
        <div class="col-md-6">
          <label>Status</label>
          <select name="status" id="status" class="form-control">
            <option value="">-- Select Status --</option>
            <option value="in transit">In Transit</option>
            <option value="delivered">Delivered</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <label>Sender Name</label>
          <input type="text" name="sender_name" id="sender_name" class="form-control">
        </div>
        <div class="col-md-6">
          <label>Sender Address</label>
          <input type="text" name="sender_address" id="sender_address" class="form-control">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <label>Receiver Name</label>
          <input type="text" name="receiver_name" id="receiver_name" class="form-control">
        </div>
        <div class="col-md-6">
          <label>Receiver Address</label>
          <input type="text" name="receiver_address" id="receiver_address" class="form-control">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <label>Origin City</label>
          <input type="text" name="origin_city" class="form-control" value="<?= $branch_city ?>" readonly>
        </div>
        <div class="col-md-6">
          <label>Destination City</label>
          <input type="text" name="destination_city" id="destination_city" class="form-control">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <label>Booking Date</label>
          <input type="date" name="booking_date" id="booking_date" class="form-control">
        </div>
        <div class="col-md-6">
          <label>Delivery Date</label>
          <input type="date" name="delivery_date" id="delivery_date" class="form-control">
        </div>
      </div>

      <button type="submit" class="btn-submit"><i class="fas fa-plus"></i> Add Courier</button>
    </form>

    <div class="text-center">
      <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
  </div>

  <script>
    function validateForm() {
      const fields = [
        'consignment_no', 'status', 'sender_name', 'sender_address',
        'receiver_name', 'receiver_address', 'destination_city', 'booking_date'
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

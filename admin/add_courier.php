<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$customers = mysqli_query($conn, "SELECT id, name, city FROM customers ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $consignment = $_POST['consignment_no'];
    $sender = $_POST['sender_name'];
    $receiver = $_POST['receiver_name'];
    $origin = $_POST['origin_city'];
    $destination = $_POST['destination_city'];
    $status = $_POST['status'];
    $booking = $_POST['booking_date'];
    $delivery = $_POST['delivery_date'];
    $customer_id = $_POST['customer_id'];

    $sql = "INSERT INTO couriers (consignment_no, sender_name, receiver_name, origin_city, destination_city, status, booking_date, delivery_date, customer_id)
            VALUES ('$consignment', '$sender', '$receiver', '$origin', '$destination', '$status', '$booking', '$delivery', $customer_id)";

    if (mysqli_query($conn, $sql)) {
        $msg = "<div class='alert alert-success text-center'>📦 Courier added and linked to customer.</div>";
    } else {
        $msg = "<div class='alert alert-danger text-center'>❌ Failed to add courier.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Courier</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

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

    .form-container {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      animation: fadeInUp 0.5s ease;
    }

    label {
      font-weight: 600;
      color: #2c3e50;
    }

    .form-control,
    .form-select {
      border-radius: 8px;
      border: 1px solid #ccc;
      padding: 10px 12px;
      transition: all 0.3s ease;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: #f39c12;
      background: #fefae0;
      outline: none;
    }

    .btn-primary {
      background: linear-gradient(to right, #f6c90e, #f39c12);
      border: none;
      padding: 10px 20px;
      font-weight: bold;
      color: white;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: linear-gradient(to right, #f1b105, #e67e22);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .btn-secondary {
      background-color: #34495e;
      color: white;
      border-radius: 8px;
      padding: 10px 20px;
      margin-left: 10px;
      transition: 0.3s ease;
    }

    .btn-secondary:hover {
      background-color: #2c3e50;
    }

    .alert {
      margin-bottom: 25px;
      font-size: 15px;
      padding: 12px;
      border-radius: 8px;
    }

    .error {
      color: red;
      font-size: 13px;
      margin-top: -10px;
      margin-bottom: 10px;
    }

    @keyframes fadeInUp {
      from {opacity: 0; transform: translateY(30px);}
      to   {opacity: 1; transform: translateY(0);}
    }

    @keyframes fadeInDown {
      from {opacity: 0; transform: translateY(-20px);}
      to   {opacity: 1; transform: translateY(0);}
    }

    @media (max-width: 768px) {
      .form-container {
        padding: 25px 20px;
      }
    }
  </style>
</head>
<body>

<div class="page-header my-5">
  <h1><i class="fas fa-box-open"></i> Add New Courier</h1>
</div>

<div class="form-container">
  <?php if (isset($msg)) echo $msg; ?>

  <form method="POST" onsubmit="return validateCourierForm()">
    <div class="row mb-3">
      <div class="col">
        <label>Consignment No</label>
        <input type="text" name="consignment_no" class="form-control" id="consignment_no">
        <div class="error" id="errorConsignment"></div>
      </div>
      <div class="col">
        <label>Status</label>
        <select name="status" class="form-select" id="status">
          <option value="">-- Select Status --</option>
          <option value="in progress">In Progress</option>
          <option value="delivered">Delivered</option>
          <option value="cancelled">Cancelled</option>
        </select>
        <div class="error" id="errorStatus"></div>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col">
        <label>Sender Name</label>
        <input type="text" name="sender_name" class="form-control" id="sender_name">
        <div class="error" id="errorSender"></div>
      </div>
      <div class="col">
        <label>Sender Address</label>
        <input type="text" name="sender_address" class="form-control" id="sender_address">
        <div class="error" id="errorSenderAddr"></div>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col">
        <label>Receiver Name</label>
        <input type="text" name="receiver_name" class="form-control" id="receiver_name">
        <div class="error" id="errorReceiver"></div>
      </div>
      <div class="col">
        <label>Receiver Address</label>
        <input type="text" name="receiver_address" class="form-control" id="receiver_address">
        <div class="error" id="errorReceiverAddr"></div>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col">
        <label>Origin City</label>
        <input type="text" name="origin_city" class="form-control" id="origin_city">
        <div class="error" id="errorOrigin"></div>
      </div>
      <div class="col">
        <label>Destination City</label>
        <input type="text" name="destination_city" class="form-control" id="destination_city">
        <div class="error" id="errorDest"></div>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col">
        <label>Booking Date</label>
        <input type="date" name="booking_date" class="form-control" id="booking_date">
        <div class="error" id="errorBooking"></div>
      </div>
      <div class="col">
        <label>Delivery Date</label>
        <input type="date" name="delivery_date" class="form-control">
      </div>
    </div>

    <div class="mb-3">
      <label>Link to Customer</label>
      <select name="customer_id" class="form-select" id="customer_id">
        <option value="">-- Select Customer --</option>
        <?php while ($cust = mysqli_fetch_assoc($customers)): ?>
          <option value="<?= $cust['id'] ?>">
            <?= $cust['name'] ?> (<?= $cust['city'] ?>)
          </option>
        <?php endwhile; ?>
      </select>
      <div class="error" id="errorCustomer"></div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Add Courier</button>
    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </form>
</div>

<script>
function validateCourierForm() {
  let isValid = true;

  const fields = [
    { id: "consignment_no", error: "errorConsignment", message: "Consignment No is required." },
    { id: "status", error: "errorStatus", message: "Please select a status." },
    { id: "sender_name", error: "errorSender", message: "Sender name is required." },
    { id: "sender_address", error: "errorSenderAddr", message: "Sender address is required." },
    { id: "receiver_name", error: "errorReceiver", message: "Receiver name is required." },
    { id: "receiver_address", error: "errorReceiverAddr", message: "Receiver address is required." },
    { id: "origin_city", error: "errorOrigin", message: "Origin city is required." },
    { id: "destination_city", error: "errorDest", message: "Destination city is required." },
    { id: "booking_date", error: "errorBooking", message: "Booking date is required." },
    { id: "customer_id", error: "errorCustomer", message: "Please select a customer." },
  ];

  fields.forEach(field => {
    const value = document.getElementById(field.id).value.trim();
    const errorDiv = document.getElementById(field.error);
    if (!value) {
      errorDiv.innerText = field.message;
      isValid = false;
    } else {
      errorDiv.innerText = "";
    }
  });

  return isValid;
}
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>

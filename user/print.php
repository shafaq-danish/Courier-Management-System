<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php"); 
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

if (!isset($_GET['consignment'])) {
    echo "❌ Invalid access. No consignment number.";
    exit();
}

$consignment = $_GET['consignment'];
$sql = "SELECT * FROM couriers WHERE consignment_no = '$consignment'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) != 1) {
    echo "❌ Shipment not found.";
    exit();
}
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Print Shipment Details</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

    .container-box {
      background: #fff;
      border-radius: 16px;
      max-width: 1000px;
      margin: 40px auto;
      padding: 40px 30px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      animation: fadeInUp 0.5s ease;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    td {
      padding: 14px 16px;
      border: 1px solid #ddd;
      vertical-align: top;
      font-size: 15px;
    }

    td.label {
      background-color: #fef8e7;
      color: #34495e;
      font-weight: bold;
      width: 25%;
    }

    .btn-container {
      text-align: center;
      margin-top: 30px;
    }

    .btn-custom {
      background: linear-gradient(to right, #f6c90e, #f39c12);
      color: white;
      padding: 10px 22px;
      font-size: 15px;
      border: none;
      margin: 10px 6px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn-custom:hover {
      background: linear-gradient(to right, #f1b105, #e67e22);
      transform: translateY(-1px);
    }

    @media print {
      .btn-container, .page-header {
        display: none;
      }
      body {
        background: #fff;
        padding: 0;
      }
      .container-box {
        box-shadow: none;
        margin-top: 0;
        padding: 0;
      }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
      td {
        font-size: 14px;
      }
      .btn-custom {
        width: 100%;
        margin: 10px 0;
      }
    }
  </style>
</head>
<body>

<div class="page-header my-5">
  <h1><i class="fas fa-print"></i> Shipment Print Preview</h1>
</div>

<div class="container-box">
  <table>
      <tr>
          <td class="label">Consignment No</td>
          <td><?= $data['consignment_no'] ?></td>
          <td class="label">Status</td>
          <td><?= ucfirst($data['status']) ?></td>
      </tr>
      <tr>
          <td class="label">Sender Name</td>
          <td><?= $data['sender_name'] ?></td>
          <td class="label">Sender Address</td>
          <td><?= $data['sender_address'] ?></td>
      </tr>
      <tr>
          <td class="label">Receiver Name</td>
          <td><?= $data['receiver_name'] ?></td>
          <td class="label">Receiver Address</td>
          <td><?= $data['receiver_address'] ?></td>
      </tr>
      <tr>
          <td class="label">Origin City</td>
          <td><?= $data['origin_city'] ?></td>
          <td class="label">Destination City</td>
          <td><?= $data['destination_city'] ?></td>
      </tr>
      <tr>
          <td class="label">Booking Date</td>
          <td><?= $data['booking_date'] ?></td>
          <td class="label">Delivery Date</td>
          <td><?= $data['delivery_date'] ?></td>
      </tr>
  </table>

  <div class="btn-container">
    <button onclick="window.print()" class="btn-custom"><i class="fas fa-print"></i> Print This Page</button>
    <a href="dashboard.php" class="btn-custom"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>
</div>

</body>
</html>

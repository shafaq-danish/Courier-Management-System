<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$sql = "SELECT * FROM couriers";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Courier Records</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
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
      font-size: 30px;
      color: #f39c12;
      animation: fadeInDown 0.9s ease-in-out;
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .table-container {
      max-width: 95%;
      margin: 30px auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.07);
      animation: fadeIn 0.7s ease-in-out;
      overflow-x: auto;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    table th {
      background: #e3f6f5;
      color: #4e73df;
      font-weight: bold;
      padding: 10px;
      text-align: center;
    }

    table td {
      text-align: center;
      padding: 10px;
      color: #34495e;
      font-size: 15px;
      vertical-align: middle;
    }

    table tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .back-links {
      text-align: center;
      margin-top: 30px;
    }

    .back-links a {
      margin: 10px;
      padding: 10px 20px;
      border-radius: 6px;
      font-weight: 500;
    }

    .btn-secondary:hover {
      background-color: #5a6268;
    }

    .btn-info:hover {
      background-color: #138496;
    }

    @media (max-width: 768px) {
      table th, table td {
        font-size: 13px;
        padding: 8px;
      }
    }
  </style>
</head>
<body>

<div class="page-header my-5">
  <h1>📦 All Courier Records</h1>
</div>

<div class="table-container">
  <table border="1">
    <thead>
      <tr>
        <th>ID</th>
        <th>Consignment No</th>
        <th>Sender</th>
        <th>Sender Address</th>
        <th>Receiver</th>
        <th>Receiver Address</th>
        <th>Origin</th>
        <th>Destination</th>
        <th>Booking Date</th>
        <th>Delivery Date</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['consignment_no'] ?></td>
          <td><?= $row['sender_name'] ?></td>
          <td><?= $row['sender_address'] ?></td>
          <td><?= $row['receiver_name'] ?></td>
          <td><?= $row['receiver_address'] ?></td>
          <td><?= $row['origin_city'] ?></td>
          <td><?= $row['destination_city'] ?></td>
          <td><?= $row['booking_date'] ?></td>
          <td><?= $row['delivery_date'] ?></td>
          <td><?= ucfirst($row['status']) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <div class="back-links">
    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <a href="manage_couriers.php" class="btn btn-info"><i class="fas fa-box"></i> Go to Manage Couriers</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

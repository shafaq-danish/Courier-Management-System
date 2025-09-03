<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

// Get user ID and name from session
$user_id   = $_SESSION['user'];
$user_name = $_SESSION['user_name'];

// Fetch user shipment stats
$total     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE user_id = $user_id"))['c'];
$inTransit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE user_id = $user_id AND status = 'in transit'"))['c'];
$delivered = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE user_id = $user_id AND status = 'delivered'"))['c'];
$cancelled = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE user_id = $user_id AND status = 'cancelled'"))['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard - Courier Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background-color: #f5f7fb }
    .card-summary {
      color: #fff;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
    }
    .heading{
         margin:0px;
     
      padding: 20px;
      text-align: center;
      font-size: 26px;
      color: #2b7a78;
      width: 100%;
    }
    .bg-orange { background-color: #f39c12; }
    .bg-blue { background-color: #3498db; }
    .bg-green { background-color: #27ae60; }
    .bg-red { background-color: #e74c3c; }
    .sidebar {
      background: #2e3e4e;
      height: 100vh;
      position: fixed;
      width: 250px;
      color: #fff;
    }
    .action-links {
        margin-top: 40px;
    }

    .action-links a {
        display: inline-block;
        margin: 10px 10px 0 0;
        padding: 12px 20px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s ease;
    }

    .action-links a.btn-add { background-color: #20c997; color: white; }
    .action-links a.btn-view { background-color: #6f42c1; color: white; }
    .action-links a.btn-logout { background-color: #e74c3c; color: white; }

    .action-links a:hover {
        opacity: 0.9;
    }
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 20px;
        }

        .sidebar {
            position: static;
            height: auto;
            width: 100%;
        }
      }
    .sidebar a {
      color: #fff;
      display: block;
      padding: 15px;
      text-decoration: none;
    }
    .sidebar a:hover {
      background: #1f2d3d;
    }
    .main {
      margin-left: 250px;
      padding: 30px;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h4 class="text-center py-4">👤 User Panel</h4>
  <a href="track.php">📦 Track Shipment</a>
  <a href="history.php">📜 Tracking History</a>
  <a href="change_password.php">🔒 Change Password</a>
  <a href="logout.php">🚪 Logout</a>
</div>

<div class="heading mt-5">
  <h2>Welcome, <?= htmlspecialchars($user_name) ?></h2>
  <p>You are logged in as: <strong><?= htmlspecialchars($user_name) ?></strong></p>
</div>

<div class="main">
  
  <div class="row mt-4">
    <div class="col-md-3">
      <div class="card-summary bg-orange">
        <h5>Total Shipments</h5>
        <h3><?= $total ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-summary bg-blue">
        <h5>In Transit</h5>
        <h3><?= $inTransit ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-summary bg-green">
        <h5>Delivered</h5>
        <h3><?= $delivered ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-summary bg-red">
        <h5>Cancelled</h5>
        <h3><?= $cancelled ?></h3>
      </div>
    </div>
  </div>


   <div class="action-links">
        <a href="track.php" class="btn-add"><i class="fas fa-plus-circle"></i> Track your Courier</a>
        <a href="history.php" class="btn-view"><i class="fas fa-table"></i> View Tracked History</a>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

</div>

</body>
</html>

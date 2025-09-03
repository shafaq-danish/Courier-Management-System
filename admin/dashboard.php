<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$pendingCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM agents WHERE status='pending'"))['total'];
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers"))['c'];
$inTransit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE status='in transit'"))['c'];
$delivered = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE status='delivered'"))['c'];
$cancelled = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE status='cancelled'"))['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - Courier Management</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
  <link rel="stylesheet" href="../css/style.css"/>

  <style>
    html, body {
      background-color: #fefbf6;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      height: 100%;
    }

    .wrapper {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .main-content {
      flex: 1;
      display: flex;
      
    }
    .heading{
      margin:0px;
       background: linear-gradient(to right, #2c3e50, #34495e);
      padding: 20px;
      text-align: center;
      font-size: 26px;
      color: #f39c12;
      width: 100%;
       padding: 20px;
    }
    .heading p{
      color: #ecf0f1;
      font-size: 18px;
      margin-top: 5px;
      width: 100%;
      text-align: center;
       padding: 5px;
    }

    .sidebar {
      background: #2e3e4e;
      min-height: 100%;
      width: 250px;
      padding-top: 100px;
      color: #fff;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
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
     padding: 30px 30px 30px; 
      width: 100%;
      
    } 

    .card-summary {
      color: #fff;
      padding: 20px;
      border-radius: 10px;
    }

    .bg-orange { background-color: #ff8c42; }
    .bg-green  { background-color: #27ae60; }
    .bg-red    { background-color: #e74c3c; }
    .bg-blue   { background-color: #3498db; }

  </style>
</head>
<body>

<div class="wrapper">

  <!-- Top Navigation (Already included from header.php) -->
  <!-- Make sure header.php uses fixed navbar -->
   <div class="container-fluid mt-5">
  <div class="row heading">
      <h2>Welcome Admin</h2>
      <p>You are logged in as: <strong><?= $_SESSION['admin'] ?></strong></p>
      </div>
  </div>

  <div class="main-content">
     
    <!-- Sidebar -->
    <div class="sidebar">
      <h4 class="text-center py-4">📦 Courier Admin</h4>
      <a href="manage_couriers.php">📦 Manage Couriers</a>
      <a href="manage_agents.php">👥 Manage Agents (<?= $pendingCount ?>)</a>
      <a href="manage_customers.php">👥 Manage Customers</a>
      <a href="report_couriers.php">📄 Courier Report</a>
      <a href="logout.php">🚪 Logout</a>
    </div>
    
    <!-- Main Content Area -->
    <div class="main ">
    
      <div class="row ">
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

      <div class="mt-5">
        <h4>User Activity</h4>
        <ul class="list-group">
          <li class="list-group-item">John Deo - Logged in - 2 min ago</li>
          <li class="list-group-item">John Deo - Viewed Report - 4 min ago</li>
          <li class="list-group-item">John Deo - Approved Agent - 10 min ago</li>
        </ul>
      </div>
    </div>
  </div>

  



</body>
</html>

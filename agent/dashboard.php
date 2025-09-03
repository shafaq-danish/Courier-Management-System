<?php
session_start();
if (!isset($_SESSION['agent'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$agent_id = $_SESSION['agent'];
$agentQuery = mysqli_query($conn, "SELECT name, branch_city FROM agents WHERE id = $agent_id");
$agent = mysqli_fetch_assoc($agentQuery);
$branch = $agent['branch_city'];

// Branch-wise shipment counts
$total      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE origin_city='$branch'"))['c'];
$inTransit  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE origin_city='$branch' AND status='in transit'"))['c'];
$delivered  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE origin_city='$branch' AND status='delivered'"))['c'];
$cancelled  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM couriers WHERE origin_city='$branch' AND status='cancelled'"))['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Agent Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        margin: 0;
        background-color: #f5f7fb;
        font-family: 'Segoe UI', sans-serif;
    }
 
    .heading{
         margin:0px;
      
      padding: 20px;
      text-align: center;
      font-size: 26px;
      color: #2b7a78;
      width: 100%;
    }
    .sidebar {
        width: 220px;
        background-color: #343a40;
        height: 100vh;
        position: fixed;
        color: #fff;
    }

    .sidebar h2 {
        text-align: center;
        background: #23272b;
        padding: 20px;
        margin: 0;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar ul li {
        padding: 15px 20px;
        border-bottom: 1px solid #23272b;
    }

    .sidebar ul li:hover {
        background-color: #495057;
        cursor: pointer;
    }

    .sidebar ul li a {
        color: #fff;
        text-decoration: none;
    }

    .main-content {
        margin-left: 220px;
        padding: 30px;
    }

    .card-boxes {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }

    .box {
        background: #3498db; /* blue default */
        color: #fff;
        padding: 25px;
        border-radius: 10px;
        position: relative;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: 0.3s ease;
    }

    .box:hover {
        transform: translateY(-5px);
    }

    .box h3 {
        font-size: 24px;
        margin: 0;
    }

    .box p {
        margin: 5px 0 10px;
    }

    .box .icon {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 30px;
        opacity: 0.2;
    }

    /* Color classes matching Admin dashboard */

    .box.orange { background: #ff8c42; }
    .box.green  { background: #27ae60; }
    .box.red    { background: #e74c3c; }
    .box.blue   { background: #3498db; }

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
</style>

</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Agent Panel</h2>
    <ul>
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="add_courier.php"><i class="fas fa-plus-circle"></i> Add Courier</a></li>
        <li><a href="view_branch_couriers.php"><i class="fas fa-table"></i> View Couriers</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="container-fluid text-center">
    <div class="row heading text-center mt-5">
        
            <h2>Welcome, <?= $agent['name'] ?>!</h2>
            <p>Branch: <strong><?= $branch ?></strong></p>
    
    </div>
</div>

<!-- Content -->
<div class="main-content">
   
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success mt-3"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="card-boxes mt-4">
    <div class="box blue">
        <div class="icon"><i class="fas fa-truck"></i></div>
        <h3><?= $total ?></h3>
        <p>Total Shipments</p>
    </div>
    <div class="box orange">
        <div class="icon"><i class="fas fa-shipping-fast"></i></div>
        <h3><?= $inTransit ?></h3>
        <p>In Transit</p>
    </div>
    <div class="box green">
        <div class="icon"><i class="fas fa-check-circle"></i></div>
        <h3><?= $delivered ?></h3>
        <p>Delivered</p>
    </div>
    <div class="box red">
        <div class="icon"><i class="fas fa-times-circle"></i></div>
        <h3><?= $cancelled ?></h3>
        <p>Cancelled</p>
    </div>
</div>


    <div class="action-links">
        <a href="add_courier.php" class="btn-add"><i class="fas fa-plus-circle"></i> Add New Courier</a>
        <a href="view_branch_couriers.php" class="btn-view"><i class="fas fa-table"></i> View Couriers</a>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>







</body>
</html>

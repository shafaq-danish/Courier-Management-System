<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';
include '../includes/header.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM couriers WHERE id=$id");
    echo "<div class='alert alert-success text-center'>Record deleted successfully.</div>";
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE couriers SET status='$status' WHERE id=$id");
    echo "<div class='alert alert-success text-center'>Status updated successfully.</div>";
}
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM couriers WHERE 
            id LIKE '%$search%' OR 
            sender_name LIKE '%$search%' OR 
            receiver_name LIKE '%$search%' OR 
            consignment_no LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM couriers";
}
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manage Couriers</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
  <style>
    body {
      background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
    }

    .header {
  background: linear-gradient(90deg, #2e3e4e, #34495e);
  color: white;
  padding: 40px 20px;
  text-align: center;
  border-bottom: 5px solid #f39c12;
}

.header h2 {
  font-size: 30px;
  color: #f39c12;
  margin-bottom: 10px;
  animation: fadeInDown 0.8s ease;
}

/* Animation */
@keyframes fadeInDown {
  from {
    opacity: 0;
    transform: translateY(-30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}


    .container-box {
      background: white;
      border-radius: 16px;
      padding: 40px 30px;
      max-width: 98%;
      margin: 40px auto;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .search-box {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 25px;
    }

    .search-box input[type="text"] {
      flex: 1;
      min-width: 200px;
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    .btn {
      border-radius: 8px;
      font-weight: bold;
      padding: 10px 16px;
      transition: all 0.3s ease;
    }

    .btn i {
      margin-right: 5px;
    }

    .btn-primary {
      background: linear-gradient(to right, #f6c90e, #f39c12);
      border: none;
      color: white;
    }

    .btn-primary:hover {
      background: linear-gradient(to right, #f1b105, #e67e22);
    }

    .btn-success {
      background-color: #28a745;
      color: white;
    }

    .btn-info {
      background-color: #17a2b8;
      color: white;
    }

    .btn-update {
      background-color: #20c997;
      color: white;
    }

    .btn-update:hover {
      background-color: #17a589;
    }

    .btn-warning {
      background-color: #f0ad4e;
      color: white;
    }

    .btn-warning:hover {
      background-color: #ec9f35;
    }

    .btn-delete {
      background: linear-gradient(to right, #ff5f6d, #ffc371);
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      display: inline-block;
      transition: 0.3s ease;
    }

    .btn-delete:hover {
      background: linear-gradient(to right, #e74c3c, #f39c12);
      text-decoration: none;
    }

    table {
      width: 100%;
      margin-top: 20px;
      border-collapse: collapse;
    }

    th {
      background: #f39c12;
      color: white;
      padding: 12px;
    }

    td {
      padding: 10px;
      vertical-align: middle;
      border-bottom: 1px solid #eee;
      white-space: nowrap;
    }

    tr:hover {
      background-color: #f9f9f9;
    }

    .action-links {
      margin-top: 30px;
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .action-links a {
      font-size: 14px;
    }

    @media (max-width: 768px) {
      .search-box {
        flex-direction: column;
      }

      table, thead, tbody, th, td, tr {
        font-size: 13px;
      }
    }
  </style>
</head>
<body>

<!-- Header Section -->
<div class="header my-5">
  <h2><i class="fas fa-box"></i> Manage Couriers</h2>
</div>

<!-- Main Container -->
<div class="container-box">
  <form method="GET" action="" class="search-box">
    <input type="text" name="search" class="form-control" placeholder="Search by ID, Name, Consignment No" value="<?= $search ?>">
    <input type="submit" class="btn btn-primary" value="Search">
    <a href="add_courier.php" class="btn btn-success">➕ Add Courier</a>
    <a href="view_couriers.php" class="btn btn-info">📄 View Couriers</a>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-hover">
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
          <th>Status</th>
          <th>Update Status</th>
          <th>Edit</th>
          <th>Delete</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <form method="POST" action="">
            <td><?= $row['id'] ?><input type="hidden" name="id" value="<?= $row['id'] ?>"></td>
            <td><?= $row['consignment_no'] ?></td>
            <td><?= $row['sender_name'] ?></td>
            <td><?= $row['sender_address'] ?></td>
            <td><?= $row['receiver_name'] ?></td>
            <td><?= $row['receiver_address'] ?></td>
            <td><?= $row['origin_city'] ?></td>
            <td><?= $row['destination_city'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
              <select name="status" class="form-control">
                <option value="in transit">In Transit</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
              </select>
              <input type="submit" name="update" class="btn btn-update btn-sm mt-2" value="Update">
            </td>
            <td><a href="edit_courier.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏ Edit</a></td>
            <td><a href="manage_couriers.php?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure?')">🗑 Delete</a></td>
          </form>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <div class="action-links">
    <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    <a href="view_customer.php" class="btn btn-info">👥 Customer Profiles</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

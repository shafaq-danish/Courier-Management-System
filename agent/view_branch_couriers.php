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
$default_branch = $agent['branch_city'];

$search = "";
$selected_branch = $_GET['branch'] ?? $default_branch;

$where = "origin_city = '$selected_branch' AND agent_id = $agent_id";


if (isset($_GET['search']) && trim($_GET['search']) !== '') {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND (id LIKE '%$search%' OR consignment_no LIKE '%$search%' OR receiver_name LIKE '%$search%')";
}

$branchesQuery = mysqli_query($conn, "SELECT DISTINCT branch_city FROM agents ORDER BY branch_city");
$sql = "SELECT * FROM couriers WHERE $where ORDER BY booking_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Branch Couriers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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

    .search-box input[type="text"], .search-box select {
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

    table th {
      background-color: #e3f6f5;
      color: #2b7a78;
    }

    .table-hover tbody tr:hover {
      background-color: #f0fbfc;
    }

    .btn-edit {
      background-color: #fb9678;
      color: white;
      padding: 6px 12px;
      border-radius: 5px;
      text-decoration: none;
    }

    .btn-edit:hover {
      background-color: #e87452;
      transform: scale(1.05);
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
<div class="page-header my-5">
  <h1>📦 Couriers - Branch: <?= htmlspecialchars($selected_branch) ?></h1>
</div>

<div class="container-box">
  <form method="GET" class="search-box">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by Consignment or Receiver">
    <select name="branch">
      <?php while ($b = mysqli_fetch_assoc($branchesQuery)) {
        $city = $b['branch_city'];
        $selected = ($selected_branch == $city) ? 'selected' : '';
        echo "<option value='$city' $selected>$city</option>";
      } ?>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Consignment No</th>
          <th>Sender</th>
          <th>Sender Address</th>
          <th>Origin</th>
          <th>Receiver</th>
          <th>Receiver Address</th>
          <th>Destination</th>
          <th>Booking Date</th>
          <th>Delivery Date</th>
          <th>Status</th>
          <th>Edit</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['consignment_no'] ?></td>
          <td><?= $row['sender_name'] ?></td>
          <td><?= $row['sender_address'] ?></td>
          <td><?= $row['origin_city'] ?></td>
          <td><?= $row['receiver_name'] ?></td>
          <td><?= $row['receiver_address'] ?></td>
          <td><?= $row['destination_city'] ?></td>
          <td><?= $row['booking_date'] ?></td>
          <td><?= $row['delivery_date'] ?></td>
          <td><?= ucfirst($row['status']) ?></td>
          <td><a href="edit_courier.php?id=<?= $row['id'] ?>" class="btn-edit">✏ Edit</a></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <div class="text-center mt-4">
    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../includes/header.php';
include '../includes/db.php';

$search = $_GET['search'] ?? '';
$where = "1";
if (!empty($search)) {
    $where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR city LIKE '%$search%')";
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM customers WHERE id = $id");
    $_SESSION['message'] = "❌ Customer deleted.";
    header("Location: manage_customers.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM customers WHERE $where ORDER BY id DESC");
$city_report = mysqli_query($conn, "SELECT city, COUNT(*) as total FROM customers GROUP BY city");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Customers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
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
      font-size: 14px;
      border: none;
      cursor: pointer;
    }

    .btn i {
      margin-right: 5px;
    }

    .btn-primary {
      background: linear-gradient(to right, #f6c90e, #f39c12);
      color: white;
    }

    .btn-primary:hover {
      background: linear-gradient(to right, #f1b105, #e67e22);
    }

    .btn-success {
      background-color: #28a745;
      color: white;
    }

    .btn-success:hover {
      background-color: #218838;
    }

    .btn-info {
      background-color: #17a2b8;
      color: white;
    }

    .btn-info:hover {
      background-color: #138496;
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
    }

    .btn-delete:hover {
      background: linear-gradient(to right, #e74c3c, #f39c12);
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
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

    @media (max-width: 768px) {
      .search-box {
        flex-direction: column;
      }

      table, thead, tbody, th, td, tr {
        font-size: 13px;
      }

      .btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="header">
  <h2><i class="fas fa-users mt-5"></i> Manage Customers</h2>
</div>

<!-- Container -->
<div class="container-box">
  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
  <?php endif; ?>

  <!-- Search + Actions -->
  <form method="GET" action="" class="search-box">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by Name, Email, or City" />
    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
    <a href="add_customer.php" class="btn btn-success"><i class="fas fa-plus"></i> Add Customer</a>
  </form>

  <!-- Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['name'] ?></td>
          <td><?= $row['email'] ?></td>
          <td><?= $row['phone'] ?></td>
          <td><?= $row['city'] ?></td>
          <td>
            <a href="view_customer.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> View</a>
            <a href="edit_customer.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-delete btn-sm"><i class="fas fa-trash"></i> Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- City-Wise Report -->
<div class="container-box">
  <h4><i class="fas fa-chart-bar"></i> City-wise Customer Report</h4>
  <table class="table table-bordered">
    <thead>
      <tr><th>City</th><th>Total Customers</th></tr>
    </thead>
    <tbody>
      <?php while ($city = mysqli_fetch_assoc($city_report)): ?>
        <tr>
          <td><?= $city['city'] ?></td>
          <td><?= $city['total'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Back -->
<div class="text-center mb-5">
  <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

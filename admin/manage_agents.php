<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';
include '../includes/header.php';

// Actions
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    mysqli_query($conn, "UPDATE agents SET status='approved' WHERE id=$id");
}
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    mysqli_query($conn, "UPDATE agents SET status='rejected' WHERE id=$id");
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM agents WHERE id=$id");
}

// Count pending
$pendingCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM agents WHERE status='pending'"))['total'];

// Search
$where = "1";
$searchTerm = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchTerm = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "id = '$searchTerm' OR name LIKE '%$searchTerm%' OR branch_city LIKE '%$searchTerm%'";
}
$result = mysqli_query($conn, "SELECT * FROM agents WHERE $where ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manage Agents</title>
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

    .btn-delete {
      background: linear-gradient(to right, #ff5f6d, #ffc371);
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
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

    .status-approved { color: green; font-weight: bold; }
    .status-rejected { color: red; font-weight: bold; }
    .status-pending { color: #e67e22; font-weight: bold; }

    /* .actions a {
      color: #3498db;
      margin-right: 10px;
      font-weight: 600;
      text-decoration: none;
    }*/

    /* .actions a:hover {
      color: #f39c12;
    }  */
    .actions a{
     background: linear-gradient(to right, #ff5f6d, #ffc371);
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      display: inline-block;
      transition: 0.3s ease;
    }

    .actions a:hover {
      background: linear-gradient(to right, #e74c3c, #f39c12);
      text-decoration: none;
    } 

    .back-link {
      display: inline-block;
      margin-top: 25px;
      text-decoration: none;
      font-weight: 600;
      padding: 10px 16px;
      background: linear-gradient(to right, #95a5a6, #7f8c8d);
      color: white;
      border-radius: 6px;
      transition: 0.3s ease;
    }

    .back-link:hover {
      background: linear-gradient(to right, #7f8c8d, #95a5a6);
      transform: scale(1.03);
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
  <h2><i class="fas fa-users-cog"></i> Manage Agents</h2>
</div>

<!-- Main Container -->
<div class="container-box">
  <form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Search by ID, Name, or City" value="<?= htmlspecialchars($searchTerm) ?>">
    <input type="submit" class="btn btn-primary" value="🔍 Search">
    <a href="add_agent.php" class="btn btn-success">➕ Add Agent</a>
    <?php if ($searchTerm): ?>
      <a href="manage_agents.php" class="btn btn-info">🔄 Reset</a>
    <?php endif; ?>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>City</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['branch_city']; ?></td>
            <td>
              <?php
                if ($row['status'] == 'approved') {
                  echo "<span class='status-approved'>Approved</span>";
                } elseif ($row['status'] == 'rejected') {
                  echo "<span class='status-rejected'>Rejected</span>";
                } else {
                  echo "<span class='status-pending'>Pending</span>";
                }
              ?>
            </td>
            <td class="actions">
              <?php if ($row['status'] == 'pending') { ?>
                <a href="?approve=<?= $row['id']; ?>">✔ Approve</a>
                <a href="?reject=<?= $row['id']; ?>">✖ Reject</a>
              <?php } ?>
              <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this agent?')">🗑 Delete</a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

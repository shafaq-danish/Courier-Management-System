<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$user_id = $_SESSION['user'];
$search = $_GET['search'] ?? "";

$sql = "SELECT th.consignment_no, th.tracked_at, c.status 
        FROM tracking_history th
        LEFT JOIN couriers c ON th.consignment_no = c.consignment_no
        WHERE th.user_id = $user_id";

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $sql .= " AND th.consignment_no LIKE '%$search%'";
}

$sql .= " ORDER BY th.tracked_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tracking History</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    .page-header {
      background: linear-gradient(90deg, #2e3e4e, #34495e);
      padding: 50px 20px 30px;
      color: #fff;
      text-align: center;
      border-bottom: 4px solid #f39c12;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .page-header h1 {
      font-size: 30px;
      color: #f39c12;
      font-weight: bold;
      margin: 0;
      animation: fadeInDown 1s ease;
    }

    .container-box {
      background: #fff;
      border-radius: 16px;
      padding: 40px 30px;
      max-width: 1000px;
      margin: 40px auto;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      animation: fadeInUp 0.5s ease;
    }

    .form-inline {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .form-control {
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      width: 360px;
      font-size: 16px;
    }

    .btn {
      padding: 10px 18px;
      border-radius: 8px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      font-size: 14px;
      transition: 0.3s ease;
    }

    .btn i {
      margin-right: 6px;
    }

    .btn-search {
      background: linear-gradient(to right, #f6c90e, #f39c12);
      color: #fff;
    }

    .btn-search:hover {
      background: linear-gradient(to right, #f1b105, #e67e22);
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    .btn-print {
      background-color: #2b7a78;
      color: white;
    }

    .btn-print:hover {
      background-color: #1d5c5a;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background: #ebeff5ff;
      color: black;
    }

    tr:hover {
      background-color: #f9f9f9;
    }

    .back-link {
      margin-top: 30px;
      text-align: center;
    }

    .back-link a {
      background-color: #67727cff;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s ease;
    }

    .back-link a:hover {
      background-color: #2c3e50;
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
      .form-inline {
        flex-direction: column;
      }
      .btn {
        width: 100%;
      }
      table, th, td {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

<div class="page-header my-5">
  <h1><i class="fas fa-history"></i> Your Tracking History</h1>
</div>

<div class="container-box">
  <form method="GET" class="form-inline">
    <input type="text" name="search" class="form-control " placeholder="Search by Consignment No" value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-search"><i class="fas fa-search"></i> Search</button>
  </form>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Consignment No</th>
            <th>Last Tracked</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $row['consignment_no'] ?></td>
            <td><?= $row['tracked_at'] ?></td>
            <td><?= ucfirst($row['status'] ?? 'Unknown') ?></td>
            <td>
              <a href="print.php?consignment=<?= $row['consignment_no'] ?>" class="btn btn-print" target="_blank">
                <i class="fas fa-print"></i> Print
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="text-muted text-center mt-3">No tracking history found for this search.</p>
  <?php endif; ?>

  <div class="back-link">
    <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date'] ?? '';
$city       = $_GET['city'] ?? '';

$where = "1";
if ($start_date && $end_date) {
    $where .= " AND DATE(booking_date) BETWEEN '$start_date' AND '$end_date'";
}
if ($city) {
    $where .= " AND origin_city = '$city'";
}

$cityResult = mysqli_query($conn, "SELECT DISTINCT origin_city FROM couriers");
$sql = "SELECT * FROM couriers WHERE $where ORDER BY booking_date DESC";
$result = mysqli_query($conn, $sql);

// Export PDF
if (isset($_GET['export']) && $_GET['export'] === 'pdf') {
    require('../fpdf/fpdf.php');
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(190, 10, 'Courier Report', 0, 1, 'C');
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(190, 8, 'Generated on: ' . date('Y-m-d'), 0, 1, 'C');
    $pdf->Ln(5);

    $pdf->SetFont('Arial', 'B', 10);
    $headers = ['ID', 'Consignment', 'Sender', 'Receiver', 'Origin', 'Destination', 'Status', 'Booked', 'Delivered'];
    $widths = [10, 30, 25, 25, 25, 25, 20, 20, 20];
    foreach ($headers as $i => $col) {
        $pdf->Cell($widths[$i], 8, $col, 1);
    }
    $pdf->Ln();

    $pdf->SetFont('Arial', '', 10);
    mysqli_data_seek($result, 0);
    while ($row = mysqli_fetch_assoc($result)) {
        $data = [
            $row['id'],
            $row['consignment_no'],
            $row['sender_name'],
            $row['receiver_name'],
            $row['origin_city'],
            $row['destination_city'],
            $row['status'],
            $row['booking_date'],
            $row['delivery_date']
        ];
        foreach ($data as $i => $val) {
            $pdf->Cell($widths[$i], 8, $val, 1);
        }
        $pdf->Ln();
    }

    $pdf->Output('D', 'courier_report.pdf');
    exit();
}

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=courier_report.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Consignment No', 'Sender', 'Receiver', 'Origin', 'Destination', 'Status', 'Booking Date', 'Delivery Date']);
    mysqli_data_seek($result, 0);
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, [
            $row['id'],
            $row['consignment_no'],
            $row['sender_name'],
            $row['receiver_name'],
            $row['origin_city'],
            $row['destination_city'],
            $row['status'],
            $row['booking_date'],
            $row['delivery_date']
        ]);
    }
    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Courier Report</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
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

    .card-report {
      background: #ffffff;
      border-radius: 12px;
      padding: 30px;
      margin: 30px auto;
      max-width: 95%;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.07);
      animation: fadeIn 0.7s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-label {
      font-weight: 500;
      color: #34495e;
    }

    .table th {
      background-color: #e3f6f5;
      color: #2b7a78;
      text-align: center;
    }

    .table td {
      text-align: center;
      vertical-align: middle;
      font-size: 14px;
      color: #34495e;
    }

    .btn-group .btn {
      margin-right: 8px;
    }

    .btn-group .btn:last-child {
      margin-right: 0;
    }

    .btn:hover {
      transform: scale(1.03);
    }

    @media (max-width: 768px) {
      .btn-group {
        flex-direction: column;
        gap: 8px;
      }

      .btn-group .btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>

<div class="page-header my-5">
  <h1>📄 Courier Reports</h1>
  <p class="text-light mb-2">Filter by Date / City & Download PDF / CSV</p>
</div>

<div class="card-report">
  <form method="GET" class="row g-3 align-items-end mb-4">
    <div class="col-md-3">
      <label class="form-label">Start Date:</label>
      <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">End Date:</label>
      <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">City:</label>
      <select name="city" class="form-select">
        <option value="">All</option>
        <?php while ($c = mysqli_fetch_assoc($cityResult)): ?>
          <option value="<?= $c['origin_city'] ?>" <?= ($c['origin_city'] == $city) ? 'selected' : '' ?>>
            <?= $c['origin_city'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3 d-flex btn-group">
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
      <a href="?<?= http_build_query($_GET) ?>&export=csv" class="btn btn-success"><i class="fas fa-file-csv"></i> CSV</a>
      <a href="?<?= http_build_query($_GET) ?>&export=pdf" class="btn btn-danger"><i class="fas fa-file-pdf"></i> PDF</a>
      <button onclick="window.print()" type="button" class="btn btn-secondary"><i class="fas fa-print"></i> Print</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead>
      <tr>
        <th>ID</th>
        <th>Consignment No</th>
        <th>Sender</th>
        <th>Receiver</th>
        <th>Origin</th>
        <th>Destination</th>
        <th>Status</th>
        <th>Booking Date</th>
        <th>Delivery Date</th>
      </tr>
      </thead>
      <tbody>
      <?php mysqli_data_seek($result, 0); while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['consignment_no'] ?></td>
          <td><?= $row['sender_name'] ?></td>
          <td><?= $row['receiver_name'] ?></td>
          <td><?= $row['origin_city'] ?></td>
          <td><?= $row['destination_city'] ?></td>
          <td><?= ucfirst($row['status']) ?></td>
          <td><?= $row['booking_date'] ?></td>
          <td><?= $row['delivery_date'] ?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <div class="text-center mt-4">
    <a href="dashboard.php" class="btn btn-secondary">
      <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

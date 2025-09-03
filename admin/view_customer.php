<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: manage_customers.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM customers WHERE id = $id");
if (mysqli_num_rows($result) != 1) {
    echo "❌ Customer not found.";
    exit();
}
$customer = mysqli_fetch_assoc($result);

// Get couriers linked to this customer
$couriers = mysqli_query($conn, "SELECT * FROM couriers WHERE customer_id = $id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Profile</title>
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
            font-size: 32px;
            color: #f39c12;
            animation: fadeInDown 1s ease-in-out;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .profile-card {
            background: #ffffff;
            max-width: 850px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.06);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2, h3 {
            color: #34495e;
            margin-bottom: 25px;
            text-align: center;
        }

        p {
            font-size: 16px;
            color: #34495e;
        }

        .table th {
            background-color: #f8f9fc;
            color: #333;
        }

        .btn-back {
            margin-top: 25px;
            margin-right: 10px;
        }

        .btn-back i {
            margin-right: 5px;
        }

        @media (max-width: 768px) {
            .profile-card {
                padding: 20px;
            }

            .btn {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>

<div class="page-header my-5">
    <h1>👤 Customer Profile</h1>
</div>

<div class="profile-card">
    <p><strong>Name:</strong> <?= $customer['name'] ?></p>
    <p><strong>Email:</strong> <?= $customer['email'] ?></p>
    <p><strong>Phone:</strong> <?= $customer['phone'] ?></p>
    <p><strong>City:</strong> <?= $customer['city'] ?></p>
    <p><strong>Joined:</strong> <?= $customer['created_at'] ?></p>

    <h3>📦 Linked Couriers</h3>

    <?php if (mysqli_num_rows($couriers) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped mt-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Consignment</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($c = mysqli_fetch_assoc($couriers)): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><?= $c['consignment_no'] ?></td>
                            <td><?= $c['origin_city'] ?></td>
                            <td><?= $c['destination_city'] ?></td>
                            <td><?= ucfirst($c['status']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-muted">No couriers linked to this customer.</p>
    <?php endif; ?>

    <div class="mt-4">
        <a href="manage_customers.php" class="btn btn-secondary btn-back">
            <i class="fas fa-arrow-left"></i> Back to Customer List
        </a>
        <a href="manage_couriers.php" class="btn btn-info btn-back">
            <i class="fas fa-box"></i> View All Couriers
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

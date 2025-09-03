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

// Fetch existing customer
$result = mysqli_query($conn, "SELECT * FROM customers WHERE id = $id");
if (mysqli_num_rows($result) != 1) {
    echo "❌ Customer not found.";
    exit();
}
$row = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city  = $_POST['city'];

    mysqli_query($conn, "UPDATE customers SET name='$name', email='$email', phone='$phone', city='$city' WHERE id=$id");
    $_SESSION['message'] = "✅ Customer updated successfully.";
    header("Location: manage_customers.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Adminity theme style links -->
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

        .edit-container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.06);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            display: none;
        }

        label {
            font-weight: 600;
            color: #34495e;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            margin-bottom: 20px;
            transition: border-color 0.3s;
        }

        input:focus {
            border-color: #f39c12;
            background: #fffdf2;
            outline: none;
        }

        .btn-update {
            background: linear-gradient(to right, #f6c90e, #f39c12);
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            width: 100%;
            transition: 0.3s ease;
        }

        .btn-update:hover {
            background: linear-gradient(to right, #e67e22, #f39c12);
            transform: scale(1.02);
        }

        .btn-back {
            display: inline-block;
            margin-top: 25px;
            background: #34495e;
            color: white;
            padding: 10px 25px;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-back:hover {
            background-color: #2c3e50;
        }
    </style>
</head>
<body>

<div class="page-header my-5">
    <h1>✏️ Edit Customer</h1>
</div>

<div class="edit-container">
    <form method="POST" onsubmit="return validateForm();">
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($row['name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($row['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>Phone:</label>
            <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($row['phone']) ?>" required>
        </div>

        <div class="form-group">
            <label>City:</label>
            <input type="text" name="city" id="city" value="<?= htmlspecialchars($row['city']) ?>" required>
        </div>

        <button type="submit" class="btn-update mt-3">
            <i class="fas fa-check-circle"></i> Update Customer
        </button>
    </form>

    <a href="manage_customers.php" class="btn-back mt-4">
        <i class="fas fa-arrow-left"></i> Back to Customer List
    </a>
</div>

<script>
    function validateForm() {
        const fields = ['name', 'email', 'phone', 'city'];
        for (let id of fields) {
            const el = document.getElementById(id);
            if (!el.value.trim()) {
                alert(`${id.charAt(0).toUpperCase() + id.slice(1)} is required.`);
                el.focus();
                return false;
            }
        }
        return true;
    }
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>

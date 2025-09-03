<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $city     = $_POST['city'];
    $phone    = $_POST['phone'];

    $check = mysqli_query($conn, "SELECT * FROM agents WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "<div class='alert alert-danger'>❌ Agent with this email already exists.</div>";
    } else {
        mysqli_query($conn, "INSERT INTO agents (name, email, password, branch_city, phone, status) 
                             VALUES ('$name', '$email', '$password', '$city', '$phone', 'approved')");
        $message = "<div class='alert alert-success'>✅ Agent added successfully. Status is approved.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Agent</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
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
            font-size: 32px;
            color: #f39c12;
            font-weight: bold;
            margin-bottom: 10px;
            animation: fadeInDown 1s ease;
        }

        .form-box {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            padding: 35px 30px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            animation: fadeInUp 0.5s ease;
        }

        label {
            font-weight: 600;
            margin-top: 10px;
            color: #34495e;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 14px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #f39c12;
            background-color: #fefae0;
            outline: none;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            font-weight: bold;
            font-size: 16px;
            background: linear-gradient(to right, #f6c90e, #f39c12);
            border: none;
            color: white;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: linear-gradient(to right, #f1b105, #e67e22);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .back-link {
            display: block;
            margin-top: 30px;
            text-align: center;
            color: white;
            background: linear-gradient(to right, #2e3e4e, #34495e);
            padding: 10px 20px;
            border-radius: 8px;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .back-link:hover {
            background: #2c3e50;
        }

        .alert {
            text-align: center;
            margin-bottom: 20px;
            padding: 12px;
            border-radius: 6px;
            font-size: 15px;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 576px) {
            .form-box {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>

<div class="page-header my-5">
    <h1><i class="fas fa-user-plus"></i> Add New Agent</h1>
</div>

<div class="form-box">
    <?php if (!empty($message)) echo $message; ?>

    <form method="POST" action="" onsubmit="return validateForm()">
        <label>Name:</label>
        <input type="text" name="name" id="name">
        <div class="error" id="nameError"></div>

        <label>Email:</label>
        <input type="email" name="email" id="email">
        <div class="error" id="emailError"></div>

        <label>Password:</label>
        <input type="password" name="password" id="password">
        <div class="error" id="passwordError"></div>

        <label>City (Branch):</label>
        <input type="text" name="city" id="city">
        <div class="error" id="cityError"></div>

        <label>Phone:</label>
        <input type="text" name="phone" id="phone">
        <div class="error" id="phoneError"></div>

        <button type="submit" class="btn-submit"><i class="fas fa-plus-circle"></i> Add Agent</button>
    </form>

    <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

<script>
function validateForm() {
    let valid = true;

    // Clear previous
    document.querySelectorAll('.error').forEach(el => el.innerHTML = "");

    // Name
    const name = document.getElementById("name").value.trim();
    if (name.length < 3) {
        document.getElementById("nameError").innerText = "Name must be at least 3 characters.";
        valid = false;
    }

    // Email
    const email = document.getElementById("email").value.trim();
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!emailPattern.test(email)) {
        document.getElementById("emailError").innerText = "Enter a valid email address.";
        valid = false;
    }

    // Password
    const password = document.getElementById("password").value.trim();
    if (password.length < 6) {
        document.getElementById("passwordError").innerText = "Password must be at least 6 characters.";
        valid = false;
    }

    // City
    const city = document.getElementById("city").value.trim();
    if (city === "") {
        document.getElementById("cityError").innerText = "City is required.";
        valid = false;
    }

    // Phone
    const phone = document.getElementById("phone").value.trim();
    if (!/^\d{10,15}$/.test(phone)) {
        document.getElementById("phoneError").innerText = "Enter a valid phone number (10-15 digits).";
        valid = false;
    }

    return valid;
}
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>

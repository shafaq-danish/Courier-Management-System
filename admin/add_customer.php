<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city  = $_POST['city'];

    mysqli_query($conn, "INSERT INTO customers (name, email, phone, city) VALUES ('$name', '$email', '$phone', '$city')");
    $_SESSION['message'] = "✅ Customer added successfully.";
    header("Location: manage_customers.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Customer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
      text-align: center;
      color: #fff;
      border-bottom: 4px solid #f39c12;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .page-header h1 {
      font-size: 32px;
      color: #f39c12;
      animation: fadeInDown 1s ease-in-out;
    }

    .form-container {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      animation: fadeInUp 0.5s ease;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      color: #2c3e50;
      display: block;
      margin-bottom: 6px;
    }

    input[type="text"],
    input[type="email"] {
      width: 100%;
      padding: 10px 14px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
      transition: 0.3s ease;
    }

    input:focus {
      border-color: #f39c12;
      background-color: #fefae0;
      outline: none;
    }

    .btn-add {
      background: linear-gradient(to right, #f6c90e, #f39c12);
      border: none;
      padding: 12px;
      width: 100%;
      font-weight: bold;
      font-size: 16px;
      color: white;
      border-radius: 8px;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .btn-add:hover {
      background: linear-gradient(to right, #f1b105, #e67e22);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 25px;
      padding: 10px 20px;
      color: #fff;
      background-color: #34495e;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s ease;
      width: fit-content;
      margin-left: auto;
      margin-right: auto;
    }

    .back-link:hover {
      background-color: #2c3e50;
    }

    .error {
      color: red;
      font-size: 14px;
      margin-top: -10px;
      margin-bottom: 10px;
    }

    @keyframes fadeInUp {
      from {opacity: 0; transform: translateY(30px);}
      to   {opacity: 1; transform: translateY(0);}
    }

    @keyframes fadeInDown {
      from {opacity: 0; transform: translateY(-20px);}
      to   {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>

<div class="page-header">
  <h1><i class="fas fa-user-plus"></i> Add New Customer</h1>
</div>

<div class="form-container">
  <form method="POST" onsubmit="return validateCustomerForm()">
    <div class="form-group">
      <label>Name:</label>
      <input type="text" name="name" id="name">
      <div class="error" id="errorName"></div>
    </div>

    <div class="form-group">
      <label>Email:</label>
      <input type="email" name="email" id="email">
      <div class="error" id="errorEmail"></div>
    </div>

    <div class="form-group">
      <label>Phone:</label>
      <input type="text" name="phone" id="phone">
      <div class="error" id="errorPhone"></div>
    </div>

    <div class="form-group">
      <label>City:</label>
      <input type="text" name="city" id="city">
      <div class="error" id="errorCity"></div>
    </div>

    <button type="submit" class="btn-add"><i class="fas fa-check"></i> Add Customer</button>
  </form>

  <a href="manage_customers.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Customer List</a>
</div>

<script>
function validateCustomerForm() {
  let valid = true;

  const fields = [
    { id: "name", error: "errorName", msg: "Name is required" },
    { id: "email", error: "errorEmail", msg: "Valid email is required" },
    { id: "phone", error: "errorPhone", msg: "Phone number is required" },
    { id: "city", error: "errorCity", msg: "City is required" }
  ];

  fields.forEach(field => {
    const input = document.getElementById(field.id);
    const error = document.getElementById(field.error);

    if (!input.value.trim()) {
      error.textContent = field.msg;
      valid = false;
    } else {
      error.textContent = "";
    }
  });

  return valid;
}
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>

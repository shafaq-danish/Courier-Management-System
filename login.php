
<?php include 'headers.php'; 
      include 'includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Courier Login Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap & Fonts -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #f5f7fa, #c3cfe2);
      color: #2c3e50;
      min-height: 100vh;
    }

    
    /* Page Heading */
    .heading {
      text-align: center;
      padding: 60px 20px 30px;
      background: linear-gradient(to right, #2c3e50, #34495e);
      color: white;
    }
    .heading h1 {
      font-size: 36px;
      font-weight: 700;
      color: #f39c12;
       
    }
    .heading p {
      font-size: 18px;
      color: #ecf0f1;
      
    }

    /* Login Cards */
    .login-options {
      max-width: 800px;
      margin: 70px auto;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }

    .login-card {
      flex: 1 1 220px;
      max-width: 250px;
      padding: 30px 20px;
      border-radius: 15px;
      color: white;
      text-align: center;
      text-decoration: none;
      transition: 0.3s ease;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .login-card:hover {
      transform: translateY(-6px);
      text-decoration: none;
    }

    .admin-box {
      background: linear-gradient(to right, #f39c12, #f1c40f);
    }

    .agent-box {
      background: linear-gradient(to right, #205f5a, #278e87);
    }

    .user-box {
      background: linear-gradient(to right, #e67e22, #f39c12);
    }

    .login-card i {
      font-size: 28px;
      margin-bottom: 12px;
    }

    .login-card h4 {
      font-weight: 600;
      font-size: 20px;
    }

    .credit {
      text-align: center;
      font-size: 14px;
      color: #888;
      margin-bottom: 20px;
    }

    @media (max-width: 576px) {
      .login-options {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>



<!-- 🚀 Heading -->
<div class="heading mt-4">
  <h1>🚀 Welcome to Courier Login Portal</h1>
  <p>Select your role to proceed</p>
</div>

<!-- 🎨 Login Options -->
<div class="login-options ">

  <a href="./admin/login.php" class="login-card admin-box">
    <i class="fas fa-user-shield"></i>
    <h4>Admin Login</h4>
  </a>

  <a href="./agent/login.php" class="login-card agent-box">
    <i class="fas fa-user-tie"></i>
    <h4>Agent Login</h4>
  </a>

  <a href="./user/login.php" class="login-card user-box">
    <i class="fas fa-users"></i>
    <h4>User Login</h4>
  </a>

</div>


<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

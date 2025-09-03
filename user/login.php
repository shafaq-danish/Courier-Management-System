<?php
session_start();
include '../includes/db.php';

// If already logged in
if (isset($_SESSION['user'])) {
    header("Location: track.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // 🔐 secure check
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            // header("Location: dashboard.php");
            echo "<script>window.location.href='dashboard.php'</script>";
            exit();
        } else {
            $message = "❌ Invalid email or password.";
        }
    } else {
        $message = "❌ Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <!-- <link rel="stylesheet" href="../css/style.css"> -->
    <style>
        body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #2b2b2b, #1c1c1c);
    font-family: 'Roboto', sans-serif;
}
.login-glass {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    backdrop-filter: blur(10px);
    padding: 40px;
    width: 300px;
    text-align: center;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
    position: relative;
}
.login-glass h2 {
    color: #fff;
    margin-bottom: 20px;
}
.login-glass label {
    display: block;
    color: #ddd;
    text-align: left;
    margin-top: 10px;
}
.login-glass input[type="email"],
.login-glass input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: none;
    border-radius: 8px;
    outline: none;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
}
.login-glass input[type="submit"] {
    margin-top: 20px;
    padding: 10px 20px;
    border: none;
    background: linear-gradient(90deg, #ff512f, #f09819);
    color: white;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.2s ease;
}
.login-glass input[type="submit"]:hover {
    transform: scale(1.05);
}
.bubbles {
    position: absolute;
    top: -40px;
    left: -40px;
    width: 100px;
    height: 100px;
    background: linear-gradient(45deg, #ff512f, #f09819);
    border-radius: 50%;
    z-index: -1;
     filter: blur(1px); 
}
.bubbles.right {
    top: auto;
    bottom: -30px;
    left: auto;
    right: -30px;
    background: linear-gradient(45deg, #f09819, #ff512f);
}
    </style>
</head>
<body>




  <div class="login-glass">
        <div class="bubbles"></div>
        <div class="bubbles right"></div>
        <h2>User Login</h2>

        <?php
if (isset($_SESSION['message'])) {
    echo "<p style='color: green;'>" . $_SESSION['message'] . "</p>";
    unset($_SESSION['message']);
}
if (isset($message)) {
    echo "<p style='color: red;'>$message</p>";
}
?>


<form method="POST" action="">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <input type="submit" value="Login">
</form>


    <p style="color:#ccc; margin-top: 25px;">Forgot your password?
        <a href="forgot_password.php" style="color:#f09819;">Reset it here</a>
    </p>
<p style="color:#ccc; margin-top: 25px;">New user?
        <a href="register.php" style="color:#f09819;">Register here</a>

    </p>

    </div>
</body>
</html>

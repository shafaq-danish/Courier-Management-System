<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="../css/style.css">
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
    padding: 20px;
    width: 350px;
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
    margin-bottom: 25px;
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
<?php
session_start();
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM agents WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $agent = mysqli_fetch_assoc($result);

        if ($agent['status'] == 'approved') {
            $_SESSION['agent'] = $agent['id'];
            $_SESSION['success'] = "Welcome! Your account is now approved by Admin.";
            header("Location: dashboard.php");
            exit();
        } elseif ($agent['status'] == 'pending') {
            $message = "Your account is still pending approval.";
        } elseif ($agent['status'] == 'rejected') {
            $message = "Your account has been rejected by the admin.";
        }
    } else {
        $message = "Invalid email or password.";
    }
}
?>




   



<div class="login-glass">
        <div class="bubbles"></div>
        <div class="bubbles right"></div>
        <h2>Agent Login</h2>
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
    
    
        <p><a href="check_status.php" style="color:#f09819;">Check My Approval Status</a></p>
    
    <p><a href="forgot_password.php" style="color:#f09819; margin-top:5px;" >Forgot Password?</a></p>
    
        <p style="margin-top:5px;"><a href="signup.php" style="color:#f09819;">New Agent? Register Here</a></p>



</form>

</body>
</html>


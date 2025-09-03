<?php
session_start();
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // 🔐 secure
    $phone    = $_POST['phone'];
    $address  = $_POST['address'];

    // Check if email exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['message'] = "⚠️ Email already registered. Please login.";
        header("Location: register.php");
        exit();
    }

    // Insert new user with hashed password
    mysqli_query($conn, "INSERT INTO users (name, email, password, phone, address) 
                         VALUES ('$name', '$email', '$password', '$phone', '$address')");
    $_SESSION['message'] = "✅ Registration successful! Please login.";
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>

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

/* Glassmorphism Card */
.login-glass {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    backdrop-filter: blur(10px);
    padding: 40px;
    width: 350px;
    text-align: center;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
    position: relative;
    animation: fadeIn 0.6s ease-in-out;
}

/* Headings */
.login-glass h2 {
    color: #fff;
    margin-bottom: 20px;
}

/* Labels */
.login-glass label {
    display: block;
    color: #ddd;
    text-align: left;
    margin-top: 10px;
    font-size: 14px;
}

/* Input fields */
.login-glass input[type="text"],
.login-glass input[type="email"],
.login-glass input[type="password"],
.login-glass input[type="tel"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: none;
    border-radius: 8px;
    outline: none;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    font-size: 14px;
}

/* Submit Button */
.login-glass input[type="submit"] {
    margin-top: 20px;
    padding: 10px 20px;
    border: none;
    background: linear-gradient(90deg, #ff512f, #f09819);
    color: white;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.2s ease, background 0.3s ease;
}

.login-glass input[type="submit"]:hover {
    transform: scale(1.05);
    background: linear-gradient(90deg, #f09819, #ff512f);
}

/* Message / link styles */
.login-glass p {
    color: #ccc;
    font-size: 14px;
}

.login-glass a {
    color: #f09819;
    text-decoration: none;
}

.login-glass a:hover {
    text-decoration: underline;
}

/* Decorative bubbles */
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

/* Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}


</style>


</head>
<body>

<div class="login-glass">
    <div class="bubbles"></div>
    <div class="bubbles right"></div>

    <h2>User Registration</h2>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<p style='color: #ffcc00; font-weight: bold;'>" . $_SESSION['message'] . "</p>";
        unset($_SESSION['message']);
    }
    ?>

    <form method="POST" action="">
        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Contact:</label>
        <input type="text" name="phone" required>

        <label>Address:</label>
        <input type="text" name="address" required>

        <input type="submit" value="Register">
    </form>

    <p style="color:#ccc; margin-top: 15px;">Already have an account? 
        <a href="login.php" style="color:#f09819;">Login here</a>
    </p>
</div>

</body>
</html>

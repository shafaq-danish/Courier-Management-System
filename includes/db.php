<?php
// Database connection file

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "courier_management";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

<?php
$servername = "localhost";
$username = "root";     // Default XAMPP user
$password = "";         // Default XAMPP password is empty
$dbname = "hotel_management";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Database connected successfully!";
?>
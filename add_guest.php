<?php
include 'db_connect.php';
include 'header.php';

if (isset($_POST['add_guest'])) {
    $fname = $_POST['f_name'];
    $lname = $_POST['l_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO GUESTS (first_name, last_name, email, phone) VALUES ('$fname', '$lname', '$email', '$phone')";
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Guest '$fname $lname' registered!</p>";
    }
}
?>

<h2>Register Guest</h2>
<form method="post">
    First Name: <input type="text" name="f_name" required><br><br>
    Last Name: <input type="text" name="l_name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Phone: <input type="text" name="phone" required><br><br>
    <input type="submit" name="add_guest" value="Register Guest">
</form>
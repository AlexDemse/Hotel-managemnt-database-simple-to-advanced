<?php
include 'db_connect.php';
include 'header.php';

if (isset($_POST['add_type'])) {
    $name = $_POST['type_name'];
    $price = $_POST['price'];

    $sql = "INSERT INTO room_types (type_name, base_price) VALUES ('$name', '$price')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>New Room Type '$name' added at $$price per night!</p>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Add Room Type</h2>
<form method="post">
    Type Name: <input type="text" name="type_name"  required><br><br>
    Base Price ($): <input type="number" step="0.01" name="price" required><br><br>
    <input type="submit" name="add_type" value="Save Category">
</form>
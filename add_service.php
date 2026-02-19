<?php
include 'db_connect.php';
include 'header.php';

if (isset($_POST['add_service'])) {
    
    $name = mysqli_real_escape_string($conn, $_POST['s_name']);
    $cost = mysqli_real_escape_string($conn, $_POST['s_cost']);

    
    $sql = "INSERT INTO SERVICES (service_name, service_cost) VALUES ('$name', '$cost')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<div style='padding:10px; background-color:#d4edda; color:#155724; border:1px solid #c3e6cb; margin-bottom:20px;'>
                <strong>Success!</strong> Service '$name' has been added to the database.
              </div>";
    } else {
        echo "<div style='padding:10px; background-color:#f8d7da; color:#721c24; border:1px solid #f5c6cb;'>
                <strong>Error:</strong> " . mysqli_error($conn) . "
              </div>";
    }
}
?>

<h2>Add Hotel Service</h2>
<p>Enter the details of the service  below.</p>

<form method="post">
    <label><strong>Service Name:</strong></label><br>
    <input type="text" name="s_name" required><br><br>
    
    <label><strong>Service Cost ($):</strong></label><br>
    <input type="number" step="0.01" name="s_cost" required><br><br>
    
    <input type="submit" name="add_service" value="Save Service">
</form>
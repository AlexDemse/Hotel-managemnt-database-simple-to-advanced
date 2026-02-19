<?php
include 'db_connect.php';
include 'header.php';

if (isset($_POST['add_staff'])) {
    $fname = $_POST['f_name'];
    $lname = $_POST['l_name'];
    $role = $_POST['job_role'];
    
    $sql = "INSERT INTO STAFF (first_name, last_name, job_role) 
            VALUES ('$fname', '$lname', '$role')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Staff member $fname $lname ($role) added!</p>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Add New Staff Member</h2>
<form method="post">
    First Name: <input type="text" name="f_name" required><br><br>
    Last Name: <input type="text" name="l_name" required><br><br>
    Job Role: <input type="text" name="job_role" required><br><br>
    <input type="submit" name="add_staff" value="Add Staff">
</form>
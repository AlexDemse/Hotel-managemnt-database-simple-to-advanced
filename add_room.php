<?php
include 'db_connect.php';
include 'header.php';

// 1. Fetch Room Types so the user can choose which category the new room belongs to
$types = mysqli_query($conn, "SELECT type_id, type_name FROM room_types");

if (!$types) {
    die("Database Error: " . mysqli_error($conn));
}

if (isset($_POST['add_room'])) {
    $num = $_POST['room_num'];
    $t_id = $_POST['type_id'];

    // 2. Insert the room with 'Available' status (CRITICAL for your booking logic)
    $sql = "INSERT INTO ROOMS (room_number, type_id, status) VALUES ('$num', '$t_id', 'Available')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green; font-weight:bold;'>Room $num has been successfully registered as 'Available'!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<h2>Register Room </h2>
<form method="post">
    <label>Room Number:</label><br>
    <input type="number" name="room_num" required><br><br>
    
    <label>Assign Room Type:</label><br>
    <select name="type_id" required>
        <option value=""> </option>
        <?php while($row = mysqli_fetch_assoc($types)): ?>
            <option value="<?php echo $row['type_id']; ?>">
                <?php echo $row['type_name']; ?>
            </option>
        <?php endwhile; ?>
    </select>
    <br><br>
    
    <input type="submit" name="add_room" value="Add Room to System">
</form>


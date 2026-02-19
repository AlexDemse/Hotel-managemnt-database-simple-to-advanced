<?php
include 'db_connect.php';
include 'header.php';

$guests = mysqli_query($conn, "SELECT guest_id, first_name, last_name FROM GUESTS");
$types = mysqli_query($conn, "SELECT type_id, type_name, base_price FROM room_types");
$services = mysqli_query($conn, "SELECT service_id, service_name, service_cost FROM SERVICES");
$staff_list = mysqli_query($conn, "SELECT staff_id, first_name, last_name, job_role FROM STAFF");

$selected_type = isset($_POST['type_id']) ? $_POST['type_id'] : '';
$available_rooms = null;

if (isset($_POST['check_rooms'])) {
    $selected_type = $_POST['type_id'];
    $available_rooms = mysqli_query($conn, "SELECT room_number FROM ROOMS WHERE type_id = '$selected_type' AND status = 'Available'");
}


if (isset($_POST['confirm_booking'])) {
    $g_id = $_POST['guest_id'];
    $r_num = $_POST['room_number'];
    $s_id = $_POST['staff_id']; 
    $in = $_POST['check_in'];
    $out = $_POST['check_out'];

    // Insert into BOOKINGS table
    $sql = "INSERT INTO BOOKINGS (guest_id, room_number, staff_id, check_in, check_out) 
            VALUES ('$g_id', '$r_num', '$s_id', '$in', '$out')";
    
    if (mysqli_query($conn, $sql)) {
        $b_id = mysqli_insert_id($conn);
        
        // Mark room as Occupied
        mysqli_query($conn, "UPDATE ROOMS SET status = 'Occupied' WHERE room_number = '$r_num'");
        
        // Insert Services into the Junction Table (Many-to-Many)
        if (!empty($_POST['serv_list'])) {
            foreach ($_POST['serv_list'] as $serv_id) {
                mysqli_query($conn, "INSERT INTO BOOKING_SERVICES (booking_id, service_id) VALUES ('$b_id', '$serv_id')");
            }
        }
        echo "<h3 style='color:green;'>Success! Booking #$b_id has been created.</h3>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Create Booking</h2>
<form method="post">
    <label><strong>1. Select Guest:</strong></label><br>
    <select name="guest_id" required>
        <?php while($g = mysqli_fetch_assoc($guests)) echo "<option value='".$g['guest_id']."'>".$g['first_name']." ".$g['last_name']."</option>"; ?>
    </select><br><br>

    <label><strong>2. Handled By (Staff):</strong></label><br>
    <select name="staff_id" required>
        <?php while($s = mysqli_fetch_assoc($staff_list)): ?>
            <option value="<?php echo $s['staff_id']; ?>">
                <?php echo $s['first_name'] . " " . $s['last_name'] . " (" . $s['job_role'] . ")"; ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label><strong>3. Select Room Type:</strong></label><br>
    <select name="type_id">
        <option value="">-- Choose Category --</option>
        <?php while($t = mysqli_fetch_assoc($types)): ?>
            <option value="<?php echo $t['type_id']; ?>" <?php if($selected_type == $t['type_id']) echo 'selected'; ?>>
                <?php echo $t['type_name']; ?> ($<?php echo $t['base_price']; ?>)
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit" name="check_rooms">Check Availability</button>
    <br><br>

    <?php if ($available_rooms): ?>
        <hr>
        <label><strong>4. Choose Available Room:</strong></label><br>
        <select name="room_number" required>
            <?php 
            if(mysqli_num_rows($available_rooms) > 0) {
                while($r = mysqli_fetch_assoc($available_rooms)) echo "<option value='".$r['room_number']."'>Room ".$r['room_number']."</option>";
            } else {
                echo "<option value=''>No rooms available for this type</option>";
            }
            ?>
        </select><br><br>

        <label><strong>5. Stay Dates:</strong></label><br>
        Check-in: <input type="date" name="check_in" required> 
        Check-out: <input type="date" name="check_out" required><br><br>

        <label><strong>6. Services:</strong></label><br>
        <?php while($serv = mysqli_fetch_assoc($services)): ?>
            <input type="checkbox" name="serv_list[]" value="<?php echo $serv['service_id']; ?>"> 
            <?php echo $serv['service_name']; ?> ($<?php echo $serv['service_cost']; ?>)<br>
        <?php endwhile; ?>

        <br>
        <button type="submit" name="confirm_booking" ;">
            Complete Booking
        </button>
    <?php endif; ?>
</form>
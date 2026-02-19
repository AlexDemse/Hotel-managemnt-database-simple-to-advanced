<?php
include 'db_connect.php';
include 'header.php';

// Logic to delete a record and FREE UP the room
if (isset($_GET['delete_id'])) {
    $b_id = $_GET['delete_id'];
    
    // 1. Get the room number before we delete the booking
    $room_query = mysqli_query($conn, "SELECT room_number FROM BOOKINGS WHERE booking_id = '$b_id'");
    $room_data = mysqli_fetch_assoc($room_query);
    $r_num = $room_data['room_number'];

    // 2. Delete the booking
    $delete_sql = "DELETE FROM BOOKINGS WHERE booking_id = '$b_id'";
    
    if (mysqli_query($conn, $delete_sql)) {
        // 3. Update the room status back to Available
        mysqli_query($conn, "UPDATE ROOMS SET status = 'Available' WHERE room_number = '$r_num'");
        echo "<p style='color:green; font-weight:bold;'>Booking #$b_id removed and Room $r_num is now Available!</p>";
    }
}

// Updated Query to fetch room type name for the brackets
$sql = "SELECT 
            B.booking_id,
            G.first_name AS g_fname, 
            G.last_name AS g_lname, 
            G.phone, 
            G.email,
            S.first_name AS s_fname, 
            S.last_name AS s_lname,
            B.check_in, 
            B.check_out, 
            B.room_number,
            RT.type_name
        FROM BOOKINGS B
        INNER JOIN GUESTS G ON B.guest_id = G.guest_id
        INNER JOIN STAFF S ON B.staff_id = S.staff_id
        INNER JOIN ROOMS R ON B.room_number = R.room_number
        INNER JOIN room_types RT ON R.type_id = RT.type_id
        ORDER BY B.booking_id DESC";

$result = mysqli_query($conn, $sql);
?>

<h2>Guest Management Dashboard</h2>

<table border="1" cellpadding="10" style="width:100%; border-collapse: collapse; text-align: left;">
    <thead style="background-color: #333; color: white;">
        <tr>
            <th>Guest Name</th>
            <th>Contact Info</th>
            <th>Room (Type)</th> <th>Dates</th>
            <th>Handled By</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><strong><?php echo $row['g_fname'] . " " . $row['g_lname']; ?></strong></td>
            <td>
                Email: <?php echo $row['email']; ?><br>
                Phone: <?php echo $row['phone']; ?>
            </td>
            <td>Room <?php echo $row['room_number']; ?> (<?php echo $row['type_name']; ?>)</td>
            
            <td><?php echo $row['check_in']; ?> to <?php echo $row['check_out']; ?></td>
            <td><?php echo $row['s_fname'] . " " . $row['s_lname']; ?></td>
            <td>
                <a href="view_guests.php?delete_id=<?php echo $row['booking_id']; ?>" 
                   onclick="return confirm('Are you sure? This will delete the booking and make the room available.');" 
                   style="color: white; background-color: #d9534f; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 12px;">
                   Delete Record
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php
// Include your database connection file
require('../inc/db_config.php');


// Check if reservation ID and status are provided via POST
if (isset($_POST['reservation_id']) && isset($_POST['status'])) {
    $reservation_id = $_POST['reservation_id'];
    $status = $_POST['status'];

    // Update query for the reservations table
    $query_reservations = "UPDATE reservations SET status = '$status' WHERE booking_no = '$reservation_id'";
    // Update query for the room_reservation table
    $query_room_reservation = "UPDATE room_reservation SET status = '$status' WHERE booking_no = '$reservation_id'";

    // Execute both queries
    $result_reservations = mysqli_query($con, $query_reservations);
    $result_room_reservation = mysqli_query($con, $query_room_reservation);

    // Check if both queries were successful
    if ($result_reservations || $result_room_reservation) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating status']);
    }
}
?>

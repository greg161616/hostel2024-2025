<?php
// Include the database connection
include('db.php');

// Check if reservation_id is provided
if (isset($_GET['reservation_id'])) {
    $reservation_id = $_GET['reservation_id'];

    // Fetch the other guests from the room_guests table
    $guestQuery = "SELECT * FROM room_guests WHERE reservation_id = :reservation_id";
    $stmt = $conn->prepare($guestQuery);
    $stmt->bindParam(':reservation_id', $reservation_id, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch all guests for the reservation
    $guests = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return the guest data as a JSON response
    echo json_encode($guests);
}
?>

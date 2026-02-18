<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Fetch approved reservations
$reservations_query = "SELECT booking_no, full_name, event_name, purpose, doe, toe, end_of_event, room_type, contact FROM reservations WHERE status = 'Approved'";
$room_reservation_query = "SELECT booking_no, principal_guest_name, arrival_date, departure_date, checkin_time, checkout_time, room_type, contact FROM room_reservation WHERE status = 'Approved'";

$reservations_result = mysqli_query($con, $reservations_query);
$room_reservations_result = mysqli_query($con, $room_reservation_query);

// Prepare data to return as JSON
$reservations = [];
while ($row = mysqli_fetch_assoc($reservations_result)) {
    $reservations[] = [
        'booking_no' => $row['booking_no'],
        'full_name' => $row['full_name'],
        'event_name' => $row['event_name'],
        'purpose' => $row['purpose'],
        'doe' => $row['doe'],
        'toe' => $row['toe'],
        'end_of_event' => $row['end_of_event'],
        'room_type' => $row['room_type'],
        'contact' => $row['contact']
    ];
}

$room_reservations = [];
while ($row = mysqli_fetch_assoc($room_reservations_result)) {
    $room_reservations[] = [
        'booking_no' => $row['booking_no'],
        'principal_guest_name' => $row['principal_guest_name'],
        'arrival_date' => $row['arrival_date'],
        'departure_date' => $row['departure_date'],
        'checkin_time' => $row['checkin_time'],
        'checkout_time' => $row['checkout_time'],
        'room_type' => $row['room_type'],
        'contact' => $row['contact']
    ];
}

// Return data as JSON
echo json_encode([
    'reservations' => $reservations,
    'room_reservations' => $room_reservations
]);

mysqli_close($con);

?>

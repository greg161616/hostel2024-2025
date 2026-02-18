<?php
require('../admin/inc/db_config.php');

if (isset($_POST['checkin_date']) && isset($_POST['checkout_date'])) {
    $checkinDate = $_POST['checkin_date'];
    $checkoutDate = $_POST['checkout_date'];

    // Check if Check-out date is before Check-in date
    if (strtotime($checkinDate) > strtotime($checkoutDate)) {
        echo "Check-out date cannot be before Check-in date.";
        exit;
    }

    // Query to find reserved rooms in room_reservation table
    $query = "
        SELECT room_type
        FROM room_reservation
        WHERE ('$checkinDate' BETWEEN arrival_date AND departure_date
            OR '$checkoutDate' BETWEEN arrival_date AND departure_date
            OR (arrival_date BETWEEN '$checkinDate' AND '$checkoutDate' AND departure_date BETWEEN '$checkinDate' AND '$checkoutDate'))
            AND status = 'Approved'
    ";

    $result = mysqli_query($con, $query);
    $reservedRooms = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $reservedRooms[] = $row['room_type'];
    }

    // Check reservations table for conflicting bookings (events)
    $eventQuery = "
        SELECT room_type 
        FROM reservations
        WHERE doe BETWEEN '$checkinDate' AND '$checkoutDate'
        AND status = 'Approved'
    ";

    $eventResult = mysqli_query($con, $eventQuery);
    while ($row = mysqli_fetch_assoc($eventResult)) {
        $reservedRooms[] = $row['room_type'];
    }

    // Get unique reserved rooms
    $reservedRooms = array_unique($reservedRooms);

    // Query to get available rooms along with their types
    $availableRoomsQuery = "
        SELECT r.name AS room_name, tr.name AS room_type
        FROM rooms r
        JOIN types_room tr ON r.type_id = tr.id
        WHERE r.name NOT IN ('" . implode("', '", $reservedRooms) . "')
    ";

    $availableResult = mysqli_query($con, $availableRoomsQuery);

    if (mysqli_num_rows($availableResult) > 0) {
        echo '<ul>';
        while ($room = mysqli_fetch_assoc($availableResult)) {
            echo '<li><strong>' . $room['room_name'] . '</strong> (' . $room['room_type'] . ')</li>';
        }
        echo '</ul>';
    } else {
        echo 'No rooms available for the selected dates.';
    }
} else {
    echo 'Please provide both check-in and check-out dates.';
}
?>

<?php
require('../admin/inc/db_config.php');
// Set header for JSON response
header('Content-Type: application/json');

// SQL query to fetch approved events and room bookings for today, combining the count
$query = "
SELECT
    CURDATE() AS today,
    (SELECT COUNT(DISTINCT booking_no) FROM reservations WHERE status = 'Approved' AND doe = CURDATE()) AS approved_reservations,
    (SELECT COUNT(DISTINCT booking_no) FROM room_reservation WHERE status = 'Approved' AND arrival_date <= CURDATE() AND departure_date >= CURDATE()) AS approved_room_reservations
";

// Fetch the results
$result = $con->query($query);

$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

echo json_encode($events);

$con->close();
?>

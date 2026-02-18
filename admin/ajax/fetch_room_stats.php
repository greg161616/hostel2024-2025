<?php
require('../inc/db_config.php');

$timeframe = $_GET['timeframe'] ?? 'month'; // Default to last 1 month
$dateFilter = '';

switch ($timeframe) {
    case 'yesterday':
        $dateFilter = "AND r.arrival_date = CURDATE() - INTERVAL 1 DAY";
        break;
    case 'week':
        $dateFilter = "AND r.arrival_date >= CURDATE() - INTERVAL 7 DAY";
        break;
    case 'month':
        $dateFilter = "AND r.arrival_date >= CURDATE() - INTERVAL 1 MONTH";
        break;
    case 'year':
        $dateFilter = "AND r.arrival_date >= CURDATE() - INTERVAL 1 YEAR";
        break;
    default:
        $dateFilter = ''; // No filter for 'all'
}

$roomStats = [];

// Get all rooms
$roomQuery = "SELECT name, price FROM rooms";
$result = $con->query($roomQuery);
while ($row = $result->fetch_assoc()) {
    $roomStats[$row['name']] = ['reservations' => 0, 'totalRevenue' => 0];
}

// Fetch Guest Room Reservations
$guestQuery = "
    SELECT r.room_type, COUNT(*) as reservation_count, 
        SUM(DATEDIFF(r.departure_date, r.arrival_date) * rm.price) as totalRevenue
    FROM room_reservation r
    JOIN rooms rm ON r.room_type = rm.name
    WHERE r.status = 'Approved' AND r.deleted = 0 $dateFilter
    GROUP BY r.room_type";

$result = $con->query($guestQuery);
while ($row = $result->fetch_assoc()) {
    $roomStats[$row['room_type']]['reservations'] = (int) $row['reservation_count'];
    $roomStats[$row['room_type']]['totalRevenue'] = (float) $row['totalRevenue'];
}

// Fetch Function Room Reservations
$functionQuery = "
    SELECT r.room_type, COUNT(*) as reservation_count, 
        SUM(
            CASE WHEN TIMEDIFF(r.end_of_event, r.toe) < '04:00:00' THEN rm.price / 2 ELSE rm.price END
        ) as totalRevenue
    FROM reservations r
    JOIN rooms rm ON r.room_type = rm.name
    WHERE r.status = 'Approved' AND r.deleted = 0 $dateFilter
    GROUP BY r.room_type";

$result = $con->query($functionQuery);
while ($row = $result->fetch_assoc()) {
    if (isset($roomStats[$row['room_type']])) {
        $roomStats[$row['room_type']]['reservations'] += (int) $row['reservation_count'];
        $roomStats[$row['room_type']]['totalRevenue'] += (float) $row['totalRevenue'];
    } else {
        $roomStats[$row['room_type']] = ['reservations' => (int) $row['reservation_count'], 'totalRevenue' => (float) $row['totalRevenue']];
    }
}

header('Content-Type: application/json');
echo json_encode($roomStats);
?>
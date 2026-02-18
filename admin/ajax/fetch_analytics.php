<?php
require('../inc/db_config.php');

$timeframe = isset($_GET['timeframe']) ? $_GET['timeframe'] : 'month';
$dateFilterRoom = "";
$dateFilterFunction = "";

// ✅ Corrected filter logic
switch ($timeframe) {
    case 'yesterday':
        $dateFilterRoom = "AND r.arrival_date = CURDATE() - INTERVAL 1 DAY";
        $dateFilterFunction = "AND r.doe = CURDATE() - INTERVAL 1 DAY";
        break;
    case 'week':
        $dateFilterRoom = "AND r.arrival_date BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()";
        $dateFilterFunction = "AND r.doe BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()";
        break;
    case 'month':
        $dateFilterRoom = "AND r.arrival_date BETWEEN CURDATE() - INTERVAL 1 MONTH AND CURDATE()";
        $dateFilterFunction = "AND r.doe BETWEEN CURDATE() - INTERVAL 1 MONTH AND CURDATE()";
        break;
    case 'year':
        $dateFilterRoom = "AND r.arrival_date BETWEEN CURDATE() - INTERVAL 1 YEAR AND CURDATE()";
        $dateFilterFunction = "AND r.doe BETWEEN CURDATE() - INTERVAL 1 YEAR AND CURDATE()";
        break;
    case 'custom':
        if (isset($_GET['start_date']) && isset($_GET['end_date'])) {
            $startDate = $_GET['start_date'];
            $endDate = $_GET['end_date'];
            $dateFilterRoom = "AND r.arrival_date BETWEEN '$startDate' AND DATE_ADD('$endDate', INTERVAL 1 DAY)";
            $dateFilterFunction = "AND r.doe BETWEEN '$startDate' AND DATE_ADD('$endDate', INTERVAL 1 DAY)";
        }
        break;
}

$roomStats = [];

// ✅ Initialize all rooms to avoid missing room types
$allRoomsQuery = "SELECT name, price FROM rooms";
$result = $con->query($allRoomsQuery);
if (!$result) {
    die(json_encode(['error' => $con->error]));
}

while ($row = $result->fetch_assoc()) {
    $roomStats[$row['name']] = [
        'reservations' => 0,
        'totalRevenue' => 0
    ];
}

// ✅ Query para sa `room_reservation` (Guest Rooms)
$roomReservationQuery = "
    SELECT r.room_type, COUNT(*) as reservation_count, 
           SUM(DATEDIFF(r.departure_date, r.arrival_date) * rm.price) as totalRevenue
    FROM room_reservation r
    JOIN rooms rm ON r.room_type = rm.name
    WHERE r.status = 'Approved' $dateFilterRoom
    GROUP BY r.room_type";

$result = $con->query($roomReservationQuery);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $roomStats[$row['room_type']]['reservations'] = (int) $row['reservation_count'];
        $roomStats[$row['room_type']]['totalRevenue'] = (float) $row['totalRevenue'];
    }
}

// ✅ Query para sa `reservations` (Function Rooms)
$functionReservationQuery = "
    SELECT r.room_type, r.end_of_event, r.toe, r.status
    FROM reservations r
    WHERE r.status = 'Approved' $dateFilterFunction";

$result = $con->query($functionReservationQuery);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $roomNames = explode(',', $row['room_type']); // ✅ Hatiin ang room_type

        foreach ($roomNames as $roomName) {
            $roomName = trim($roomName); // ✅ Siguraduhing walang extra space
            
            // ✅ Kuhanin ang presyo ng kwarto mula sa `rooms` table
            $roomQuery = $con->prepare("SELECT price FROM rooms WHERE name = ?");
            $roomQuery->bind_param("s", $roomName);
            $roomQuery->execute();
            $roomResult = $roomQuery->get_result();
            
            if ($roomRow = $roomResult->fetch_assoc()) {
                $price = (float) $roomRow['price'];
                
                // ✅ Kalkulahin ang revenue
                $revenue = (strtotime($row['end_of_event']) - strtotime($row['toe'])) < 14400 ? ($price / 2) : $price;

                // ✅ I-update ang $roomStats
                if (isset($roomStats[$roomName])) {
                    $roomStats[$roomName]['reservations'] += 1;
                    $roomStats[$roomName]['totalRevenue'] += $revenue;
                } else {
                    $roomStats[$roomName] = [
                        'reservations' => 1,
                        'totalRevenue' => $revenue
                    ];
                }
            }
        }
    }
}
$totalRevenueAllRooms = array_sum(array_column($roomStats, 'totalRevenue'));
$roomStats['totalRevenueAllRooms'] = $totalRevenueAllRooms;


$con->close();
echo json_encode($roomStats);
?>

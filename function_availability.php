<?php
include('db.php'); // Include your DB connection

// Get the date, start time, end time, and room type from the GET request
$date = $_GET['date']; 
$time = $_GET['time']; 
$room_type = $_GET['room_type'];

// SQL query to check overlapping reservations
$sql = "
    SELECT COUNT(*) 
    FROM reservations 
    WHERE room_type = :room_type 
      AND DATE(doe) = :date 
      AND (
            (toe <= :time AND end_of_event > :time) OR
            (toe < :end_time AND end_of_event >= :end_time) OR
            (toe >= :time AND end_of_event <= :end_time)
      )
";

// Prepare the query
$stmt = $conn->prepare($sql);
$stmt->bindParam(':room_type', $room_type);
$stmt->bindParam(':date', $date);
$stmt->bindParam(':time', $time);
$end_time = date("H:i", strtotime('+1 hour', strtotime($time))); // Example: Event duration is assumed to be 1 hour
$stmt->bindParam(':end_time', $end_time);

$stmt->execute();
$count = $stmt->fetchColumn();

// Return the availability as a JSON response
echo json_encode(['available' => $count == 0, 'conflict_count' => $count]);
?>

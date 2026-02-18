<?php
header('Content-Type: application/json');
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$arrival_date = $data['arrival_date'];
$departure_date = $data['departure_date'];
$room_type = $data['room_type'];

$sql = "SELECT * FROM room_reservation 
        WHERE room_type = :room_type 
          AND (
            (:arrival_date BETWEEN arrival_date AND departure_date) OR
            (:departure_date BETWEEN arrival_date AND departure_date) OR
            (arrival_date BETWEEN :arrival_date AND :departure_date)
          )";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':room_type', $room_type);
$stmt->bindParam(':arrival_date', $arrival_date);
$stmt->bindParam(':departure_date', $departure_date);
$stmt->execute();

echo json_encode(['available' => $stmt->rowCount() === 0]);
?>

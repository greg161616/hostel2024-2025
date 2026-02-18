<?php
session_start();
include('db.php');

$userId = $_POST['userId'];
$year = $_POST['year'];
$month = $_POST['month'];

$reservationsStmt = $conn->prepare("SELECT * FROM reservations WHERE user_id = :userId AND YEAR(doe) = :year AND MONTH(doe) = :month AND status = 'Approved'");
$reservationsStmt->execute(['userId' => $userId, 'year' => $year, 'month' => $month]);
$reservations = $reservationsStmt->fetchAll(PDO::FETCH_ASSOC);

$roomReservationsStmt = $conn->prepare("SELECT * FROM room_reservation WHERE user_id = :userId AND YEAR(arrival_date) = :year AND MONTH(arrival_date) = :month AND status = 'Approved'");
$roomReservationsStmt->execute(['userId' => $userId, 'year' => $year, 'month' => $month]);
$roomReservations = $roomReservationsStmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'reservations' => $reservations,
    'roomReservations' => $roomReservations
]);
?>
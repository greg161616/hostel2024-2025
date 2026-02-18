<?php
require 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['id'], $data['table'])) {
    $id = $data['id'];
    $table = $data['table'];
    $allowedTables = ['room_reservation', 'reservations'];

    if (!in_array($table, $allowedTables)) {
        echo json_encode(['success' => false, 'error' => 'Invalid table name.']);
        exit;
    }

    try {
        // Update the status to 'Canceled' in the specified table
        $sql = "UPDATE $table SET status = 'Canceled' WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'You have canceled your booking']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request.']);
}

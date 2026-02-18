<?php
require 'db.php'; // Include your database connection

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    try {
        $query = $conn->prepare("SELECT * FROM reservations WHERE id = :id");
        $query->bindParam(":id", $id, PDO::PARAM_INT);
        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            echo json_encode($result);
        } else {
            echo json_encode(["error" => "Reservation not found"]);
        }
    } catch (PDOException $e) {
        echo json_encode(["error" => "Database error: " . $e->getMessage()]);
    }
}
?>

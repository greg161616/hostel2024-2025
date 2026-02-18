<?php
header('Content-Type: application/json');
require 'db.php'; // Siguraduhin na tama ang database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Debugging: Ipakita ang buong POST data
        file_put_contents("debug.txt", print_r($_POST, true)); // Tingnan ang nilalaman nito sa debug.txt

        // Kunin ang mga datos mula sa POST request
        $id = $_POST['id'] ?? null;
        $full_name = $_POST['full_name'] ?? null;
        $department = $_POST['department'] ?? null;
        $purpose = $_POST['purpose'] ?? null;
        $room_type = $_POST['room_type'] ?? null;
        $event_name = $_POST['event_name'] ?? null;
        $doe = $_POST['doe'] ?? null;
        $toe = $_POST['toe'] ?? null;
        $end_of_event = $_POST['end_of_event'] ?? null;
        $nop = $_POST['nop'] ?? null;
        $vsetup = $_POST['vsetup'] ?? null;
        $email = $_POST['email'] ?? null;
        $contact = $_POST['contact'] ?? null;
        $remarks = $_POST['remarks'] ?? null;
        $miscellaneous = $_POST['miscellaneous'] ?? null;
        $banquet_type = $_POST['banquet_type'] ?? null;

        // Debugging: I-log ang mga natanggap na data
        error_log("Received Data: " . print_r($_POST, true));

        // Validation: Siguraduhin na walang kulang na fields
        if (!$id || !$full_name || !$department || !$purpose || !$room_type || !$event_name || !$doe || !$toe || !$end_of_event || !$nop || !$email || !$contact || !$banquet_type) {
            echo json_encode(["success" => false, "message" => "Please fill in all required fields."]);
            exit;
        }

        // I-check kung existing ang reservation ID
        $checkStmt = $conn->prepare("SELECT id FROM reservations WHERE id = ?");
        $checkStmt->execute([$id]);

        if ($checkStmt->rowCount() === 0) {
            echo json_encode(["success" => false, "message" => "Reservation ID not found."]);
            exit;
        }

        // I-update ang reservation
        $sql = "UPDATE reservations SET 
                full_name = ?, 
                department = ?, 
                purpose = ?, 
                room_type = ?, 
                event_name = ?, 
                doe = ?, 
                toe = ?, 
                end_of_event = ?, 
                nop = ?, 
                vsetup = ?, 
                email = ?, 
                contact = ?, 
                remarks = ?, 
                miscellaneous = ?, 
                banquet_type = ? 
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $success = $stmt->execute([
            $full_name, $department, $purpose, $room_type, $event_name, 
            $doe, $toe, $end_of_event, $nop, $vsetup, 
            $email, $contact, $remarks, $miscellaneous, $banquet_type, $id
        ]);

        if ($success) {
            echo json_encode(["success" => true, "message" => "Function reservation updated successfully."]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to update reservation."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}

?>

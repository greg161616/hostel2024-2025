<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Handle saving liabilities
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $reservation_no = $_POST['reservation_no'];
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    $notes = $_POST['notes'];
    $user_id = $_POST['user_id']; // Get the user_id from the form

    // Validate inputs
    if (empty($reservation_no) || empty($name) || empty($amount) || empty($user_id)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }

    // SQL to insert liability into the database
    $sql = "INSERT INTO liabilities (user_id, reservation_no, name, amount, notes) 
            VALUES (?, ?, ?, ?, ?)";

    // Prepare and execute the SQL statement
    if ($stmt = $con->prepare($sql)) {
        $stmt->bind_param('issds', $user_id, $reservation_no, $name, $amount, $notes);
        
        if ($stmt->execute()) {
            // Add notification if the liability was successfully saved
            $message = "You have a new liability. Click here to view details.";
            $notification_sql = "INSERT INTO notifications (user_id, message) 
                                 VALUES (?, ?)";
            if ($notification_stmt = $con->prepare($notification_sql)) {
                $notification_stmt->bind_param('is', $user_id, $message);
                $notification_stmt->execute();
                $notification_stmt->close();
            }
            
            echo json_encode(['success' => true, 'message' => 'Liability saved successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save liability']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare SQL statement']);
    }

    $con->close();
} elseif (isset($_GET['reservation_no'])) {
    // Handle fetching user data based on reservation_no
    $reservationNo = $_GET['reservation_no'];

    // First, check the `room_reservation` table
    $stmt = $con->prepare("SELECT ur.id as user_id, ur.name
                            FROM room_reservation rr
                            JOIN user_reg ur ON rr.user_id = ur.id
                            WHERE rr.booking_no = ?");
    $stmt->bind_param("s", $reservationNo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch user details from `room_reservation`
        $row = $result->fetch_assoc();
        echo json_encode(['success' => true, 'full_name' => $row['name'], 'user_id' => $row['user_id']]);
    } else {
        // If not found in `room_reservation`, check the `reservations` table
        $stmt = $con->prepare("SELECT user_id, full_name FROM reservations WHERE booking_no = ?");
        $stmt->bind_param("s", $reservationNo);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Fetch user details from `reservations`
            $row = $result->fetch_assoc();
            echo json_encode(['success' => true, 'full_name' => $row['full_name'], 'user_id' => $row['user_id']]);
        } else {
            echo json_encode(['success' => false]);
        }
    }

    $stmt->close();
}
?>

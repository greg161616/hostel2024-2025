<?php
session_start();
include('db.php'); // Database connection

// Get the notification ID from the URL parameter
if (isset($_GET['notification_id']) && isset($_SESSION['uId'])) {
    $notification_id = intval($_GET['notification_id']);
    $user_id = intval($_SESSION['uId']);

    // Fetch the notification details to determine the redirection target
    $sql = "SELECT * FROM notifications WHERE id = :notification_id AND user_id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':notification_id', $notification_id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $notification = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($notification) {
        // Mark the notification as read
        $sql_update = "UPDATE notifications SET is_read = 1 WHERE id = :notification_id AND user_id = :user_id";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bindParam(':notification_id', $notification_id, PDO::PARAM_INT);
        $stmt_update->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt_update->execute();

        // Determine redirection based on the notification type
        $message = strtolower($notification['message']);
        if (strpos($message, 'liability') !== false) {
            // Redirect to liabilities.php for liability-related notifications
            header("Location: liabilities.php");
        } else {
            // Default redirection for other notifications
            header("Location: bookings.php");
        }
        exit();
    }
}

// If notification ID is invalid or user is not logged in, redirect to a default page
header("Location: bookings.php");
exit();
?>

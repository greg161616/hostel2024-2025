<?php
session_start();
include('db.php'); // Make sure this file contains the PDO connection

// Ensure the user is logged in
if (!isset($_SESSION['uId'])) {
    die('User not logged in');
}

// Ensure notification_id is set
if (isset($_POST['notification_id'])) {
    $notification_id = $_POST['notification_id'];
    $user_id = $_SESSION['uId'];

    // Query to delete the notification
    $sql = "DELETE FROM notifications WHERE id = :notification_id AND user_id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':notification_id', $notification_id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        // Redirect back to the same page after deletion
        header("Location: index.php"); // Adjust to the relevant page
        exit();
    } else {
        echo "Failed to delete notification.";
    }
} else {
    echo "Notification ID not provided.";
}
?>

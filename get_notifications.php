<?php
session_start();
include('db.php'); // Make sure this file contains the PDO connection

// Ensure the user is logged in
if (!isset($_SESSION['uId'])) {
    die('User not logged in');
}

$user_id = $_SESSION['uId']; // Get user ID from session

// Query to fetch all notifications for the user
$sql = "SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();

$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check if there are notifications and return them as HTML
if ($notifications) {
    foreach ($notifications as $notification) {
        $notification_id = $notification['id'];
        $message = $notification['message'];
        $created_at = $notification['created_at']; // Get the creation date

        // Format the creation date to a more readable format
        $formatted_date = date('F j, Y, g:i a', strtotime($created_at)); // Example: January 15, 2025, 3:00 pm

        // Check if the notification is related to liabilities
        $is_liability = strpos(strtolower($message), 'liability') !== false; // Case-insensitive check
        
        // Redirect to liabilities.php if related to liabilities, otherwise markAsRead.php
        $href = $is_liability ? "liabilities.php" : "markAsRead.php?notification_id={$notification_id}";

        // Display notification message with a delete button
        echo "<a class='dropdown-item' href='$href' style='white-space: normal; word-wrap: break-word;'>
                {$message} <br>
                <small class='text-muted'>$formatted_date</small>
                <small> 
                    <form action='deleteNotification.php' method='POST' style='display:inline;'>
                        <input type='hidden' name='notification_id' value='{$notification_id}'>
                        <button type='submit' class='btn btn-link' style='font-size: 1rem;'>Delete</button>
                    </form>
                </small>
              </a>
              <hr />";
    }
} else {
    echo "<a class='dropdown-item' href='#'>No notifications available</a>";
}
?>

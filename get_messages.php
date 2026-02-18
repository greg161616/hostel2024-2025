<?php
// Include the database connection
include('admin/inc/db_config.php');
require('admin/inc/essentials.php');

// Check if user_id is passed via GET
if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    // Fetch chat messages for the given user
    $stmt = $con->prepare("SELECT sender, message, image_url FROM chat_messages WHERE user_id = ? ORDER BY timestamp ASC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'sender' => $row['sender'],
            'text' => $row['message'],
            'image' => $row['image_url']
        ];
    }

    // Return the messages as JSON
    echo json_encode(['messages' => $messages]);

    $stmt->close();
}
?>

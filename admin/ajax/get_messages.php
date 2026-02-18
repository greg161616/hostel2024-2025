<?php
    require('../inc/db_config.php');
    require('../inc/essentials.php');
    adminLogin();


header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $userId = $input['user_id'] ?? 0;

    if (!$userId) {
        echo json_encode(['error' => 'User ID is required']);
        exit;
    }

    // Adjust the query to retrieve messages
    $sql = "SELECT sender, message, image_url, timestamp 
            FROM chat_messages 
            WHERE user_id = ?  
            ORDER BY timestamp ASC";

    $stmt = $con->prepare($sql);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $messages = [];
    while ($row = $result->fetch_assoc()) {
        // Ensure the image URL is complete and valid
        if ($row['image_url']) {
            $row['image_url'] = SITE_URL . 'images/chat/' . basename($row['image_url']);
        }
        $messages[] = $row;
    }

    echo json_encode($messages);
    exit;
}
?>

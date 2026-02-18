<?php
    require('../inc/db_config.php');



header('Content-Type: application/json');

// Get the input data
$input = json_decode(file_get_contents('php://input'), true);
$userId = $input['user_id'] ?? null;

if ($userId) {
    // Mark user as deleted (hidden)
    $sql = "INSERT INTO hidden_users (user_id) VALUES (?) ON DUPLICATE KEY UPDATE user_id = user_id";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('i', $userId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid user ID']);
}
?>

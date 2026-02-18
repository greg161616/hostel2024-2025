<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $userId = $input['user_id'] ?? 0;

    if ($userId) {
        $sql = "UPDATE chat_messages SET is_read = 1 WHERE sender = 'user' AND user_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param('i', $userId);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    }
}
?>

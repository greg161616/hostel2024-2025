<?php
require('../inc/db_config.php');
header('Content-Type: application/json');

$response = ['success' => false, 'unread_count' => 0];

try {
    $data = json_decode(file_get_contents('php://input'), true);
    $notificationId = $data['id'];

    // Delete the notification from the database
    $deleteQuery = "DELETE FROM admin_notifications WHERE id = ?";
    $stmt = $con->prepare($deleteQuery);
    $stmt->bind_param("i", $notificationId);
    $stmt->execute();

    // Fetch updated unread count
    $countQuery = "SELECT COUNT(*) AS unread_count FROM admin_notifications WHERE is_read = 0";
    $countResult = mysqli_query($con, $countQuery);
    if ($row = mysqli_fetch_assoc($countResult)) {
        $response['unread_count'] = (int)$row['unread_count'];
    }

    $response['success'] = true;
} catch (Exception $e) {
    $response['error'] = 'An error occurred: ' . $e->getMessage();
} finally {
    mysqli_close($con);
    echo json_encode($response);
}
?>

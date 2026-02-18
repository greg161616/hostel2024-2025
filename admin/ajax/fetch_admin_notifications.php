<?php
require('../inc/db_config.php');
header('Content-Type: application/json');

$response = [
    'success' => false,
    'unread_count' => 0,
    'notifications' => []
];

try {
    $unreadQuery = "SELECT COUNT(*) AS unread_count FROM admin_notifications WHERE is_read = 0";
    $unreadResult = mysqli_query($con, $unreadQuery);
    if ($row = mysqli_fetch_assoc($unreadResult)) {
        $response['unread_count'] = (int)$row['unread_count'];
    }

    $fetchQuery = "SELECT id, message, created_at, booking_no, source_table FROM admin_notifications WHERE is_read = 0 ORDER BY created_at DESC LIMIT 10";
    $fetchResult = mysqli_query($con, $fetchQuery);
    while ($row = mysqli_fetch_assoc($fetchResult)) {
        $response['notifications'][] = $row;
    }

    $response['success'] = true;
} catch (Exception $e) {
    $response['error'] = 'An error occurred: ' . $e->getMessage();
} finally {
    mysqli_close($con);
    echo json_encode($response);
}
?>

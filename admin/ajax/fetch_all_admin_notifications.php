<?php
require('../inc/db_config.php');
header('Content-Type: application/json');

$response = [
    'success' => false,
    'notifications' => []
];

try {
    $fetchQuery = "SELECT id, message, created_at, booking_no, source_table FROM admin_notifications ORDER BY created_at DESC";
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

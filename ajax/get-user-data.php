<?php
session_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');

if (isset($_SESSION['uId'])) {
    $id = $_SESSION['uId'];

    $sql = "SELECT name, phonenum, address, pincode, dob, profile FROM user_reg WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Ensure the profile field contains the full URL
        if (!empty($user['profile'])) {
            $user['profile'] = USERS_IMG_PATH . $user['profile'];
        }
        echo json_encode(['success' => true, 'data' => $user]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
}
?>

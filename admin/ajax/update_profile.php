<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

$response = ["success" => false, "error" => null, "profile" => null];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_id = $_SESSION['adminId'];
    $admin_name = trim($_POST['admin_name']);
    $user_email = trim($_POST['user_email']);
    $admin_pass = trim($_POST['admin_pass']);
    $profile_picture = $_FILES['profile'];

    // Handle profile picture upload
    if ($profile_picture['size'] > 0) {
        $profile_path = basename($profile_picture['name']);
        $target_file = UPLOAD_IMAGE_PATH . USERS_FOLDER . $profile_path;

        if (!move_uploaded_file($profile_picture['tmp_name'], $target_file)) {
            $response['error'] = "Failed to upload profile picture.";
            echo json_encode($response);
            exit();
        }

        $response['profile'] = USERS_IMG_PATH . $profile_path; // Send profile path back to frontend
    } else {
        $profile_path = null;
    }

    // Prepare the SQL query for updating profile
    $sql = "UPDATE admin_cred SET admin_name = ?, user_email = ?, profile = IFNULL(?, profile)";

    $params = [$admin_name, $user_email, $profile_path];

    // If password is provided, hash it and add it to the query
    if (!empty($admin_pass)) {
        $sql .= ", admin_pass = ?";
        $params[] = password_hash($admin_pass, PASSWORD_DEFAULT);
    }

    $sql .= " WHERE sr_no = ?";

    // Add admin ID to params
    $params[] = $admin_id;

    // Prepare and execute the statement
    $stmt = $con->prepare($sql);

    if ($stmt) {
        $stmt->bind_param(str_repeat("s", count($params) - 1) . "i", ...$params);

        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['error'] = "Failed to update profile.";
        }

        $stmt->close();
    } else {
        $response['error'] = "Error preparing statement: " . $con->error;
    }
} else {
    $response['error'] = "Invalid request.";
}

echo json_encode($response);
?>

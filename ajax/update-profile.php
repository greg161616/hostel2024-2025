<?php
session_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_SESSION['uId'];  // Assuming the user is logged in
    $name = $_POST['name'];
    $phonenum = $_POST['phonenum'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode'];
    $dob = $_POST['dob'];

    // Check if a new profile image was uploaded
    $profile = $_FILES['profile']['name'];
    $profile_path = null;

    // If a new profile image is uploaded, process it
    if (!empty($profile)) {
        $target_dir = UPLOAD_IMAGE_PATH . USERS_FOLDER;
        $unique_name = uniqid() . "_" . basename($profile);
        $target_file = $target_dir . $unique_name;

        // Try to upload the file
        if (move_uploaded_file($_FILES['profile']['tmp_name'], $target_file)) {
            $profile_path = $unique_name;  // Store only the filename in the database
        } else {
            $profile_path = null;  // If upload fails, do not change the profile
        }
    } else {
        // If no new image, retain the existing profile picture
        // First, fetch the current profile path from the database
        $sql = "SELECT profile FROM user_reg WHERE id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $current_user = $result->fetch_assoc();
            $profile_path = $current_user['profile'];  // Use the current profile if no new file
        }
    }

    // Update the database
    $sql = "UPDATE user_reg SET 
            name = ?, phonenum = ?, address = ?, pincode = ?, dob = ?, profile = ? 
            WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('ssssssi', $name, $phonenum, $address, $pincode, $dob, $profile_path, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database update failed']);
    }
}
?>

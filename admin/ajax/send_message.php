<?php
    require('../inc/db_config.php');
    require('../inc/essentials.php');
    adminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender = $_POST['sender'];
    $message = $_POST['message'] ?? '';
    $userId = $_POST['user_id'];
    $imageUrl = null;

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmpName = $_FILES['image']['tmp_name'];
        $imageName = basename($_FILES['image']['name']);
        $imagePath = UPLOAD_IMAGE_PATH . CHAT_FOLDER . $imageName;

        // Move the uploaded file to the desired directory
        if (move_uploaded_file($imageTmpName, $imagePath)) {
            $imageUrl = CHAT_IMG_PATH . $imageName; // Public URL path
        }
    }

    $sql = "INSERT INTO chat_messages (sender, message, image_url, user_id) 
            VALUES (?, ?, ?, ?)";

    $stmt = $con->prepare($sql);
    $stmt->bind_param('sssi', $sender, $message, $imageUrl, $userId);

    if ($stmt->execute()) {
        echo "Message sent!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<?php
// Include the database connection
include('admin/inc/db_config.php');
require('admin/inc/essentials.php');

// Check if data is submitted via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if there's a text message or an image

   // Capture the sender from the POST request
$sender = $_POST['sender'];  // sender can be 'user' or 'admin', depending on the user making the request
$message = $_POST['message'] ?? '';  // If no message, set as empty string
$user_id = $_POST['user_id'];  // Get the active user's ID

// Check if there's an uploaded image
if (isset($_FILES['image'])) {
    // Process the image
    $image = $_FILES['image'];
    $image_name = $image['name'];
    $image_tmp_name = $image['tmp_name'];

    // Use the full path to the 'chat' directory
    $image_folder = $_SERVER['DOCUMENT_ROOT'] . '/hostel/images/chat/';

    // Make sure the folder exists and is writable
    if (!is_dir($image_folder)) {
        mkdir($image_folder, 0777, true);  // Create the directory if it doesn't exist
    }

    // Move the uploaded image to the 'uploads' folder
    if (move_uploaded_file($image_tmp_name, $image_folder . $image_name)) {
        $image_url = 'images/chat/' . $image_name;  // Save the image URL relative to the root
    } else {
        $image_url = NULL;  // If image upload fails
    }
} else {
    $image_url = NULL;  // No image uploaded
}

// Insert the message into the database
if ($message != '' || $image_url != NULL) {
    $stmt = $con->prepare("INSERT INTO chat_messages (sender, message, image_url, user_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $sender, $message, $image_url, $user_id);

    if ($stmt->execute()) {
        echo "Message sent!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "No message or image to send!";
}

}
?>

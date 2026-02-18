<?php
require_once 'db.php';
require('admin/inc/essentials.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['booking_no'])) {
    $booking_no = trim($_POST['booking_no']);

    if (!empty($_FILES['attachment']['name'])) {
        $file = $_FILES['attachment'];
        $folder = ATTACHMENTS_FOLDER;

        $allowed_types = ['pdf', 'jpg', 'jpeg', 'png', 'docx'];
        $max_size = 10 * 1024 * 1024; // 10MB
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_types) || $file['size'] > $max_size) {
            exit("Invalid file. Allowed: PDF, JPG, PNG, DOCX (Max: 10MB).");
        }

        // Identify the correct table for the booking number
        $stmt = $conn->prepare("SELECT table_name FROM (
                                  SELECT 'room_reservation' AS table_name FROM room_reservation WHERE booking_no = ? 
                                  UNION 
                                  SELECT 'reservations' AS table_name FROM reservations WHERE booking_no = ?
                               ) AS tables");
        $stmt->execute([$booking_no, $booking_no]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) exit("Invalid booking number.");

        // Ensure the upload directory exists
        $upload_dir = UPLOAD_IMAGE_PATH;
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        // Get the original filename and sanitize it
        $original_file_name = basename($file['name']);
        $original_file_name = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $original_file_name); // Remove special characters

        // Define file path using the original filename
        $file_path =  $original_file_name;

        if (move_uploaded_file($file['tmp_name'], $upload_dir . $original_file_name)) {
            $stmt = $conn->prepare("UPDATE {$result['table_name']} SET attachment = ? WHERE booking_no = ?");
            $stmt->execute([$file_path, $booking_no]);

            echo "Attachment updated successfully!";
        } else {
            echo "File upload failed.";
        }
    } else {
        echo "No file uploaded.";
    }
} else {
    echo "Invalid request.";
}
?>

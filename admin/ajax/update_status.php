<?php
require('../inc/db_config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $response = "Update failed.";

    if (isset($_POST['status'])) {
        $status = $_POST['status'];
        $sql = "UPDATE room_reservation SET status = ? WHERE id = ?";
    } elseif (isset($_POST['payment_status'])) {
        $payment_status = $_POST['payment_status'];
        $sql = "UPDATE room_reservation SET payment_status = ? WHERE id = ?";
    } else {
        echo "Invalid request.";
        exit;
    }

    $stmt = mysqli_prepare($con, $sql);
    if ($stmt) {
        if (isset($status)) {
            mysqli_stmt_bind_param($stmt, "si", $status, $id);
        } else {
            mysqli_stmt_bind_param($stmt, "si", $payment_status, $id);
        }
        if (mysqli_stmt_execute($stmt)) {
            $response = "Updated successfully.";
        }
        mysqli_stmt_close($stmt);
    }

    echo $response;
}
?>

<?php
require 'db.php'; // Siguraduhin na tama ang connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $id = $_POST['id'];
        $principal_guest_name = $_POST['principal-guest-name'];
        $dob = $_POST['dob'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $contact = $_POST['contact'];
        $arrival_date = $_POST['arrival-date'];
        $departure_date = $_POST['departure-date'];
        $checkin_time = $_POST['checkin-time'];
        $checkout_time = $_POST['checkout-time'];
        $room_type = $_POST['room-type'];
        $remarks = $_POST['remarks'];

        $sql = "UPDATE room_reservation SET 
                principal_guest_name = :principal_guest_name, 
                dob = :dob, 
                email = :email, 
                address = :address, 
                contact = :contact, 
                arrival_date = :arrival_date, 
                departure_date = :departure_date, 
                checkin_time = :checkin_time, 
                checkout_time = :checkout_time, 
                room_type = :room_type, 
                remarks = :remarks 
                WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':principal_guest_name' => $principal_guest_name,
            ':dob' => $dob,
            ':email' => $email,
            ':address' => $address,
            ':contact' => $contact,
            ':arrival_date' => $arrival_date,
            ':departure_date' => $departure_date,
            ':checkin_time' => $checkin_time,
            ':checkout_time' => $checkout_time,
            ':room_type' => $room_type,
            ':remarks' => $remarks,
            ':id' => $id
        ]);

        echo json_encode(["success" => true, "message" => "Reservation updated successfully."]);
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Error updating reservation: " . $e->getMessage()]);
    }
}
?>

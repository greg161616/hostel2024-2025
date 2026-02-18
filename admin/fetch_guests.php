<?php
    require('inc/db_config.php');


    if (isset($_POST['action']) && $_POST['action'] === 'fetchGuests') {
        $reservation_id = intval($_POST['reservation_id']);
        $otherGuests = fetchOtherGuests($reservation_id, $con);
    
        // Return JSON response
        echo json_encode($otherGuests);
        exit;
    }


    function fetchOtherGuests($reservation_id, $con) {
        $query = "SELECT guest_name, dob, age FROM room_guests WHERE reservation_id = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("i", $reservation_id);
        $stmt->execute();
        $result = $stmt->get_result();
    
        $guests = [];
        while ($row = $result->fetch_assoc()) {
            $guests[] = $row;
        }
        return $guests;
    }


    ?>


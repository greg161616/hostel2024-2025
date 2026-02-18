<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservation_id = $_POST['reservation_id'];
    $user_id = $_POST['user_id'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];

    // Validate inputs
    if (empty($reservation_id) || empty($user_id) || empty($rating) || empty($review)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }

    try {
        // Check if the user has already submitted a review for this reservation (Room Reservation)
        $sql_check_review = "SELECT id FROM room_reviews WHERE reservation_id = :reservation_id AND user_id = :user_id";
        $stmt_check_review = $conn->prepare($sql_check_review);
        $stmt_check_review->bindParam(':reservation_id', $reservation_id);
        $stmt_check_review->bindParam(':user_id', $user_id);
        $stmt_check_review->execute();
        $existing_review = $stmt_check_review->fetch(PDO::FETCH_ASSOC);

        // If review already exists, prevent submission
        if ($existing_review) {
            echo json_encode(['success' => false, 'message' => 'You have already submitted a review for this reservation.']);
            exit;
        }

        // Check if the reservation_id exists in either the room_reservation or function_reservations table
        $sql_check_room_reservation = "SELECT id FROM room_reservation WHERE id = :reservation_id";
        $stmt_check_room_reservation = $conn->prepare($sql_check_room_reservation);
        $stmt_check_room_reservation->bindParam(':reservation_id', $reservation_id);
        $stmt_check_room_reservation->execute();
        $room_reservation = $stmt_check_room_reservation->fetch(PDO::FETCH_ASSOC);

        $sql_check_function_reservation = "SELECT id FROM reservations WHERE id = :reservation_id";
        $stmt_check_function_reservation = $conn->prepare($sql_check_function_reservation);
        $stmt_check_function_reservation->bindParam(':reservation_id', $reservation_id);
        $stmt_check_function_reservation->execute();
        $function_reservation = $stmt_check_function_reservation->fetch(PDO::FETCH_ASSOC);

        if ($room_reservation) {
            // Reservation is for a guest room, insert into room_reviews
            $sql = "INSERT INTO room_reviews (reservation_id, user_id, rating, review) VALUES (:reservation_id, :user_id, :rating, :review)";
        } elseif ($function_reservation) {
            // Reservation is for a function room, insert into function_room_reviews
            // Check if the user has already submitted a review for this function room reservation
            $sql_check_function_review = "SELECT id FROM function_room_reviews WHERE reservation_id = :reservation_id AND user_id = :user_id";
            $stmt_check_function_review = $conn->prepare($sql_check_function_review);
            $stmt_check_function_review->bindParam(':reservation_id', $reservation_id);
            $stmt_check_function_review->bindParam(':user_id', $user_id);
            $stmt_check_function_review->execute();
            $existing_function_review = $stmt_check_function_review->fetch(PDO::FETCH_ASSOC);

            // If review already exists for function room reservation
            if ($existing_function_review) {
                echo json_encode(['success' => false, 'message' => 'You have already submitted a review for this function room reservation.']);
                exit;
            }

            $sql = "INSERT INTO function_room_reviews (reservation_id, user_id, rating, review) VALUES (:reservation_id, :user_id, :rating, :review)";
        } else {
            // Reservation not found in either table
            echo json_encode(['success' => false, 'message' => 'Reservation not found.']);
            exit;
        }

        // Prepare and execute the insert statement
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':reservation_id', $reservation_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':rating', $rating);
        $stmt->bindParam(':review', $review);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Review submitted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'You have already submitted a review for this room reservation']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>

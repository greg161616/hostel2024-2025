<?php
include 'db.php'; // Your DB connection file

// Fetch reviews from both tables
$query = "
    SELECT 'Guest Room' AS type, r.rating, r.review, u.name, u.profile, r.created_at
    FROM room_reviews r
    JOIN user_reg u ON r.user_id = u.id
    UNION ALL
    SELECT 'Function Room' AS type, fr.rating, fr.review, u.name, u.profile, fr.created_at
    FROM function_room_reviews fr
    JOIN user_reg u ON fr.user_id = u.id
    ORDER BY created_at DESC LIMIT 10;
";

try {
    $stmt = $conn->prepare($query);  // Use $conn here instead of $pdo
    $stmt->execute();
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($reviews);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database query failed: ' . $e->getMessage()]);
}
?>

<?php

// Get posted data
require('../inc/link.php');

$type_id = isset($_POST['id']) ? $_POST['id'] : null;
$offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
$displayedIds = isset($_POST['displayedIds']) ? json_decode($_POST['displayedIds'], true) : [];
$limit = 3;

// Prepare placeholders for excluded room IDs in SQL query
$excludedPlaceholders = count($displayedIds) ? implode(',', array_fill(0, count($displayedIds), '?')) : '';
$exclusionQuery = count($displayedIds) ? "AND `id` NOT IN ($excludedPlaceholders)" : '';

// Adjust query based on type_id presence
$query = $type_id ?
    "SELECT * FROM `rooms` WHERE `type_id`=? AND `status`=? AND `removed`=? $exclusionQuery ORDER BY `id` DESC LIMIT ?, ?" :
    "SELECT * FROM `rooms` WHERE `status`=? AND `removed`=? $exclusionQuery ORDER BY `id` DESC LIMIT ?, ?";

$params = $type_id ? array_merge([$type_id, 1, 0], $displayedIds, [$offset, $limit]) : array_merge([1, 0], $displayedIds, [$offset, $limit]);
$types = $type_id ? str_repeat('i', count($params)) : str_repeat('i', count($params));

$room_res = select($query, $params, $types);

$newRoomIds = [];
$output = "";

while ($room_data = mysqli_fetch_assoc($room_res)) {
    $newRoomIds[] = $room_data['id'];

    // Get features of room
    $fea_q = mysqli_query($con, "SELECT f.name FROM `features` f 
        INNER JOIN `room_features` rfea ON f.id = rfea.features_id 
        WHERE rfea.room_id = '$room_data[id]'");
    $features_data = "";
    while ($fea_row = mysqli_fetch_assoc($fea_q)) {
        $features_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>$fea_row[name]</span>";
    }

    // Get facilities of room
    $fac_q = mysqli_query($con, "SELECT f.name FROM `facilities` f 
        INNER JOIN `room_facilities` rfac ON f.id = rfac.facilities_id 
        WHERE rfac.room_id = '$room_data[id]'");
    $facilities_data = "";
    while ($fac_row = mysqli_fetch_assoc($fac_q)) {
        $facilities_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>$fac_row[name]</span>";
    }

    // Get thumbnail
    $room_thumb = ROOMS_IMG_PATH . "thumbnail.jpg";
    $thumb_q = mysqli_query($con, "SELECT * FROM `room_image` WHERE `room_id`='$room_data[id]' AND `thumb`='1'");
    if (mysqli_num_rows($thumb_q) > 0) {
        $thumb_res = mysqli_fetch_assoc($thumb_q);
        $room_thumb = ROOMS_IMG_PATH . $thumb_res['image'];
    }

    // Display price only for external users
    $price_display = (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external') ? "<h6 class='mb-4'>₱$room_data[price] per Day/Night</h6>" : "";

    // Check if user has liabilities
    $book_btn = "";
    if (!$settings_r['shutdown']) {
        $login = isset($_SESSION['login']) && $_SESSION['login'] == true ? 1 : 0;
        if ($login) {
            $user_id = $_SESSION['uId'];
            $liabilities_query = "SELECT COUNT(*) AS total_liabilities FROM liabilities WHERE user_id = $user_id";
            $result = $con->query($liabilities_query);
            $liabilities = $result->fetch_assoc();

            if ($liabilities['total_liabilities'] > 0) {
                $book_btn = "<button class='btn btn-sm w-100 text-white custom-bg shadow-none mb-2' disabled>You have liabilities</button>";
            } else {
                $book_btn = "<button onclick='checkLoginToBook($login, $room_data[id], $room_data[type_id], \"$room_data[name]\",$room_data[quantity])' class='btn btn-sm w-100 text-white custom-bg shadow-none mb-2'>Book Now</button>";
            }
        } else {
            $book_btn = "<button onclick='checkLoginToBook($login, $room_data[id], $room_data[type_id], \"$room_data[name]\",$room_data[quantity])' class='btn btn-sm w-100 text-white custom-bg shadow-none mb-2'>Book Now</button>";
        }
    }

    // Generate room card
    $output .= <<<data
    <div class="card mb-4 border-0 shadow-none">
        <div class="row g-0 p-3 align-items-center">
            <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                <img src="$room_thumb" class="img-fluid rounded">
            </div>
            <div class="col-md-5 px-lg-3 px-md-3 px-0">
                <h5 class="mb-3">$room_data[name]</h5>
    data;

    // Hide Features & Facilities for Function Rooms (ID: 8)
    if ($room_data['type_id'] != 8) {
        $output .= <<<data
                    <div class="features mb-3">
                        <h6 class="mb-1">Features</h6>
                        $features_data
                    </div>
                    <div class="facilities mb-3">
                        <h6 class="mb-1">Facilities</h6>
                        $facilities_data
                    </div>
    data;
    }

    $output .= <<<data
                    <div class="guest">
                        <h6 class="mb-1">Guest</h6>
                        <span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>$room_data[quantity] person</span>
                    </div>
                </div>
                <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                    $price_display
                    $book_btn
                    <a href="room_details.php?id=$room_data[id]" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                </div>
            </div>
        </div>
    data;

    }

// Return the new room IDs in response header
header('Displayed-Room-Ids: ' . json_encode($newRoomIds));
echo $output;
?>
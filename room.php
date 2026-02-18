<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta http-equiv="X-UA-Compatible " content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <?php require('inc/link.php');?>
 <title> <?php echo $settings_r['site_title'] ?> ROOMS</title>
 <style>
        :root {
            --primary-red: #DC2626;
            --secondary-red: #991B1B;
            --light-red: #FEE2E2;
            --dark-text: #1F2937;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F9FAFB;
        }

        .page-title {
            color: var(--primary-red);
            font-size: 2.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            padding-bottom: 15px;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background-color: var(--primary-red);
        }

        #roomContainer {
            height: auto;
            max-height: 800px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--primary-red) #F3F4F6;
        }

        #roomContainer::-webkit-scrollbar {
            width: 8px;
        }

        #roomContainer::-webkit-scrollbar-track {
            background: #F3F4F6;
        }

        #roomContainer::-webkit-scrollbar-thumb {
            background-color: var(--primary-red);
            border-radius: 20px;
        }

        .room-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            margin-bottom: 25px;
        }

        .room-card:hover {
            transform: translateY(-5px);
        }

        .room-image {
            border-radius: 12px;
            overflow: hidden;
        }

        .room-image img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .room-image img:hover {
            transform: scale(1.05);
        }

        .room-details {
            padding: 20px;
        }

        .room-title {
            color: var(--dark-text);
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .feature-badge {
            background-color: var(--light-red);
            color: var(--primary-red);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin: 5px;
            display: inline-block;
        }

        .book-btn {
            background-color: var(--primary-red);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .book-btn:hover {
            background-color: var(--secondary-red);
        }

        .details-btn {
            border: 2px solid var(--primary-red);
            color: var(--primary-red);
            background: transparent;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .details-btn:hover {
            background-color: var(--primary-red);
            color: white;
        }

        .calendar-widget {
            background: linear-gradient(135deg, var(--primary-red), var(--secondary-red));
            border-radius: 15px;
            padding: 25px;
            color: white;
            text-align: center;
        }

        .calendar-day {
            font-size: 2rem;
            font-weight: 700;
        }

        .calendar-date {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1;
            margin: 10px 0;
        }

        .calendar-month {
            font-size: 1.2rem;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }

            .room-image img {
                height: 200px;
            }

            .room-title {
                font-size: 1.2rem;
            }

            .feature-badge {
                font-size: 0.8rem;
            }
        }

        .multi-booking-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .multi-booking-title {
            color: var(--primary-red);
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 15px;
            text-align: center;
        }

        .room-checkbox {
            accent-color: var(--primary-red);
        }

        #multiBookBtn {
            background-color: var(--primary-red);
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        #multiBookBtn:disabled {
            background-color: #ccc;
        }

        #multiBookBtn:not(:disabled):hover {
            background-color: var(--secondary-red);
        }

        .no-rooms-message {
            text-align: center;
            padding: 50px 20px;
            background-color: var(--light-red);
            border-radius: 15px;
            color: var(--primary-red);
        }

        .no-rooms-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
    </style>
</head>

<?php $user_id = $_SESSION['uId'] ?? '';?>
<body class="bg-light">

   <?php require('inc/header.php');?>

   <div class="my-5 px-4">
      <h2 class="fw-bold h-font text-center">OUR ROOMS</h2>
   </div>

        <!--room form check avail-->
        <div class="container-fluid">
         <div class="row">

         <!-- calendar -->
  
 <div class="col-lg-3 col-md-12 col-12 mb-lg-0 mb-4 ps-lg-4">
            <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow">
                <div class="container-fluid flex-lg-column align-items-stretch">



                    <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow">
            
                      <div class="container-fluid flex-lg-column align-items-stretch">
            
                        <div class="p-3">
                            <h5 class="text-center">Multiple Booking For Function Rooms</h5>
                            <form id="multiBookForm">
                                <div id="multiBookContainer" class="mb-3">
                                    <?php 
                                    $type_id = isset($_GET['id']) ? $_GET['id'] : null;
                                    $query = $type_id ?
                                        "SELECT * FROM `rooms` WHERE `type_id`=? AND `status`=? AND `removed`=? ORDER BY `id` DESC" :
                                        "SELECT * FROM `rooms` WHERE `status`=? AND `removed`=? ORDER BY `id` DESC";
                                    $params = $type_id ? [$type_id, 1, 0] : [1, 0];
                                    $types = $type_id ? 'iii' : 'ii';
                                    
                                    $room_res = select($query, $params, $types);
                                    
                                    while ($room_data = mysqli_fetch_assoc($room_res)) {
                                        if ($room_data['type_id'] == 8) { // Only for function rooms
                                            echo "<div class='form-check'>
                                                    <input class='form-check-input room-checkbox' type='checkbox' name='rooms[]' value='$room_data[id]' id='room_$room_data[id]' data-quantity='$room_data[quantity]'>
                                                    <label class='form-check-label' for='room_$room_data[id]'>$room_data[name]</label>
                                                </div>";
                                        }
                                    }
                                    
                                    ?>
                                </div>
                                <button id="multiBookBtn" type="button" class="btn btn-primary w-100" disabled>Book Selected Rooms</button>
                            </form>
                        </div>
                        </div>
                    </nav>

                </div>
            </nav>
</div>


<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkboxes = document.querySelectorAll(".room-checkbox");
    const bookBtn = document.getElementById("multiBookBtn");
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener("change", function() {
            bookBtn.disabled = !document.querySelector(".room-checkbox:checked");
        });
    });
    
    bookBtn.addEventListener("click", function() {
        let selectedRooms = [];
        let selectedRoomNames = [];
        let totalQuantity = 0;

        document.querySelectorAll(".room-checkbox:checked").forEach(cb => {
            let roomId = cb.value;
            let roomName = cb.nextElementSibling.textContent.trim();
            let roomQuantity = parseInt(cb.getAttribute("data-quantity")) || 0; // Kunin ang quantity

            selectedRooms.push(roomId);
            selectedRoomNames.push(roomName);
            totalQuantity += roomQuantity;
        });

        if (selectedRooms.length > 0) {
            window.location.href = `function_room.php?ids=${selectedRooms.join(',')}&names=${encodeURIComponent(selectedRoomNames.join(', '))}&quantity=${totalQuantity}`;
        }
    });
});

</script>






<style>
   #event-message {
    margin-top: 10px;
    font-size: 1em;
    color: #FF6347;
    font-weight: bold;
    white-space: normal;  /* Allow text to break onto multiple lines */
    overflow: hidden;
    text-overflow: ellipsis;
    padding: 0 10px;
    word-wrap: break-word;  /* Ensure long words break to avoid overflow */
}

/* Media query for tablets and smaller screens */
@media (max-width: 768px) {
    #event-message {
        font-size: 0.9em;  /* Adjust font size for smaller screens */
        padding: 0 8px;    /* Reduce padding to fit better */
    }
}

/* Media query for mobile screens */
@media (max-width: 576px) {
    #event-message {
        font-size: 0.8em;  /* Further reduce font size on very small screens */
        padding: 0 5px;    /* Further reduce padding */
    }
}


</style>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- for calendar -->
<script>
function updateCalendar() {
    const now = new Date();

    const dayNames = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
    const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

    document.getElementById("day").textContent = dayNames[now.getDay()];
    document.getElementById("date").textContent = now.getDate();
    document.getElementById("month-year").textContent = `${monthNames[now.getMonth()]} ${now.getFullYear()}`;
}

function fetchEvents() {
    $.ajax({
        url: 'ajax/get-approved-events.php', // Path to your PHP file
        method: 'GET',
        dataType: 'json',
        success: function(events) {
            const today = events[0].today; // Get today's date from the response
            let totalBookings = 0;

            if (events[0].approved_reservations) {
                totalBookings += parseInt(events[0].approved_reservations);
            }

            if (events[0].approved_room_reservations) {
                totalBookings += parseInt(events[0].approved_room_reservations);
            }

            let eventMessage = totalBookings > 0 
                ? `We currently have  ${totalBookings} bookings at our hostel! Don’t miss out book now! ` 
                : "No bookings today";

            $('#event-message').text(eventMessage);
        },
        error: function(err) {
            console.error('Error fetching events:', err);
            $('#event-message').text("Unable to load events.");
        }
    });
}

// Initialize calendar and fetch events on page load
$(document).ready(function() {
    updateCalendar();
    fetchEvents();

    // Optional: Refresh the calendar and events every minute
    setInterval(() => {
        updateCalendar();
        fetchEvents();
    }, 60000);
});

</script>









        
<!-- roooms card  -->

            <div class="col-lg-9 col-md-12 px-4 shadow-none">
        <!-- script for showing a data in card about roomn  -->
                <div id="roomContainer">
                        <?php 
                        $type_id = isset($_GET['id']) ? $_GET['id'] : null;
                        $room_limit = 3;
                        
                        // Query to fetch initial rooms
                        $query = $type_id ?
                            "SELECT * FROM `rooms` WHERE `type_id`=? AND `status`=? AND `removed`=? ORDER BY `id` DESC LIMIT ?" :
                            "SELECT * FROM `rooms` WHERE `status`=? AND `removed`=? ORDER BY `id` DESC LIMIT ?";
                        $params = $type_id ? [$type_id, 1, 0, $room_limit] : [1, 0, $room_limit];
                        $types = $type_id ? 'iiii' : 'iii';
                        
                        $room_res = select($query, $params, $types);
                        $room_count = mysqli_num_rows($room_res);

                        //condtion for rooms if available 

                    if ($room_count === 0) {
                            echo '
                                <div class="row g-0 p-3 align-items-center text-center mt-5" style="background-color: #f8d7da; border-radius: 0.5rem; padding: 20px;">
                                    <i class="bi bi-emoji-frown" style="font-size: 3rem; color: #dc3545;"></i>
                                    <h2 class="mt-3">No Rooms Available</h2>
                                </div>
                                ';
                    } else 
                    
                    {
                        while ($room_data = mysqli_fetch_assoc($room_res)) {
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

                            // Get thumbnail of image
                            $room_thumb = ROOMS_IMG_PATH . "thumbnail.jpg";
                            $thumb_q = mysqli_query($con, "SELECT * FROM `room_image` WHERE `room_id`='$room_data[id]' AND `thumb`='1'");

                            if (mysqli_num_rows($thumb_q) > 0) {
                                $thumb_res = mysqli_fetch_assoc($thumb_q);
                                $room_thumb = ROOMS_IMG_PATH . $thumb_res['image'];
                            }

                            // Check user type from session
                            $price_display = '';
                            if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external') {
                                // Show the price for external users only
                                $price_display = "<h6 class='mb-4'>₱$room_data[price] per Day/Night</h6>";
                            }

                            // Print room card
                            $book_btn = "";
                            if (!$settings_r['shutdown']) {
                                $login = 0;
                                if (isset($_SESSION['login']) && $_SESSION['login'] == true) {
                                    $login = 1;

                                    // Check if the user has liabilities
                                    $user_id = $_SESSION['uId']; // Assuming user ID is stored in the session
                                    $liabilities_query = "SELECT COUNT(*) AS total_liabilities FROM liabilities WHERE user_id = $user_id";
                                    $result = $con->query($liabilities_query); // Assuming $conn is your database connection
                                    $liabilities = $result->fetch_assoc();

                                    if ($liabilities['total_liabilities'] > 0) {
                                        // User has liabilities
                                        $book_btn = "<button class='btn btn-sm w-100 text-white custom-bg shadow-none mb-2' disabled>You have liabilities</button>";
                                    } else {
                                        // User does not have liabilities
                                        $book_btn = "<button onclick='checkLoginToBook($login, $room_data[id], $room_data[type_id], \"$room_data[name]\",$room_data[quantity])' class='btn btn-sm w-100 text-white custom-bg shadow-none mb-2'>Book Now</button>";
                                    }
                                } else {
                                    // User is not logged in
                                    $book_btn = "<button onclick='checkLoginToBook($login, $room_data[id], $room_data[type_id], \"$room_data[name]\",$room_data[quantity])' class='btn btn-sm w-100 text-white custom-bg shadow-none mb-2'>Book Now</button>";
                                }
                            }

                            echo <<<data
    <div class="card mb-4 border-0 shadow-none">
        <div class="row g-0 p-3 align-items-center">
            <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                <img src="$room_thumb" class="img-fluid rounded">
            </div>
            <div class="col-md-5 px-lg-3 px-md-3 px-0">
                <h5 class="mb-3">$room_data[name]</h5>
data;

// Hide features and facilities for Function Rooms (ID: 8)
if ($room_data['type_id'] != 8) {
    echo <<<data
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

echo <<<data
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
                    }    
                        ?>
                
                </div>

                
                 <!-- Fetch the total number of rooms for checking if more rooms are available -->
                <?php
                        $total_query = $type_id ? 
                            "SELECT COUNT(*) as total FROM `rooms` WHERE `type_id`=? AND `status`=? AND `removed`=?" : 
                            "SELECT COUNT(*) as total FROM `rooms` WHERE `status`=? AND `removed`=?";
                        $total_params = $type_id ? [$type_id, 1, 0] : [1, 0];
                        $total_res = select($total_query, $total_params, $type_id ? 'iii' : 'ii');
                        $total_row = mysqli_fetch_assoc($total_res);
                        $total_rooms = $total_row['total'];

                        if ($total_rooms > $room_limit) {
                            echo '<div class="d-flex justify-content-center mt-4">
                                    <button id="seeMoreBtn" class="btn-outline-dark shadow-none">See More Rooms</button>
                                </div>';
                        }
                ?>

                

            </div>
       </div>
 </div>

 

    <?php require('inc/footer.php');?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const seeMoreBtn = document.getElementById('seeMoreBtn');
            let offset = 3;
            let displayedRoomIds = [];

            if (seeMoreBtn) {
                seeMoreBtn.addEventListener('click', function() {
                    const typeId = '<?php echo $type_id; ?>';
                    const xhr = new XMLHttpRequest();
                    xhr.open("POST", "ajax/load_rooms.php", true);
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === 4 && xhr.status === 200) {
                            const roomContainer = document.getElementById('roomContainer');
                            const response = xhr.responseText.trim();
                            
                            if (response === '') {
                                seeMoreBtn.style.display = 'none';
                            } else {
                                roomContainer.innerHTML += response;
                                const newRoomIds = JSON.parse(xhr.getResponseHeader('Displayed-Room-Ids'));
                                displayedRoomIds = displayedRoomIds.concat(newRoomIds);
                                offset += 3;
                            }
                        }
                    };

                    xhr.send(`id=${typeId}&offset=${offset}&displayedIds=` + encodeURIComponent(JSON.stringify(displayedRoomIds)));
                });
            }
        });

    </script>


  
    </body>
</html>
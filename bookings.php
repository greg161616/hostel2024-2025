<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible " content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php require('inc/link.php'); ?>
  <title> <?php echo $settings_r['site_title'] ?> Banquet</title>

  <style>
/* Elegant Table Styling */
.table-container {
    max-height: 700px;
    overflow-y: auto;
    position: relative;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin: 20px 0;
    background: #fff;
}

.table {
    margin-bottom: 0;
    background: #fff;
}

.table-header {
    position: sticky;
    top: 0;
    background: linear-gradient(45deg, #dc3545, #c82333);
    color: white;
    z-index: 1000;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table-header th {
    padding: 15px;
    border: none;
    text-align: center;
    font-size: 0.9rem;
}

.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.table td {
    padding: 12px;
    vertical-align: middle;
    border-bottom: 1px solid #dee2e6;
    color: #495057;
    font-size: 0.9rem;
}

/* Status Colors */
.text-success {
    color: #28a745 !important;
    font-weight: 600;
}

.text-danger {
    color: #dc3545 !important;
    font-weight: 600;
}

.text-warning {
    color: #ffc107 !important;
    font-weight: 600;
}

.text-muted {
    color: #6c757d !important;
    font-weight: 600;
}

/* Dropdown Button Styling */
.dropdown-toggle {
    padding: 6px 12px;
    font-size: 0.875rem;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.dropdown-menu {
    border: none;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    border-radius: 4px;
}

.dropdown-item {
    padding: 8px 16px;
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background-color: #f8f9fa;
}

/* Filter Container Styling */
.filter-container {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
}

.filter-container input,
.filter-container select {
    border: 1px solid #ced4da;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.filter-container input:focus,
.filter-container select:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    outline: none;
}

/* Attachment Section Styling */
.attachment-form {
    margin-top: 10px;
}

.attachment-name {
    font-size: 0.875rem;
    color: #495057;
    margin-right: 10px;
}

.btn-sm {
    padding: 4px 8px;
    font-size: 0.875rem;
}

/* Scrollbar Styling */
.table-container::-webkit-scrollbar {
    width: 8px;
}

.table-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-container::-webkit-scrollbar-thumb {
    background: #dc3545;
    border-radius: 4px;
}

.table-container::-webkit-scrollbar-thumb:hover {
    background: #c82333;
}

/* Responsive Design */
@media (max-width: 768px) {
    .filter-container {
        flex-direction: column;
        gap: 10px;
    }
    
    .filter-container > div {
        width: 100%;
    }
    
    .table-container {
        margin: 10px 0;
    }
}



.table-container {
    max-height: 700px; /* Pwede mong baguhin ang value depende sa kailangan mo */
    overflow-y: auto;
}

.table-container table {
    width: 100%;
    border-collapse: collapse;
}

.dropdown {
    position: static !important;
}


  </style>

</head>


    <?php
    // Include your database connection
    $user_id = $_SESSION['uId']; // Get the user ID from the session

    // Fetch room reservations based on the user's email
    $sql_room_reservation = "SELECT * FROM room_reservation WHERE email = (SELECT email FROM user_reg WHERE id = ?) AND deleted = 0";
    $stmt_room_reservation = $con->prepare($sql_room_reservation);
    $stmt_room_reservation->bind_param('i', $user_id); // 'i' denotes integer type
    $stmt_room_reservation->execute();
    $result_room_reservation = $stmt_room_reservation->get_result();
    $room_reservations = $result_room_reservation->fetch_all(MYSQLI_ASSOC);

    // Fetch function room reservations based on the user's email
    $sql_function_reservation = "SELECT * FROM reservations WHERE email = (SELECT email FROM user_reg WHERE id = ?) AND deleted = 0";
    $stmt_function_reservation = $con->prepare($sql_function_reservation);
    $stmt_function_reservation->bind_param('i', $user_id); // 'i' denotes integer type
    $stmt_function_reservation->execute();
    $result_function_reservation = $stmt_function_reservation->get_result();
    $function_reservations = $result_function_reservation->fetch_all(MYSQLI_ASSOC);
    ?>


    <?php

    // Fetching the other guests from the room_guests table for the given reservation ID
    $guestQuery = "SELECT * FROM room_guests WHERE reservation_id = ?";
    $stmt = $con->prepare($guestQuery);
    $stmt->bind_param("i", $reservation['id']);
    $stmt->execute();
    $guestsResult = $stmt->get_result();
    $otherGuests = [];

    while ($guest = $guestsResult->fetch_assoc()) {
        $otherGuests[] = $guest;  // Store each guest's data
    }

    ?>


<body class="bg-light">

  <?php require('inc/header.php'); ?>


  <!-- booking card -->

  <div class="my-5 px-4">
  <h2 class="fw-bold h-font text-center">BOOKING HISTORY</h2>
  <br>

  <style>
    .filter-container {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0px 4px 6px rgba(215, 6, 6, 0.1);
    }

    .filter-container input,
    .filter-container select {
        border-radius: 8px;
        padding: 5px;
        border: 1px solid #ced4da;
        transition: all 0.3s ease-in-out;
    }

    .filter-container input:focus,
    .filter-container select:focus {
        border-color:rgb(207, 14, 14);
        box-shadow: 0px 0px 8px rgba(243, 3, 15, 0.3);
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-md-12 filter-container d-flex justify-content-between align-items-center">
            <!-- Search Filter (Left Side) -->
            <div class="w-50">
                <input type="text" id="searchFilter" class="form-control" placeholder="🔍 Search Booking No...">
            </div>

            <!-- Status Filter (Right Side) -->
            <div class="w-25">
                <select id="statusFilter" class="form-control">
                    <option value="">All Status</option>
                    <option value="Approved">✅ Approved</option>
                    <option value="Pending">⏳ Pending</option>
                    <option value="Canceled">❌ Canceled</option>
                </select>
            </div>
            
        </div>
    </div>
</div>




<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchFilter");
    const statusInput = document.getElementById("statusFilter");
    const tableRows = document.querySelectorAll(".table-body tr");

    function filterTable() {
        const searchText = searchInput.value.toLowerCase();
        const selectedStatus = statusInput.value.toLowerCase();

        tableRows.forEach(row => {
            const bookingNo = row.children[0].textContent.toLowerCase();
            const roomType = row.children[1].textContent.toLowerCase();
            const status = row.children[4].textContent.toLowerCase();

            const matchesSearch = searchText === "" || bookingNo.includes(searchText) || roomType.includes(searchText);
            const matchesStatus = selectedStatus === "" || status.includes(selectedStatus);

            row.style.display = (matchesSearch && matchesStatus) ? "" : "none";
        });
    }

    searchInput.addEventListener("input", filterTable);
    statusInput.addEventListener("change", filterTable);
});
</script>




  <div class="container">
    <div class="row">
        <?php 
        $hasReservations = false;
        ?>
        <div class="table-container">
            <table class="table table-bordered shadow mt-3">
                <thead class="bg-danger text-white table-header">
                    <tr class="text-center">
                        <th class="text-center py-3">Booking No</th>
                        <th class="text-center py-3">Room Type</th>
                        <th class="text-center py-3">Arrival and Departure Date</th>
                        <th class="text-center py-3">Check-In / Check-Out Time</th>
                        <th class="text-center py-3">Status</th>
                        <?php if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external'): ?>
                            <th class="text-center py-3">Payment Status</th>
                        <?php endif; ?>
                        <th class="text-center py-3">Actions</th>
                        <?php if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external'): ?>
                        <th class="text-center py-5">Attachment</th>
                        <?php endif; ?>

                    </tr>
                </thead>


            <tbody class="table-body">
                <?php foreach ($room_reservations as $reservation): ?>
                    <?php 
                    $hasReservations = true;
                     $otherGuestsJson = htmlspecialchars(json_encode($otherGuests));  // Encode other guests data as JSON

                    $statusClass = ($reservation['status'] == 'Approved') ? 'text-success' : (($reservation['status'] == 'Denied') ? 'text-danger' : (($reservation['status'] == 'Canceled') ? 'text-muted' : ''));
                    $paymentStatusClass = ($reservation['payment_status'] == 'PAID') ? 'text-success' : (($reservation['payment_status'] == 'UNPAID') ? 'text-black' : '');


                    
                    ?>
                        <tr 
                        
                        data-id="<?= htmlspecialchars($reservation['id']) ?>" 
                        data-principal-guest-name="<?= htmlspecialchars($reservation['principal_guest_name']) ?>"
                        data-dob="<?= htmlspecialchars($reservation['dob']) ?>"
                        data-address="<?= htmlspecialchars($reservation['address']) ?>"
                        data-contact="<?= htmlspecialchars($reservation['contact']) ?>"
                        data-room-type="<?= htmlspecialchars($reservation['room_type']) ?>"
                        data-status="<?= htmlspecialchars($reservation['status']) ?>"
                        data-email="<?= htmlspecialchars($reservation['email']) ?>"
                        data-arrival-date="<?= htmlspecialchars($reservation['arrival_date']) ?>"
                        data-departure-date="<?= htmlspecialchars($reservation['departure_date']) ?>"
                        data-checkin-time="<?= htmlspecialchars($reservation['checkin_time']) ?>"
                        data-checkout-time="<?= htmlspecialchars($reservation['checkout_time']) ?>"
                        data-remarks="<?= htmlspecialchars($reservation['remarks']) ?>"
                        data-signature="<?= htmlspecialchars($reservation['signature']) ?>"
                        data-other-guests='<?= $otherGuestsJson ?>'
                        >
                       
                        <td><?= htmlspecialchars($reservation['booking_no']) ?></td>
                        <td>Guest Room: <?= htmlspecialchars($reservation['room_type']) ?></td>

                        <td>
                            <?php
                            date_default_timezone_set('Asia/Manila'); // Ensure correct timezone

                            $arrivalDate = strtotime($reservation['arrival_date']);
                            $departureDate = strtotime($reservation['departure_date']);
                            $currentDate = strtotime(date('Y-m-d')); // Removes time component

                            $daysToArrival = ($arrivalDate - $currentDate) / 86400; // Days until arrival
                            $daysToDeparture = ($departureDate - $currentDate) / 86400; // Days until departure
                            $daysSinceDeparture = ($currentDate - $departureDate) / 86400; // Days since departure

                            if ($daysToArrival > 0) {
                                // Future reservation
                                if ($daysToArrival == 1) {
                                    $statusMessage = "Reservation starts tomorrow";
                                } else {
                                    $statusMessage = "Reservation starts in $daysToArrival days";
                                }
                            } elseif ($daysToArrival == 0) {
                                // Starts today
                                $statusMessage = "Reservation starts today";
                            } elseif ($daysToDeparture > 0) {
                                // Ongoing reservation
                                if ($daysToDeparture == 1) {
                                    $statusMessage = "Ongoing reservation, ends tomorrow";
                                } else {
                                    $statusMessage = "Ongoing reservation, ends in $daysToDeparture days";
                                }
                            } else {
                                // Past reservation
                                if ($daysSinceDeparture == 1) {
                                    $statusMessage = "Reservation ended yesterday";
                                } elseif ($daysSinceDeparture < 30) {
                                    $statusMessage = "Reservation ended $daysSinceDeparture days ago";
                                } elseif ($daysSinceDeparture < 365) {
                                    $monthsElapsed = floor($daysSinceDeparture / 30);
                                    $statusMessage = "Reservation ended $monthsElapsed months ago";
                                } else {
                                    $yearsElapsed = floor($daysSinceDeparture / 365);
                                    $statusMessage = "Reservation ended $yearsElapsed years ago";
                                }
                            }
                            ?>

                            <?= date("F j, Y", $arrivalDate) ?> - <?= date("F j, Y", $departureDate) ?>
                            <br>
                            <small class="text-muted"><?= $statusMessage ?></small>
                        </td>
                        
                        <td><?= date("g:i A", strtotime($reservation['checkin_time'])) ?>-<?= date("g:i A", strtotime($reservation['checkout_time'])) ?></td>
                        <td class="<?= $statusClass ?>"> <?= htmlspecialchars($reservation['status']) ?></td>
                        <?php if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external'): ?>
                            <td class="<?= $paymentStatusClass ?>"> <?= htmlspecialchars($reservation['payment_status']) ?></td>
                        <?php endif; ?>
                        
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-danger btn-sm dropdown-toggle" type="button" id="actionsDropdown<?= $reservation['id'] ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $reservation['id'] ?>">
                                <li>
                                <?php if (!in_array($reservation['status'], ['Approved', 'Canceled', 'Denied'])): ?>
                                        <a class="dropdown-item text-info" href="javascript:void(0);" onclick="openEditModal(<?= $reservation['id'] ?>)">Edit</a>
                                    <?php endif; ?>
                                </li>

                                <li><a class="dropdown-item text-info" href="javascript:void(0);" onclick="openReservationModal(<?= $reservation['id'] ?>)">Review</a></li>

                                <?php 
                                    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external') {
                                        if (!in_array($reservation['status'], [ 'Canceled', 'Denied'])) { 
                                    ?>
                                            <li>
                                                <a class="dropdown-item text-danger" href="javascript:void(0);" 
                                                onclick="showGuestModal('<?= htmlspecialchars($reservation['booking_no']) ?>')">
                                                    Print Receipt
                                                </a>
                                            </li>
                                    <?php 
                                        }
                                    } 
                                    ?>


                                <?php 
                                    $currentDateTime = date('Y-m-d H:i:s'); 
                                    $departureDateTime = $reservation['departure_date'] . ' ' . $reservation['checkout_time'];
                                ?>

                                <!-- Rate & Review button will only appear if status is Approved and the event has ended -->
                                <?php if ($reservation['status'] == 'Approved' && strtotime($currentDateTime) > strtotime($departureDateTime)): ?>
                                    <li><a class="dropdown-item text-primary" href="javascript:void(0);" onclick="rateAndReview(<?= $reservation['id'] ?>)">Rate & Review</a></li>
                                <?php endif; ?>

                                <!-- Cancel Booking will not appear if status is Approved, Canceled, or Denied -->
                                <?php if (!in_array($reservation['status'], ['Approved', 'Canceled', 'Denied'])): ?>
                                    <li>
                                        <a class="dropdown-item text-warning" href="javascript:void(0);" 
                                        onclick="cancelBooking(<?= $reservation['id'] ?>, 'room_reservation')">
                                            Cancel Booking
                                        </a>
                                    </li>
                                <?php endif; ?>


                                <?php if ($reservation['status'] == 'Canceled' || $reservation['status'] == 'Denied' || 
                                     ($reservation['status'] == 'Approved' && strtotime($currentDateTime) > strtotime($departureDateTime))): ?>
                                    <li><a class="dropdown-item text-danger" href="javascript:void(0);" onclick="showDeleteModal(<?= $reservation['id'] ?>)">Archive</a></li>
                                <?php endif; ?>

                                </ul>
                            </div>
                        </td>


                        <?php if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external'): ?>
                            <td>
                                <?php
                                date_default_timezone_set('Asia/Manila'); // Ensure correct timezone

                                $currentDate = strtotime(date('Y-m-d')); // Current date
                                $departureDate = strtotime($reservation['departure_date']); // Departure date
                                $isPastDeparture = $currentDate > $departureDate;
                                $isPaid = ($reservation['payment_status'] === 'PAID'); // Check if the status is 'Paid'

                                if ($reservation['status'] === 'Approved' || $isPaid): ?>
                                    <?php if (!empty($reservation['attachment'])): ?>
                                        <span class="attachment-name"><?= htmlspecialchars($reservation['attachment']) ?></span>

                                        <?php if ($isPaid): ?>
                                            <p class="text-success"><strong>Your payment has been received.</strong></p>
                                        <?php elseif (!$isPastDeparture): ?>
                                            <button type="button" class="btn btn-warning btn-sm edit-attachment-btn">Edit</button>

                                            <!-- Hidden form for editing -->
                                            <form class="upload-form attachment-form" enctype="multipart/form-data" style="display: none;">
                                                <input type="hidden" name="booking_no" value="<?= htmlspecialchars($reservation['booking_no']) ?>">
                                                <input type="file" name="attachment" required>
                                                <button type="submit" class="btn btn-success btn-sm">Save</button>
                                            </form>
                                        <?php else: ?>
                                            <p class="text-danger"><strong>Your reservation has ended. Editing is no longer allowed.</strong></p>
                                        <?php endif; ?>

                                    <?php else: ?>
                                        <?php if ($isPaid): ?>
                                            <p class="text-success"><strong>Your payment has been received. You may proceed on your selected date.</strong></p>
                                        <?php elseif (!$isPastDeparture): ?>
                                            <form class="upload-form" enctype="multipart/form-data">
                                                <input type="hidden" name="booking_no" value="<?= htmlspecialchars($reservation['booking_no']) ?>">
                                                <input type="file" name="attachment" required>
                                                <button type="submit" class="btn btn-danger btn-sm">Upload</button>
                                            </form>
                                        <?php else: ?>
                                            <p class="text-danger"><strong>Your reservation has ended. Uploading is no longer allowed.</strong></p>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                <?php elseif ($reservation['status'] === 'Canceled'): ?>
                                    <p class="text-muted"><strong>Your booking has been canceled. Uploading a receipt is not required.</strong></p>

                                <?php else: ?>
                                    <p class="text-muted"><strong>Please wait for the approval of your booking before uploading your receipt.</strong></p>

                                    <?php if ($isPastDeparture): ?>
                                        <p class="text-danger"><strong>Your reservation has ended. Uploading is no longer allowed.</strong></p>
                                    <?php endif; ?>

                                <?php endif; ?>
                            </td>
                        <?php endif; ?>










                    </tr>
                <?php endforeach; ?>
                
                <?php foreach ($function_reservations as $reservation): ?>
                    <?php 
                    $hasReservations = true;
                    $statusClass = ($reservation['status'] == 'Approved') ? 'text-success' : (($reservation['status'] == 'Denied') ? 'text-danger' : (($reservation['status'] == 'Canceled') ? 'text-muted' : ''));
                    $paymentStatusClass = ($reservation['payment_status'] == 'PAID') ? 'text-success' : (($reservation['payment_status'] == 'UNPAID') ? 'text-black' : '');
                    ?>
                    <tr 
                    data-id="<?= htmlspecialchars($reservation['id']) ?>"
                        data-function-no="<?= htmlspecialchars($reservation['function_no']) ?>"
                        data-date="<?= htmlspecialchars($reservation['date']) ?>"
                        data-full-name="<?= htmlspecialchars($reservation['full_name']) ?>"
                        data-department="<?= htmlspecialchars($reservation['department']) ?>"
                        data-contact="<?= htmlspecialchars($reservation['contact']) ?>"
                        data-room-type="<?= htmlspecialchars($reservation['room_type']) ?>"
                        data-status="<?= htmlspecialchars($reservation['status']) ?>"
                        data-purpose="<?= htmlspecialchars($reservation['purpose']) ?>"
                        data-email="<?= htmlspecialchars($reservation['email']) ?>"
                        data-event-name="<?= htmlspecialchars($reservation['event_name']) ?>"
                        data-doe="<?= htmlspecialchars($reservation['doe']) ?>"
                        data-toe="<?= htmlspecialchars($reservation['toe']) ?>"
                        data-end_of_event="<?= htmlspecialchars($reservation['end_of_event']) ?>"
                        data-nop="<?= htmlspecialchars($reservation['nop']) ?>"
                        data-vsetup="<?= htmlspecialchars($reservation['vsetup']) ?>"
                        data-remarks="<?= htmlspecialchars($reservation['remarks']) ?>"
                        data-miscellaneous="<?= htmlspecialchars($reservation['miscellaneous']) ?>"
                        data-banquet-type="<?= htmlspecialchars($reservation['banquet_type']) ?>"
                        >
             
                        <td><?= htmlspecialchars($reservation['booking_no']) ?></td>
                        <td>Function Room: <?= htmlspecialchars($reservation['room_type']) ?></td>

                        
                        <td>
                            <?php
                            date_default_timezone_set('Asia/Manila'); // Ensure correct timezone

                            $eventDate = strtotime($reservation['doe']); // Event date
                            $currentDate = strtotime(date('Y-m-d')); // Today's date (removes time)

                            $diffToEvent = ($eventDate - $currentDate) / 86400; // Days until event
                            $diffSinceEvent = ($currentDate - $eventDate) / 86400; // Days since event

                            if ($diffToEvent > 0) {
                                // Future Event
                                if ($diffToEvent == 1) {
                                    $statusMessage = "Event starts tomorrow";
                                } else {
                                    $statusMessage = "Event starts in $diffToEvent days";
                                }
                            } elseif ($diffToEvent == 0) {
                                // Event is happening today
                                $statusMessage = "Event starts today";
                            } else {
                                // Past Event - Counting how long ago it ended
                                $daysElapsed = abs($diffToEvent);
                                $monthsElapsed = floor($daysElapsed / 30);
                                $yearsElapsed = floor($daysElapsed / 365);

                                if ($daysElapsed == 1) {
                                    $statusMessage = "Event ended yesterday";
                                } elseif ($daysElapsed < 30) {
                                    $statusMessage = "Event ended $daysElapsed days ago";
                                } elseif ($monthsElapsed < 12) {
                                    $statusMessage = "Event ended $monthsElapsed months ago";
                                } else {
                                    $statusMessage = "Event ended $yearsElapsed years ago";
                                }
                            }
                            ?>

                            <?= date("F j, Y", $eventDate) ?>
                            <br>
                            <small class="text-muted"><?= $statusMessage ?></small>
                        </td>

                        <td><?= date("g:i A", strtotime($reservation['toe'])) ?>-<?= date("g:i A", strtotime($reservation['end_of_event'])) ?></td>
                        <td class="<?= $statusClass ?>"> <?= htmlspecialchars($reservation['status']) ?></td>
                        <?php if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external'): ?>
                            <td class="<?= $paymentStatusClass ?>"> <?= htmlspecialchars($reservation['payment_status']) ?></td>
                        <?php endif; ?>

                        <td>
                            <div class="dropdown">
                                <button class="btn btn-danger btn-sm dropdown-toggle" type="button" id="actionsDropdown<?= $reservation['id'] ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $reservation['id'] ?>">
                                <li>
                                <?php if (!in_array($reservation['status'], ['Approved', 'Canceled', 'Denied'])): ?>
                                        <a class="dropdown-item text-info" href="javascript:void(0);" onclick="openEditFunctionModal(<?= $reservation['id'] ?>)">Edit</a>
                                    <?php endif; ?>
                                </li>

                                <li><a class="dropdown-item text-info" href="javascript:void(0);" onclick="openFunctionModal(<?= $reservation['id'] ?>)">Review</a></li>


                                <?php 
                                    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external') {
                                        if (!in_array($reservation['status'], [ 'Canceled', 'Denied'])) { 
                                    ?>
                                <li><a class="dropdown-item text-danger" href="javascript:void(0);" onclick="showFunctionModal('<?= htmlspecialchars($reservation['booking_no']) ?>')">
                                    Print Receipt</a></li>
                                <?php 
                                        }
                                    } 
                                    ?>

                                <?php 
                                    $currentDateTime = date('Y-m-d H:i:s'); 
                                    $endOfEventDateTime = $reservation['doe'] . ' ' . $reservation['end_of_event']; 
                                ?>

                                <!-- Rate & Review button will only appear if status is Approved and the event has ended -->
                                <?php if ($reservation['status'] == 'Approved' && strtotime($currentDateTime) > strtotime($endOfEventDateTime)): ?>
                                    <li><a class="dropdown-item text-primary" href="javascript:void(0);" onclick="rateAndReview(<?= $reservation['id'] ?>)">Rate & Review</a></li>
                                <?php endif; ?>

                                <!-- Cancel Booking will not appear if status is Approved -->
                                <?php if (!in_array($reservation['status'], ['Approved', 'Canceled', 'Denied'])): ?>
                                    <li><a class="dropdown-item text-warning" href="javascript:void(0);" onclick="cancelBooking(<?= $reservation['id'] ?>, 'reservations')">Cancel Booking</a></li>
                                <?php endif; ?>


                    <?php if ($reservation['status'] == 'Canceled' || $reservation['status'] == 'Denied' || 
                            ($reservation['status'] == 'Approved' && strtotime($currentDateTime) > strtotime($endOfEventDateTime))): ?>
                                    <li><a class="dropdown-item text-danger" href="javascript:void(0);" onclick="showFunctionDeleteModal(<?= $reservation['id'] ?>)">Archive</a></li>
                                <?php endif; ?>

                                </ul>
                            </div>
                        </td>


                        <?php if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external'): ?>
                            <td>
                                <?php
                                date_default_timezone_set('Asia/Manila'); // Ensure correct timezone

                                $currentDate = strtotime(date('Y-m-d')); // Current date
                                $eventDate = strtotime($reservation['doe']); // Event date
                                $isPastEvent = $currentDate > $eventDate;
                                $isPaid = ($reservation['payment_status'] === 'PAID'); // Check if the status is 'Paid'

                                if ($reservation['status'] === 'Approved' || $isPaid): ?>
                                    <?php if (!empty($reservation['attachment'])): ?>
                                        <span class="attachment-name"><?= htmlspecialchars($reservation['attachment']) ?></span>

                                        <?php if ($isPaid): ?>
                                            <p class="text-success"><strong>Your payment has been received.</strong></p>
                                        <?php elseif (!$isPastEvent): ?>
                                            <button type="button" class="btn btn-warning btn-sm edit-attachment-btn">Edit</button>

                                            <!-- Hidden form for editing -->
                                            <form class="upload-form attachment-form" enctype="multipart/form-data" style="display: none;">
                                                <input type="hidden" name="booking_no" value="<?= htmlspecialchars($reservation['booking_no']) ?>">
                                                <input type="file" name="attachment" required>
                                                <button type="submit" class="btn btn-success btn-sm">Save</button>
                                            </form>
                                        <?php else: ?>
                                            <p class="text-danger"><strong>Your reservation date has ended. No further edits allowed.</strong></p>
                                        <?php endif; ?>

                                    <?php else: ?>
                                        <?php if ($isPaid): ?>
                                            <p class="text-success"><strong>Your payment has been received. You may proceed on your selected date.</strong></p>
                                        <?php elseif (!$isPastEvent): ?>
                                            <form class="upload-form" enctype="multipart/form-data">
                                                <input type="hidden" name="booking_no" value="<?= htmlspecialchars($reservation['booking_no']) ?>">
                                                <input type="file" name="attachment" required>
                                                <button type="submit" class="btn btn-danger btn-sm">Upload</button>
                                            </form>
                                        <?php else: ?>
                                            <p class="text-danger"><strong>Your reservation date has ended. Uploading is no longer allowed.</strong></p>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                <?php elseif ($reservation['status'] === 'Canceled'): ?>
                                    <p class="text-muted"><strong>Your booking has been canceled. Uploading a receipt is not required.</strong></p>

                                <?php else: ?>
                                    <p class="text-muted"><strong>Please wait for the approval of your booking before uploading your receipt.</strong></p>

                                    <?php if ($isPastEvent): ?>
                                        <p class="text-danger"><strong>Your reservation date has ended. Uploading is no longer allowed.</strong></p>
                                    <?php endif; ?>

                                <?php endif; ?>
                            </td>
                        <?php endif; ?>








                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
        <?php if (!$hasReservations): ?>
            <p class="text-center mt-3">No reservations found.</p>
        <?php endif; ?>
    </div>
</div>
</div>


<!-- upload attachment -->
<script>
document.querySelectorAll(".upload-form, .image-upload-form").forEach(form => {
    form.addEventListener("submit", function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        
        fetch("upload_attachment.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            alert("success",data);
            location.reload(); 
        })
        .catch(error => console.error("Error:", error));
    });
});
</script>


<!-- edit attachment -->
<script>

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".edit-attachment-btn").forEach(button => {
        button.addEventListener("click", function () {
            let row = this.closest("tr");
            let attachmentForm = row.querySelector(".attachment-form");

            if ( attachmentForm) {
                this.style.display = "none"; // Hide Edit button
                attachmentForm.style.display = "block"; // Show form
            }
        });
    });
});

    document.addEventListener("DOMContentLoaded", function () {
    let editBtn = document.getElementById("editAttachmentBtn");
    let form = document.getElementById("attachmentForm");

    if (editBtn) {
        editBtn.addEventListener("click", function () {
            editBtn.style.display = "none"; // Hide Edit button
            form.style.display = "block"; // Show form
        });
    }

    document.querySelectorAll(".upload-form").forEach(form => {
        form.addEventListener("submit", function (event) {
            event.preventDefault();
            let formData = new FormData(this);

            fetch('update_attachment.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert('success',data);
                location.reload();
            })
            .catch(error => console.error('Error:', error));
        });
    });
});

</script>


<!-- get data for edit  -->
<script>
function openEditModal(reservationId) {
    console.log("Opening modal for ID:", reservationId); // Debug log

    $.ajax({
        url: "get_room_reservation.php",
        type: "POST",
        data: { id: reservationId },
        dataType: "json",
        success: function(response) {
            console.log("AJAX response:", response); // Debug log

            if (response.success) {
                $("#edit-id").val(response.data.id);
                $("#edit-principal-guest-name").val(response.data.principal_guest_name);
                $("#edit-dob").val(response.data.dob);
                $("#edit-email").val(response.data.email);
                $("#edit-address").val(response.data.address);
                $("#edit-contact").val(response.data.contact);
                $("#edit-arrival-date").val(response.data.arrival_date);
                $("#edit-departure-date").val(response.data.departure_date);
                $("#edit-checkin-time").val(response.data.checkin_time);
                $("#edit-checkout-time").val(response.data.checkout_time);
                $("#edit-room-type").val(response.data.room_type);
                $("#edit-remarks").val(response.data.remarks);
                // Ipakita ang modal
                $('#editModal').modal('show');

            } else {
                alert("Error: " + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX error:", xhr.responseText);
            alert('warning',"An error occurred while fetching reservation details.");
        }
    });
}





function closeModal() {
    $('#printModal').modal('hide');
    $('#editModal').modal('hide');
    $('#editFunctionModal').modal('hide');
    $('#deleteModal').modal('hide');
}


function openEditFunctionModal(reservationId) { 
    // Fetch reservation details via AJAX
    fetch(`get_function_room_reservation.php?id=${reservationId}`)
        .then(response => response.json())
        .then(data => {
            console.log("Fetched Data:", data); // Debugging

            if (!data.id) {
                alert("Error: Reservation ID not found.");
                return;
            }

            // Populate modal fields
            document.getElementById('edit-Id').value = data.id;
            document.getElementById('edit-full-name').value = data.full_name;
            document.getElementById('edit-department').value = data.department;
            document.getElementById('edit-purpose').value = data.purpose;
            document.getElementById('edit-room-types').value = data.room_type;
            document.getElementById('edit-event-name').value = data.event_name;
            document.getElementById('edit-doe').value = data.doe;
            document.getElementById('edit-toe').value = data.toe;
            document.getElementById('edit-end_of_event').value = data.end_of_event;
            document.getElementById('edit-nop').value = data.nop;
            document.getElementById('edit-vsetup').value = data.vsetup;
            document.getElementById('edit-emails').value = data.email;
            document.getElementById('edit-contacts').value = data.contact;
            document.getElementById('edit-remark').value = data.remarks;
            document.getElementById('edit-miscellaneous').value = data.miscellaneous;
            document.getElementById('edit-banquet-type').value = data.banquet_type;

            // Show the modal
            let editModal = new bootstrap.Modal(document.getElementById('editFunctionModal'));
            editModal.show();
        })
        .catch(error => console.error('Error fetching reservation data:', error));
}


</script>


<!-- delete data in datable  -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    let deleteId = null;

    window.showDeleteModal = function (id) {
        deleteId = id;
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    };

    document.getElementById("confirmDeleteBtn").addEventListener("click", function () {
        if (deleteId) {
            $.ajax({
                url: 'delete_guests_form.php',
                type: 'POST',
                data: { id: deleteId },
                success: function (response) {
                    if (response === "success") {
                        alert('success',"Booking deleted successfully.");
                        location.reload();
                    } else {
                        alert('warning',"Failed to delete booking. Please try again.");
                    }
                }
            });
        }
    });
});


document.addEventListener("DOMContentLoaded", function () {
    let functionDeleteId = null;

    window.showFunctionDeleteModal = function (id) {
        functionDeleteId = id;
        var deleteModal = new bootstrap.Modal(document.getElementById('functionDeleteModal'));
        deleteModal.show();
    };

    document.getElementById("confirmFunctionDeleteBtn").addEventListener("click", function () {
        if (functionDeleteId) {
            $.ajax({
                url: 'delete_function_reservation.php', // Update ang endpoint para specific sa function reservations
                type: 'POST',
                data: { id: functionDeleteId },
                success: function (response) {
                    if (response === "success") {
                        alert('success',"Booking deleted successfully.");
                        location.reload();
                    } else {
                        alert('warning',"Failed to delete booking. Please try again.");
                    }
                }
            });
        }
    });
});




</script>


  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Include Popper.js (for tooltips, popovers, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js"></script>

<!-- Bootstrap CSS -->
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">



       <!-- Edit Modal -->
       <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Reservation</h5>
                        <button type="button" class="close" onclick="closeModal()" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="edit-id" name="id">
                        <div class="form-group">
                            <label for="edit-principal-guest-name">Principal Guest Name:</label>
                            <input type="text" class="form-control" id="edit-principal-guest-name" name="principal-guest-name" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-dob">Date of Birth:</label>
                            <input type="date" class="form-control" id="edit-dob" name="dob" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-email">Email:</label>
                            <input type="email" class="form-control" id="edit-email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-address">Address:</label>
                            <input type="text" class="form-control" id="edit-address" name="address" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-contact">Contact Number:</label>
                            <input type="text" class="form-control" id="edit-contact" name="contact" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-arrival-date">Arrival Date:</label>
                            <input type="date" class="form-control" id="edit-arrival-date" name="arrival-date" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-departure-date">Departure Date:</label>
                            <input type="date" class="form-control" id="edit-departure-date" name="departure-date" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-checkin-time">Check-in Time:</label>
                            <input type="time" class="form-control" id="edit-checkin-time" name="checkin-time" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-checkout-time">Check-out Time:</label>
                            <input type="time" class="form-control" id="edit-checkout-time" name="checkout-time" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-room-type">Room Type:</label>
                            <input type="text" class="form-control" id="edit-room-type" name="room-type" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-remarks">Remarks:</label>
                            <textarea class="form-control" id="edit-remarks" name="remarks" rows="3"></textarea>
                        </div>
                        <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                            <button type="submit" class="btn btn-danger">Save Changes</button>
                        </div>
                    </form>

                    </div>
                </div>
            </div>
        </div>

<!-- editguest room form  -->
        <!-- jQuery at Bootstrap -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    $("#editForm").submit(function(e) {
        e.preventDefault(); // Pigilan ang default form submission

        $.ajax({
            url: "update_room_reservation.php", 
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    alert('success',"Reservation updated successfully.");
                    $('#editModal').modal('hide'); // Isara ang modal
                    location.reload(); // I-reload ang page para makita ang update
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", xhr.responseText);
                alert('warning',"An error occurred while updating the reservation.");
            }
        });
    });
});
</script>



<!-- Edit Function Room Modal -->
<div class="modal fade" id="editFunctionModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Reservation</h5>
                <button type="button" class="close" onclick="closeModal()" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editFunctionForm">
                    <input type="hidden" id="edit-Id" name="id">

                    <div class="form-group">
                        <label for="edit-full-name">Full Name:</label>
                        <input type="text" class="form-control" id="edit-full-name" name="full_name" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-department">Department:</label>
                        <input type="text" class="form-control" id="edit-department" name="department" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-purpose">Purpose:</label>
                        <textarea class="form-control" id="edit-purpose" name="purpose" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="edit-room-types">Room Type:</label>
                        <input type="text" class="form-control" id="edit-room-types" name="room_type" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-event-name">Event Name:</label>
                        <input type="text" class="form-control" id="edit-event-name" name="event_name" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-doe">Date of Event:</label>
                        <input type="date" class="form-control" id="edit-doe" name="doe" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-toe">Time of Event:</label>
                        <input type="time" class="form-control" id="edit-toe" name="toe" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-end_of_event">End of Event:</label>
                        <input type="time" class="form-control" id="edit-end_of_event" name="end_of_event" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-nop">NO. OF PARTICIPANTS:</label>
                        <input type="number" class="form-control" id="edit-nop" name="nop" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-vsetup">Venue Setup:</label>
                        <textarea class="form-control" id="edit-vsetup" name="vsetup" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="edit-emails">Email:</label>
                        <input type="email" class="form-control" id="edit-emails" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-contacts">Contact Number:</label>
                        <input type="text" class="form-control" id="edit-contacts" name="contact" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-remark">Remarks:</label>
                        <textarea class="form-control" id="edit-remark" name="remarks" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="edit-miscellaneous">Miscellaneous:</label>
                        <textarea class="form-control" id="edit-miscellaneous" name="miscellaneous" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="edit-banquet-type">Banquet Type:</label>
                        <input type="text" class="form-control" id="edit-banquet-type" name="banquet_type" required>
                    </div>
                    <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-danger">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- editfunctionform -->

<script>
$(document).ready(function() {
    $("#editFunctionForm").submit(function(e) {
        e.preventDefault();
        
        let formData = $(this).serialize();
        console.log("Serialized Data:", formData); // Debugging

        $.ajax({
            url: "update_function_reservation.php",
            type: "POST",
            data: formData,
            dataType: "json",
            success: function(response) {
                console.log("Server Response:", response); // Debugging
                if (response.success) {
                    alert('success',"Reservation updated successfully!");
                    location.reload();
                } else {
                    alert('warning',response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", status, error);
            }
        });
    });
});


</script>


<!-- delete modal for guest  -->

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this booking? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- delete function  -->

<div class="modal fade" id="functionDeleteModal" tabindex="-1" aria-labelledby="functionDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="functionDeleteModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this function booking? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmFunctionDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>


<!-- Review  Modal -->
<div class="modal fade" id="reservationModal" tabindex="-1" aria-labelledby="reservationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reservationModalLabel">Reservation Details</h5>
                <button type="button" class="btn-close" onclick="closeReservationModal()" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBodyContent">
                <!-- Dynamic content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeReservationModal()">Close</button>
            </div>
        </div>
    </div>
</div>



<!-- Modal for Function Room Details -->
<div class="modal fade" id="functionModal" tabindex="-2" aria-labelledby="functionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="functionModalLabel">Reservation Details</h5>
                <button type="button" class="btn-close" onclick="closeFunctionModal()" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Dynamic content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeFunctionModal()">Close</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal for GuestReceipt -->
<!-- Modal for guestReceipt -->
<div class="modal fade" id="guestReceiptModal" tabindex="-1" aria-labelledby="guestReceiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="guestReceiptModalLabel">Reservation Transaction Receipt</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="guestReceiptModalBody">
                <!-- Dynamic content will be injected here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printGuest()">Print</button>
            </div>
        </div>
    </div>
</div>



<!-- Modal for functionReceipt -->
<div class="modal fade" id="functionReceiptModal" tabindex="-1" aria-labelledby="functionReceiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="functionReceiptModalLabel">Function Reservation Transaction Receipt</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="functionReceiptModalBody">
                <!-- Dynamic content will be injected here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printFunction()">Print</button>

            </div>
        </div>
    </div>
</div>


<!-- Modal for Rate and Review -->
<div class="modal" id="rateReviewModal" tabindex="-1" aria-labelledby="rateReviewModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="rateReviewModalLabel">Rate & Review Your Stay</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="rateReviewForm">
          <input type="hidden" id="reservationId" name="reservation_id" />
          <input type="hidden" id="userId" name="user_id" value="<?= $user_id ?>" />
          <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <div id="star-rating" class="star-rating">
              <span class="star" data-value="1">&#9733;</span>
              <span class="star" data-value="2">&#9733;</span>
              <span class="star" data-value="3">&#9733;</span>
              <span class="star" data-value="4">&#9733;</span>
              <span class="star" data-value="5">&#9733;</span>
            </div>
            <input type="hidden" id="rating" name="rating" required />
          </div>
          <div class="mb-3">
            <label for="review" class="form-label">Review</label>
            <textarea class="form-control" id="review" name="review" rows="3" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Submit Review</button>
        </form>
      </div>
    </div>
  </div>
</div>



<!-- Cancel Booking Modal -->
<div class="modal fade" id="cancelBookingModal" tabindex="-1" aria-labelledby="cancelBookingModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelBookingModalLabel">Cancel Booking</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to cancel this booking?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <button type="button" class="btn btn-danger" id="confirmCancelBooking">Yes, Cancel</button>
      </div>
    </div>
  </div>
</div>










<style>
    .star-rating {
  display: flex;
  gap: 5px;
}

.star {
  font-size: 30px;
  cursor: pointer;
  color: #ddd;
}

.star.selected,
.star:hover,
.star:hover ~ .star {
  color: gold;
}



</style>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


<!-- for modal review  -->
<script>
        function closeReservationModal() {
        $('#reservationModal').modal('hide');
    }

    function closeFunctionModal() {
        $('#functionModal').modal('hide');
    }

    // open modal review guest room

    function openReservationModal(id) {
        const row = document.querySelector(`[data-id='${id}']`);
        if (!row) {
            console.error('Reservation row not found for ID: ' + id);
            return;
        }

        // Use AJAX to fetch guests data for the selected reservation
        const xhr = new XMLHttpRequest();
        xhr.open('GET', `fetch_guests.php?reservation_id=${id}`, true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                const guestData = JSON.parse(xhr.responseText);
                let guestTableRows = '';
                guestData.forEach((guest, index) => {
                    guestTableRows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${guest.guest_name}</td>
                            <td>${guest.age}</td>
                            <td>${guest.dob}</td>
                        </tr>
                    `;
                });

                const siteTitle = "<?php echo $settings_r['site_title']; ?>";
        const modalContent = `
            <div class="containerdiv">
                        <style>

                        @media print {
                            body {
                                -webkit-print-color-adjust: exact; /* Ensures colors print as displayed */
                                print-color-adjust: exact;
                                margin: 0;
                                padding: 0;
                                font-size: 12px; /* Adjust font size for better readability */
                            }

                            .modal-content {
                                box-shadow: none !important; /* Remove shadow for print */
                            }

                            .modal {
                                display: block !important; /* Ensure modal appears for print */
                            }

                            .btn,
                            .close {
                                display: none !important; /* Hide buttons and close icons for print */
                            }

                            @page {
                                size: A4 portrait; /* Set page size and orientation */
                                margin: 20mm; /* Adjust margins as needed */
                            }
                        }

                    /* Base styles */
                    .header {
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        margin-bottom: 20px;
                    }
                    .header-logo, .hostel-image {
                        width: 100px;
                        margin: 50px;
                    }
                    .university-info {
                        font-size: 16px;
                        text-align: center;
                        margin: 0 20px;
                    }
                    .title {
                        font-size: 24px;
                        font-weight: bold;
                        text-align: center;
                        margin: 10px 0;
                        text-decoration: underline;
                    }
                    .form-title {
                        font-size: 20px;
                        margin: 20px 0;
                        text-align: center;
                    }
                    .containerdiv {
                        max-width: 800px;
                        margin: auto;
                        background: white;
                        padding: 20px;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                        margin-top: 10px;
                    }
                    .form-group {
                        display: flex;
                        flex-direction: column;
                        margin-bottom: 15px;
                    }
                    .form-group label {
                        font-weight: bold;
                        padding-bottom: 5px;
                    }
                    .form-group input,
                    .form-group textarea {
                        width: 100%;
                        padding: 5px;
                        border: none;
                        border-bottom: 2px solid #ccc;
                        border-radius: 0;
                        outline: none;
                    }
                    .form-row {
                        display: flex;
                        flex-direction: column;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }
                    th, td {
                        padding: 10px;
                        text-align: left;
                    }
                    
                    .center input,
                    .center textarea{
                        width: 100%;
                        padding: 5px;
                        border: none;
                        border-bottom: 2px solid #ccc;
                        border-radius: 0;
                        outline: none;
                    }
                    .signature-pad {
                        border: 1px solid black;
                        width: 100%;
                        height: 100px;
                    }

                    /* Responsive Design */
                    @media (min-width: 768px) {
                        .form-row {
                            flex-direction: row;
                            justify-content: space-between;
                        }
                        .form-row .form-group {
                            width: 48%;
                        }
                        .header {
                            flex-direction: row;
                            justify-content: space-between;
                        }
                        .signature-pad {
                            width: 300px;
                        }
                    }

                    /* Mobile First */
                    @media (max-width: 767px) {
                        .form-group {
                            width: 100%;
                        }
                        .form-row .form-group {
                            width: 100%;
                        }
                    }


                        .submit-btn-container {
                            display: flex;
                            justify-content: flex-end; /* Aligns the button to the right */
                        }

                

                .close {
                    color: #aaa;
                    float: right;
                    font-size: 28px;
                    font-weight: bold;
                }

                .close:hover,
                .close:focus {
                    color: black;
                    text-decoration: none;
                    cursor: pointer;
                }

                #guestTable {
                    border: none;
                    background: transparent;
                    width: 100%;
                }

                #guestTable th, #guestTable td {
                    border: none;
                    background: transparent;
                    padding: 8px;
                    text-align: left;
                }

                

                    
                </style>

                <div class="header">
                    <img src="images/form/BSU.png" alt="University Logo" class="header-logo">
                    <div class="university-info">
                        <p>
                            Republic of the Philippines<br>
                            <strong>BATANGAS STATE UNIVERSITY</strong><br>
                            ARASOF-Nasugbu<br>
                            Nasugbu, Batangas
                        </p>
                    </div>
                    <img src="images/form/hostel.jpg" alt="Hostel Image" class="hostel-image">
                </div>

                <div class="title">${siteTitle}</div>

                <div class="form-title">
                    Hostel Room Guest’s Registration Form
                </div>

                <div class="container">
                    <div class="class-row">
                        <div class="class-lg-12">
                            <h5 class="mb-4">GUEST INFORMATION</h5>
                            <div class="form-group">
                                <label for="principal-guest-name">Principal Guest Name:</label>
                                <span>${row.dataset.principalGuestName}</span>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="dob">Date of Birth:</label>
                                    <span>${row.dataset.dob}</span>
                                </div>
                                <div class="form-group">
                                    <label for="email">E-mail Address:</label>
                                    <span>${row.dataset.email}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address">Address:</label>
                                <span>${row.dataset.address}</span>
                            </div>

                            <div class="form-group">
                                <label for="contact">Contact No.:</label>
                                <span>${row.dataset.contact}</span>
                            </div>
                        </div>

                        <div class="class-lg-12 bg-white shadow-none p-4 rounded">
                            <h5 class="mb-4">OTHER GUESTS</h5>
                            <table id="guestTable">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Name</th>
                                        <th>Age</th>
                                        <th>Date of Birth</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${guestTableRows}
                                </tbody>
                            </table>
                        </div>

                        <div class="class-lg-12">
                            <h5 class="mb-4">Reservation Details</h5>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="arrival-date">Arrival Date:</label>
                                    <span>${row.dataset.arrivalDate}</span>
                                </div>
                                <div class="form-group">
                                    <label for="departure-date">Departure Date:</label>
                                    <span>${row.dataset.departureDate}</span>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="checkin-time">Check-In Time:</label>
                                    <span>${row.dataset.checkinTime}</span>
                                </div>
                                <div class="form-group">
                                    <label for="checkout-time">Check-Out Time:</label>
                                    <span>${row.dataset.checkoutTime}</span>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="room-type">Room Type:</label>
                                    <span>${row.dataset.roomType}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="remarks">Remarks/Special Arrangements:</label>
                                <span>${row.dataset.remarks}</span>
                            </div>
                        </div>

                        <div class="class-lg-12 bg-white shadow-none p-4 mb-1 rounded">
                            <h5 class="mb-4">Data Privacy and Protection</h5>
                            <p>
                            During your stay, information will be collected about you and your preferences
                            in order to provide you with the best possible service. The information will be
                                retained to facilitate future stays at BatStateU ARASOF Hostel. If there are any
                                questions regarding this data privacy, feel free to let us know at <a href="mailto:hostel.nasugbu@g.batstate-u.edu.ph">
                                    hostel.nasugbu@g.batstate-u.edu.ph</a>. 
                            By signing, you are expressly giving your consent to the collection and storage
                                of your personal data as provided herein.

                            </p>
                        </div> 

                        <div class="class-lg-12">
                            <h5 class="mb-4">PRINCIPAL GUEST’S SIGNATURE:</h5>
                            ${row.dataset.signature ? `<img src="${row.dataset.signature}" alt="Signature" style="max-width: 200px;"/>` : `<p>No signature available.</p>`}
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('modalBodyContent').innerHTML = modalContent;
                $('#reservationModal').modal('show');
            }
        };
        xhr.send();
    }


// open modal review function room

    function openFunctionModal(id) {
        const row = document.querySelector(`[data-id='${id}']`);
        if (!row) {
            console.error('Reservation row not found for ID: ' + id);
            return;
        }

        // Extract reservation details from the row's data attributes
        const functionNo = row.getAttribute('data-function-no');
        const date = row.getAttribute('data-date');
        const fullName = row.getAttribute('data-full-name');
        const department = row.getAttribute('data-department');
        const contact = row.getAttribute('data-contact');
        const roomType = row.getAttribute('data-room-type');
        const status = row.getAttribute('data-status');
        const purpose = row.getAttribute('data-purpose');
        const email = row.getAttribute('data-email');
        const eventName = row.getAttribute('data-event-name');
        const doe = row.getAttribute('data-doe');
        const toe = row.getAttribute('data-toe');
        const end_of_event = row.getAttribute('data-end_of_event');
        const nop = row.getAttribute('data-nop');
        const vsetup = row.getAttribute('data-vsetup');
        const remarks = row.getAttribute('data-remarks');
        const miscellaneous = row.getAttribute('data-miscellaneous');
        const banquetType = row.getAttribute('data-banquet-type');
        const bookingNo = row.getAttribute('data-booking-no');

        // Set the department label based on the user type (use PHP to determine)
        const departmentLabel = "<?php echo isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'external' ? 'ORGANIZATION/COMPANY:' : 'DEPARTMENT/COLLEGE:'; ?>";
        const siteTitle = "<?php echo $settings_r['site_title']; ?>";
        // Generate the print content dynamically
        const printContent = `
            <div class="containerdiv">
                <style>
                

                @media print {
                    body {
                        -webkit-print-color-adjust: exact; /* Ensures colors print as displayed */
                        print-color-adjust: exact;
                        margin: 0;
                        padding: 0;
                        font-size: 12px; /* Adjust font size for better readability */
                    }

                    .modal-content {
                        box-shadow: none !important; /* Remove shadow for print */
                    }

                    .modal {
                        display: block !important; /* Ensure modal appears for print */
                    }

                    .btn,
                    .close {
                        display: none !important; /* Hide buttons and close icons for print */
                    }

                    @page {
                        size: A4 portrait; /* Set page size and orientation */
                        margin: 20mm; /* Adjust margins as needed */
                    }
                }

                    /* Base styles */
                    .header {
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        margin-bottom: 20px;
                    }
                    .header-logo, .hostel-image {
                        width: 100px;
                        margin: 50px;
                    }
                    .university-info {
                        font-size: 16px;
                        text-align: center;
                        margin: 0 20px;
                    }
                    .title {
                        font-size: 24px;
                        font-weight: bold;
                        text-align: center;
                        margin: 10px 0;
                        text-decoration: underline;
                    }
                    .form-title {
                        font-size: 20px;
                        margin: 20px 0;
                        text-align: center;
                    }
                    .containerdiv {
                        max-width: 800px;
                        margin: auto;
                        background: white;
                        padding: 20px;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                        margin-top: 10px;
                    }
                    .form-group {
                        display: flex;
                        flex-direction: column;
                        margin-bottom: 15px;
                    }
                    .form-group label {
                        font-weight: bold;
                        padding-bottom: 5px;
                    }
                    .form-group input,
                    .form-group textarea {
                        width: 100%;
                        padding: 5px;
                        border: none;
                        border-bottom: 2px solid #ccc;
                        border-radius: 0;
                        outline: none;
                    }
                    .form-row {
                        display: flex;
                        flex-direction: column;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }
                    th, td {
                        padding: 10px;
                        text-align: left;
                    }
                    
                    .center input,
                    .center textarea{
                        width: 100%;
                        padding: 5px;
                        border: none;
                        border-bottom: 2px solid #ccc;
                        border-radius: 0;
                        outline: none;
                    }
                    .signature-pad {
                        border: 1px solid black;
                        width: 100%;
                        height: 100px;
                    }

                    /* Responsive Design */
                    @media (min-width: 768px) {
                        .form-row {
                            flex-direction: row;
                            justify-content: space-between;
                        }
                        .form-row .form-group {
                            width: 48%;
                        }
                        .header {
                            flex-direction: row;
                            justify-content: space-between;
                        }
                        .signature-pad {
                            width: 300px;
                        }
                    }

                                    table {
                        border: none;
                        background: transparent;
                        width: 100%;
                    }

                    table td, table th {
                        border: none;
                        background: transparent;
                        padding: 8px;
                        text-align: left;
                    }



                </style>
                <div class="header">
                    <img src="images/form/BSU.png" alt="University Logo" class="header-logo">
                    <div class="university-info">
                        <p>
                            Republic of the Philippines<br>
                            <strong>BATANGAS STATE UNIVERSITY</strong><br>
                            ARASOF-Nasugbu<br>
                            Nasugbu, Batangas
                        </p>
                    </div>
                    <img src="images/form/hostel.jpg" alt="Hostel Image" class="hostel-image">
                </div>
                <div class="title">${siteTitle}</div>
                <div class="form-title">Function Room Reservation Form</div>
                <div>
                <div class="form-row">
                    <div class="form-group">
                        <label>NO:</label> ${functionNo}
                    </div>
                    <div class="form-group">
                        <label>Date:</label>${date}
                    </div>
                </div>
                    <div class="form-group">
                        <label>FULLNAME:</label> 
                        <span>${fullName}</span>
                    </div>
                    <div class="form-group">
                        <label>${departmentLabel}</label> 
                        <span>${department}</span>
                    </div>
                    <div class="form-group">
                        <label>PURPOSE:</label>
                        <span> ${purpose}</span>
                    </div>
                    <div class="form-group">
                        <label>VENUE:</label> ${roomType}
                    </div>
                    <div class="form-group">
                        <label>EVENT NAME:</label> ${eventName}
                    </div>
                   <div class="form-group">
                     <label>DATE OF EVENT:</label> ${doe}
                     </div>
                    <div class="form-row">
                      <div class="form-group">
                       <label>TIME OF EVENT:</label> ${toe}
                     </div>
                      <div class="form-group">
                     <label>END OF EVENT:</label> ${end_of_event}
                    </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>NO. OF PARTICIPANTS:</label> ${nop}
                        </div>
                        <div class="form-group">
                            <label>VENUE SETUP:</label> ${vsetup}
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>EMAIL:</label> ${email}
                        </div>
                        <div class="form-group">
                            <label>CONTACT NO.:</label> ${contact}
                        </div>
                    </div>

                    
                <div class="form-group">
                    <label>MISCELLANEOUS REQUEST(S):</label>
                
                    <table>
    
                        ${
                            (() => {
                                // Split `miscellaneous` into an array and create two columns
                                const items = miscellaneous.split(',').map(item => item.trim());
                                const half = Math.ceil(items.length / 2);
                                const col1 = items.slice(0, half);
                                const col2 = items.slice(half);

                                // Determine the maximum number of rows
                                const maxRows = Math.max(col1.length, col2.length);

                                // Generate table rows
                                let rows = '';
                                for (let i = 0; i < maxRows; i++) {
                                    rows += `
                                        <tr>
                                        
                                            <td>${col1[i] || ''}</td>
                                            <td>${col2[i] || ''}</td>
                                            ${
                                                i === 0
                                                    ? `<td rowspan="${maxRows}"></td>`
                                                    : ''
                                            }
                                                
                                        </tr>
                                    `;
                                }
                                return rows;
                            })()
                        }
                    </table>
                </div>
                <div class="form-group">
                <label>BANQUET TYPE::</label>${banquetType} 
                </div>
                    
                    <div class="form-group">
                        <label>Remarks:</label> ${remarks}
                    </div>
                </div>
            </div>
        `;

        // Insert generated content into modal body
        document.getElementById('modalBody').innerHTML = printContent;

        // Show the modal
        $('#functionModal').modal('show');

        console.log(printContent); // Log the content to see if it’s correctly generated

    }






// rating and review 

    function rateAndReview(reservationId) {
    // Open the modal and set the reservation ID
    document.getElementById('reservationId').value = reservationId;
    var modal = new bootstrap.Modal(document.getElementById('rateReviewModal'));
    modal.show();

    // Reset the star rating when the modal is opened
    resetStarRating();
    }

    // Handle the star rating click event
    document.querySelectorAll('.star-rating .star').forEach(star => {
    star.addEventListener('click', function() {
        const rating = this.getAttribute('data-value');
        document.getElementById('rating').value = rating;
        updateStarSelection(rating);
    });
    });

    // Update the star selection based on the clicked star
    function updateStarSelection(rating) {
    document.querySelectorAll('.star-rating .star').forEach(star => {
        if (star.getAttribute('data-value') <= rating) {
        star.classList.add('selected');
        } else {
        star.classList.remove('selected');
        }
    });
    }

    // Reset the star rating when the modal is closed
    function resetStarRating() {
    document.querySelectorAll('.star-rating .star').forEach(star => {
        star.classList.remove('selected');
    });
    }

    document.getElementById('rateReviewForm').addEventListener('submit', function(event) {
    event.preventDefault();

    var formData = new FormData(this);

    // Send the form data using AJAX
    fetch('submit_review.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
        alert('success','Review submitted successfully!');
        window.location.reload();  // Reload the page to show the updated review
        } else {
        alert('warning','You have already submitted a review for this room reservation');
        }
    })
    .catch(error => console.error('Error:', error));
    });



// cancel Booking status 


let cancelBookingId = null;
let cancelBookingTable = null;

function cancelBooking(id, table) {
  cancelBookingId = id;
  cancelBookingTable = table;
  const modal = new bootstrap.Modal(document.getElementById('cancelBookingModal'));
  modal.show();
}

document.getElementById('confirmCancelBooking').addEventListener('click', () => {
  if (cancelBookingId && cancelBookingTable) {
    fetch('cancel_booking.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: cancelBookingId, table: cancelBookingTable })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('success','Booking has been canceled successfully!');
        location.reload(); // Reload the page to reflect changes
      } else {
        alert('warning','Failed to cancel booking: ' + data.error);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('warning',"Failed to cancel your booking. Please try again later.");
    });
  }
});




</script>





<!-- for printing  -->
<script>
 
// Function to show the receipt modal with dynamic content
function showGuestModal(bookingNo) {
    // Use AJAX to fetch the receipt content
    fetch(`get_guest_data.php?booking_no=${bookingNo}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text();
        })
        .then(data => {
            // Inject the fetched content into the modal body
            document.getElementById('guestReceiptModalBody').innerHTML = data;
            // Show the modal
            const guestModal = new bootstrap.Modal(document.getElementById('guestReceiptModal'));
            guestModal.show();
        })
        .catch(error => console.error('Error fetching receipt:', error));
}

// Function to print the receipt
function printGuest() {
    // Get the content inside the modal body
    var receiptContent = document.getElementById('guestReceiptModalBody').innerHTML;
    
    // Create a new window for printing
    var printWindow = window.open('', '', 'height=600,width=800');
    
    // Write the content to the new window
    printWindow.document.write('<html><head><title>Print Receipt</title>');
    printWindow.document.write('<style>body { font-family: Arial, sans-serif; } .modal-body { padding: 20px; }</style>'); // Optional styling
    printWindow.document.write('</head><body>');
    printWindow.document.write(receiptContent);
    printWindow.document.write('</body></html>');
    
    // Wait for the document to load and then print
    printWindow.document.close();
    printWindow.onload = function() {
        printWindow.print();
        printWindow.close();
    };
}


// Function to show the function receipt modal with dynamic content
function showFunctionModal(bookingNo) {
    // Use AJAX to fetch the receipt content
    fetch(`get_function_data.php?booking_no=${bookingNo}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text();
        })
        .then(data => {
            // Inject the fetched content into the modal body
            document.getElementById('functionReceiptModalBody').innerHTML = data;
            // Show the modal
            const functionModal = new bootstrap.Modal(document.getElementById('functionReceiptModal'));
            functionModal.show();
        })
        .catch(error => console.error('Error fetching function receipt:', error));
}




function printFunction() {
    // Get the content inside the modal body
    var receiptContent = document.getElementById('functionReceiptModalBody').innerHTML;
    
    // Create a new window for printing
    var printWindow = window.open('', '', 'height=600,width=800');
    
    // Write the content to the new window
    printWindow.document.write('<html><head><title>Print Receipt</title>');
    printWindow.document.write('<style>body { font-family: Arial, sans-serif; } .modal-body { padding: 20px; }</style>'); // Optional styling
    printWindow.document.write('</head><body>');
    printWindow.document.write(receiptContent);
    printWindow.document.write('</body></html>');
    
    // Wait for the document to load and then print
    printWindow.document.close();
    printWindow.onload = function() {
        printWindow.print();
        printWindow.close();
    };
}


</script>



  <?php require('inc/footer.php'); ?>

</body>
</html>

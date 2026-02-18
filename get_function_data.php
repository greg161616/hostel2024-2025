<?php
// Include the database connection file
include('db.php');

// Get booking number from URL 
$booking_no = $_GET['booking_no']; // or from session

// Fetch reservation details
$sql = "SELECT * FROM reservations WHERE booking_no = :booking_no";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':booking_no', $booking_no, PDO::PARAM_STR);
$stmt->execute();
$reservation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reservation) {
    die("No reservation found.");
}

// Extract booked room names (comma-separated)
$room_types = array_map('trim', explode(',', $reservation['room_type'])); // Trim extra spaces

// Fetch details of all booked rooms
$total_price = 0;
$room_list = []; // Para ma-display lahat ng rooms
foreach ($room_types as $room_type) {
    $sqlRoom = "SELECT price FROM rooms WHERE name = :room_type";
    $stmtRoom = $conn->prepare($sqlRoom);
    $stmtRoom->bindParam(':room_type', $room_type, PDO::PARAM_STR);
    $stmtRoom->execute();
    $room = $stmtRoom->fetch(PDO::FETCH_ASSOC);

    if ($room) {
        $total_price += $room['price']; // Sum room prices
        $room_list[] = $room_type; // Store room names for display
    }
}

// Calculate the duration of the event
$start_time = new DateTime($reservation['toe']);
$end_time = new DateTime($reservation['end_of_event']);
$interval = $start_time->diff($end_time);

// Extract hours and minutes
$hours = $interval->h;
$minutes = $interval->i;

// Format the duration string
$duration_formatted = "{$hours} hour" . ($hours != 1 ? 's' : '') . " and {$minutes} minute" . ($minutes != 1 ? 's' : '');

// Adjust price based on duration
$duration_in_hours = $hours + ($minutes / 60);
if ($duration_in_hours <= 4) {
    $total_price /= 2; // Halve the total price
}

// Fetch contact details (Assuming there's only one record)
$sqlContact = "SELECT * FROM contact_details LIMIT 1";
$stmtContact = $conn->prepare($sqlContact);
$stmtContact->execute();
$contactDetails = $stmtContact->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Receipt</title>
   <?php require('inc/link.php');?>

   <style>
        /* Base styles */
        .header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }
        .header-logo, .hostel-image {
            width: 80px; /* Adjusted for better scaling */
            margin: 10px;
        }
        .university-info {
            font-size: 14px; /* Adjusted for smaller screens */
            text-align: center;
            margin: 0 10px;
        }
        .title {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
            text-decoration: underline;
        }
        .form-title {
            font-size: 18px;
            margin: 15px 0;
            text-align: center;
        }
        .containerdiv {
            max-width: 100%; /* Adjusted for full-width on mobile */
            margin: auto;
            background: white;
            padding: 15px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            margin-top: 10px;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 14px; /* Adjusted for readability */
        }
        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }
        td {
            background-color: #fafafa;
        }

        tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 14px; /* Adjusted for smaller screens */
        }

        /* Responsive Design */
        @media (min-width: 768px) {
            .header {
                flex-direction: row;
                justify-content: space-between;
            }
            .header-logo, .hostel-image {
                width: 100px;
            }
            .containerdiv {
                max-width: 800px; /* Larger width for tablets and above */
            }

        }
   
  </style>


</head>
<body>

<!-- Reservation Transaction Receipt -->
<div class="containerdiv">
    <form id="guestFormss" method="POST" enctype="multipart/form-data">
        <div class="header">
            <img src="images/form/BSU.png" alt="University Logo" class="header-logo">
            <div class="university-info bg-white">
                <p>
                    Republic of the Philippines<br>
                    <strong>BATANGAS STATE UNIVERSITY</strong><br>
                    ARASOF-Nasugbu<br> 
                    Nasugbu, Batangas
                </p>
            </div>
            <img src="images/form/hostel.jpg" alt="Hostel Image" class="hostel-image">
        </div>

        <div class="title">
            <?php echo htmlspecialchars($settings_r['site_title']); ?>
        </div>

        <div class="form-title">
            Reservation Transaction Receipt
        </div>

        <div class="details">
            <table>
                <tr>
                    <th>Reservation Number</th>
                    <td><?php echo htmlspecialchars($reservation['booking_no']); ?></td>
                </tr>
                <tr>
                    <th>Principal Guest Name:</th>
                    <td><?php echo htmlspecialchars($reservation['full_name']); ?></td>
                </tr>
                <tr>
                    <th>Room Type(s)</th>
                    <td><?php echo htmlspecialchars(implode(', ', $room_list)); ?></td>
                </tr>
                <tr>
                    <th>Date of Event</th>
                    <td><?php echo date('F j, Y', strtotime($reservation['doe'])); ?></td>
                </tr>
                <tr>
                    <th>Time of Event</th>
                    <td><?php echo date('h:i A', strtotime($reservation['toe'])); ?></td>
                </tr>
                <tr>
                    <th>End of Event</th>
                    <td><?php echo date('h:i A', strtotime($reservation['end_of_event'])); ?></td>
                </tr>
                <tr>
                    <th>Duration</th>
                    <td><?php echo htmlspecialchars($duration_formatted); ?></td>
                </tr>
                <?php if ($_SESSION['user_type'] === 'external'): ?>
                    <tr>
                        <th>Total Amount</th>
                        <td>₱<?php echo number_format($total_price, 2); ?></td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="footer">
            <p>If you have any questions, please contact us at: 
                <a href="mailto:<?php echo htmlspecialchars($contactDetails['email']); ?>"><?php echo htmlspecialchars($contactDetails['email']); ?></a>
            </p>
        </div>
    </form>
</div>

</body>
</html>

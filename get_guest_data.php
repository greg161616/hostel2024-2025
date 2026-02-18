<?php
include 'db.php'; // Include your PDO database connection

if (isset($_GET['booking_no'])) {
    $booking_no = $_GET['booking_no'];

    try {
        // Fetch reservation details
        $stmt = $conn->prepare("SELECT * FROM room_reservation WHERE booking_no = ?");
        $stmt->execute([$booking_no]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reservation) {
            die("No reservation found for the given booking number.");
        }

        // Fetch room type details
        $stmtRoom = $conn->prepare("SELECT * FROM rooms WHERE name = ?");
        $stmtRoom->execute([$reservation['room_type']]);
        $room = $stmtRoom->fetch(PDO::FETCH_ASSOC);

        // Calculate total price based on the number of days
        $arrival_date = new DateTime($reservation['arrival_date']);
        $departure_date = new DateTime($reservation['departure_date']);
        $interval = $arrival_date->diff($departure_date);
        $days = $interval->days; // Total number of days
        $total_price = $days * $room['price'];

        // Fetch contact details
        $stmtContact = $conn->prepare("SELECT * FROM contact_details LIMIT 1");
        $stmtContact->execute();
        $contactDetails = $stmtContact->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    die("Booking number is required.");
}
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
<div class="containerdiv">
    <form id="guestFormss" method="POST" enctype="multipart/form-data">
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

        <div class="title">
            <?php echo $settings_r['site_title'] ?>
        </div>

        <div class="form-title">
            Reservation Transaction Receipt
        </div>

        <div class="details">
            <table >
                <tr>
                    <th>Reservation Number</th>
                    <td><?php echo htmlspecialchars($reservation['booking_no']); ?></td>
                </tr>
                <tr>
                    <th>Principal Guest Name:</th>
                    <td><?php echo htmlspecialchars($reservation['principal_guest_name']); ?></td>
                </tr>
                <tr>
                    <th>Room Type</th>
                    <td><?php echo htmlspecialchars($reservation['room_type']); ?></td>
                </tr>
                <tr>
                    <th>Check-in / Check-out</th>
                    <td><?php echo date('F j, Y', strtotime($reservation['arrival_date'])); ?> / <?php echo date('F j, Y', strtotime($reservation['departure_date'])); ?></td>
                </tr>
                <tr>
                    <th>Time-in / Time-out</th>
                    <td><?php echo date('h:i A', strtotime($reservation['checkin_time'])); ?> / <?php echo date('h:i A', strtotime($reservation['checkout_time'])); ?></td>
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

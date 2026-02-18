<?php
$booking_no = isset($_GET['booking_no']) ? htmlspecialchars($_GET['booking_no']) : 'Unknown';

?>

<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta http-equiv="X-UA-Compatible " content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <?php require('inc/link.php');?>
 
 <title> <?php echo $settings_r['site_title'] ?> CONFIRM BOOKING</title>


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
    .details table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 8px;
        font-size: 14px; /* Adjusted for better readability */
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
        .details table th, .details table td {
            font-size: 16px; /* Larger font for bigger screens */
        }
    }

    /* Mobile First */
    @media (max-width: 767px) {
        .form-title {
            font-size: 16px;
        }
        .header-logo, .hostel-image {
            width: 70px; /* Reduced image size for smaller screens */
        }
        .details table th, .details table td {
            font-size: 12px; /* Reduced font size for mobile screens */
        }
    }

    @media print {
        body * {
            visibility: hidden;
        }
        .containerdiv, .containerdiv * {
            visibility: visible;
        }
        .containerdiv {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
           
           
            padding: 20px;
        }
        .confirmation-container {
            display: none; /* Hide confirmation container during printing */
        }
        /* Ensure images are properly scaled */
        .header-logo, .hostel-image {
            width: 100px; /* Adjust image size for print */
        }
    }
   
 </style>
 
</head>

<?php
// Assuming $booking_no is passed through the URL or session
$booking_no = $_GET['booking_no']; // or from session

// Fetch reservation details
$sql = "SELECT * FROM reservations WHERE booking_no = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "s", $booking_no);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$reservation = mysqli_fetch_assoc($result);

// Fetch room type details
$sqlRoom = "SELECT * FROM rooms WHERE name = ?";
$stmtRoom = mysqli_prepare($con, $sqlRoom);
mysqli_stmt_bind_param($stmtRoom, "s", $reservation['room_type']);
mysqli_stmt_execute($stmtRoom);
$resultRoom = mysqli_stmt_get_result($stmtRoom);
$room = mysqli_fetch_assoc($resultRoom);
?>


<?php
// Assuming you already have a connection to the database using $con
$query = "SELECT * FROM contact_details LIMIT 1"; // Fetch only the first record
$result = mysqli_query($con, $query);
$contactDetails = mysqli_fetch_assoc($result);
?>



<body class="bg-light">

   <?php require('inc/header.php');?>

   <div class="d-flex justify-content-center align-items-center" style="height: 60vh;">
    <div class="confirmation-container text-center p-4 border rounded shadow-sm" style="max-width: 600px; background-color: #f9f9f9;">
        <h1 class="mb-4">Thank You</h1>
        <p class="mb-3" style="font-size: 1.2rem;">Your booking has been successfully submitted.</p>
        <p class="mb-3" style="font-size: 1rem;"><strong>ROOM RESERVATION NO:</strong> <?php echo $reservation['booking_no']; ?></p>
        <p class="mb-3" style="font-size: 1.2rem;">Please wait for the confirmation approval!</p>


    </div>
</div>

<br>
<br>

 
</body>

<script>
    function printPage() {
    window.print();  // Trigger the print dialog
}

</script>
    <?php require('inc/footer.php');?>

   

  
    </body>
</html>
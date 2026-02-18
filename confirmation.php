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

 
</head>

<?php
// Assuming $booking_no is passed through the URL or session
$booking_no = $_GET['booking_no']; // or from session

// Fetch reservation details
$sql = "SELECT * FROM room_reservation WHERE booking_no = ?";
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


</body>

<script>
    function printPage() {
    window.print();  // Trigger the print dialog
}

</script>
    <?php require('inc/footer.php');?>

   

  
    </body>
</html>
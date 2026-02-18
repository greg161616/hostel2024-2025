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

/* Modal styles */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

.modal-content {
    background-color: #fefefe;
    margin: 15% auto; /* 15% from the top and centered */
    padding: 20px;
    border: 1px solid #888;
    width: 80%; /* Could be more or less, depending on screen size */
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

       
 </style>


</head>

<body class="bg-light">

   <?php require('inc/header.php');?>

   
   <div class="containerdiv">
    <form id="guestFormss" method="POST">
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
            <?php echo $settings_r['site_title'] ?>
        </div>


        <!-- Retrieve user data from session -->
                <?php

                $user_name = $_SESSION['uName'] ?? '';  // Use null coalescing operator for safety
                $user_email = $_SESSION['uEmail'] ?? '';  // Default to empty string if the key doesn't exist
                $user_address = $_SESSION['uAddress'] ?? '';
                $user_contact = $_SESSION['uPhone'] ?? '';
                ?>
                
        <div class="form-title">
            Function Room Reservation Form
        </div>

        <div class="container">
            <div class="class-row">
            <?php 
                // Query to get the last function number
                $sql = "SELECT MAX(function_no) AS last_no FROM reservations";
                $result = $con->query($sql);

                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $last_no = $row['last_no'] ?? '0000'; // Default to '0000' if no record is found
                } else {
                    $last_no = '0000'; // Default to '0000' if query fails or no rows exist
                }

                // Generate the new function number
                $new_no = str_pad((intval($last_no) + 1), 4, '0', STR_PAD_LEFT);

                // Get today's date
                $today_date = date('Y-m-d');
                ?>
                <div class="class-lg-12 bg-white shadow-none p-4 mb-1 rounded">
                  <div class="form-row">
                     <div class="form-group">
                            <label for="function-no">NO:</label>
                            <input type="text" id="function-no" name="function-no" value="<?php echo $new_no; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="date">Date</label>
                            <input type="date" id="date" name="date" value="<?php echo $today_date; ?>" readonly>
                        </div>
                   </div>

                 </div>
                    <div class="form-group">
                        <label for="full-name">FULLNAME:</label>
                        <input type="text" id="full_name" name="principal-guest-name" value="<?php echo htmlspecialchars($user_name); ?>" required>
                    </div>
                    <!-- changing laber for external and internal  -->
                    <?php
                        $department_label = "DEPARTMENT/COLLEGE:"; // Default label

                        if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external') {
                            $department_label = "ORGANIZATION/COMPANY:"; // Change label for external users
                        }
                        ?>
                    <div class="form-group">
                        <label for="department"><?php echo $department_label; ?></label>
                        <input type="text" id="department" name="department" required>
                    </div>
                    <div class="form-group">
                        <label for="purpose">PURPOSE:</label>
                        <input type="text" id="purpose" name="purpose" required>
                    </div>
                    <?php
                        // Get the room name from the query parameter if it exists
                        $room_name = isset($_GET['room_name']) ? $_GET['room_name'] : '';
                        ?>



                <div class="form-group">
                    <label for="venue">VENUE:</label>
                    <input type="text" id="room-type" name="room-type" value="<?php 
                        echo isset($_GET['names']) ? htmlspecialchars(urldecode($_GET['names'])) : htmlspecialchars($room_name);
                    ?>" readonly>
                </div>



                    <div class="form-group">
                        <label for="event-name">EVENT NAME:</label>
                        <input type="text" id="event-name" name="event-name" required>
                    </div>

                    <!-- Error Message Handling -->
                        <?php if (!empty($error_message)): ?>
                            <div class="error-message" style="color: red; font-weight: bold; margin-bottom: 10px;">
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                    <!-- Availability Message -->
                  <div id="availabilityMessage" style="margin-top: 10px;"></div>
                  <div class="form-group">
                            <label for="doe">DATE OF EVENT:</label>
                            <input type="date" id="doe" name="doe" required>
                     </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="toe">TIME OF EVENT:</label>
                            <input type="time" id="toe" name="toe"  required>
                        </div>
                        <div class="form-group">
                            <label for="eoe">END OF EVENT:</label>
                            <input type="time" id="eoe" name="eoe"  required>
                        </div>
                    </div>

                    <div class="form-row">
                        
                    <div class="form-group">
                        <label for="nop">NO. OF PARTICIPANTS:</label>
                        <?php
                        $room_quantity = isset($_GET['quantity']) ? $_GET['quantity'] : ''; // Default: 1 kung walang value
                        ?>
                        <input type="number" id="nop" name="nop" value="<?php echo htmlspecialchars($room_quantity); ?>" readonly>
                    </div>


                        <div class="form-group">
                            <label for="vsetup">VENUE SETUP:</label>
                            <input type="text" id="vsetup" name="vsetup" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">EMAIL:</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_email); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-no">CONTACT NO.:</label>
                            <input type="number" id="contact" name="contact" value="<?php echo htmlspecialchars($user_contact); ?>" required>
                        </div>
                    </div>

                </div>

                <div class="class-lg-12 bg-white shadow-none p-4 rounded">
                 <h5 class="mb-4">MISCELLANEOUS REQUEST(S) </h5>
    <table>
             <tr>
                <td>
                    <label class="form-label fe-bold">BANQUET CHAIR</label>
                    <select name="banquet_type" class="form-control shadow-none" required>
                        <option value="">Select Banquet Type</option>
                        <?php
                        // Select all banquet options
                        $res = selectAll('banguet');
                        while ($opt = mysqli_fetch_assoc($res)) {
                            echo "<option value='{$opt['name']}'>{$opt['name']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
        
            <?php
                // Fetch data from the 'request' table for miscellaneous options
                $miscellaneous_res = mysqli_query($con, "SELECT * FROM request");
                $counter = 0;
                while ($row = mysqli_fetch_assoc($miscellaneous_res)) {
                    if ($counter % 2 == 0) {
                        echo "<tr>";
                    }
                    echo "<td>";
                    echo "<input type='checkbox' id='option{$row['id']}' name='option[]' value='{$row['name']}'>";
                    echo "<label for='option{$row['id']}'>" . htmlspecialchars($row['name']) . "</label>";
                    echo "</td>";
                    $counter++;
                    if ($counter % 2 == 0) {
                        echo "</tr>";
                    }
                }
                if ($counter % 2 != 0) {
                    echo "</tr>";
                }
                ?>
    </table>
</div>


                <div class="class-lg-12 bg-white shadow-none p-4 mb-1 rounded">


                    <!-- Special Remarks -->
                    <div class="form-group">
                        <label for="remarks">Remarks:</label>
                        <textarea id="remarks" name="remarks" rows="3"></textarea>
                    </div>
                </div>

                <div class="submit-btn-container">
    <button id="submitBtn" class="btn text-white shadow-none custom-bg" type="submit" name="submitReservation" disabled>Submit</button>
</div>
            </div>
        </div>
    </form>
</div>             


    <?php require('inc/footer.php');?>






    

    <div id="guidelinesModal" class="modal"> 
    <form id="guidelinesForm" class="modal-content">
        <span class="close">&times;</span>
        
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
            <?php echo $settings_r['site_title'] ?>
        </div>

        <div class="form-title">
            HOSTEL FUNCTION ROOM AND EVENTS RULES AND GUIDLINES
        </div>

        <div class="bg-white shadow-none p-4 mb-1 rounded">
            <ol class="guidelines-list">
            <ol>
            <li>The function room reservation in the hostel operates on a first-come, first-served basis. We prioritize events with approved letters signed by the Office of the Chancellor.</li>
            <li>Make sure to fill out all the necessary information in the hostel reservation form so that we can better assist you with your events.</li>
            <li>If the event requires tablecloths, napkins, or even kitchen utensils and other laboratory tools and equipment, the facilitators must fill out the requisition form and coordinate with the Hostel Laboratory Assistant, Ms. Reah T. Perena.</li>
            <li>Decorations and props are allowed to fit the theme of the event; however, the use of tapes and all kinds of adhesives and nails/screws on the wall are not allowed to avoid chipping of paint or leaving adhesive marks. <strong>The use of balloons as décor is not allowed.</strong></li>
            <li>If water dispensers are needed for the said event, the person in charge is responsible for providing a gallon of water for the event.</li>
            <li>If the event requires the following: View board, Projector, Microphone, or basic sound system, the person in charge is responsible for coordinating with ICT or the Audio Room (PFM) to request the said items and assistance in setting up the equipment.</li>
            <li>If students or colleagues are the facilitators of the event, they will be responsible to set up the chairs and tables before the events and clean the function rooms after use.</li>
            <li>In line with our commitment to environmental sustainability and in accordance with the Office of the President's Memorandum Order No. 374, S. 2023, issued on March 27, 2023, on the Minimization of Single-Use Plastics in University Premises and through the Office of the Chancellor’s Memorandum 23-040 Campus Guidelines on Solid Waste Management, to minimize the volume of waste collected in the campus, the following guidelines shall be strictly observed during all university events and daily activities on campus:
                <ul>
                    <li><strong>No Disposable Water Bottles:</strong> The use of disposable water bottles is strictly prohibited. All members of the university community are encouraged to bring their own tumblers or use the water refill stations available across the campus.</li>
                    <li><strong>Buffet-Style Food Only:</strong> To reduce food waste, only buffet-style meals will be allowed during university events. Please take only what you can finish.</li>
                    <li><strong>No Single-Use Plastics or Disposables:</strong> The use of single-use plastics, including food wrappers, containers, balloons, paper and plastic cups, straws, plastic stirrers, and similar items, is strictly prohibited.</li>
                    <li><strong>Practice CLAYGO (Clean As You Go):</strong> All university event participants must practice the CLAYGO policy to maintain cleanliness and reduce the volume of waste.</li>
                    <li><strong>Prohibition on Tarpaulins:</strong> Pursuant to OUP Memorandum No. 323 S. 2023, the use of tarpaulins is prohibited in all university activities and events.</li>
                    <li><strong>Proper Waste Segregation:</strong> All waste must be properly segregated according to the designated bins for biodegradable, recyclable, and non-recyclable materials. This practice is essential in minimizing the volume of waste collected in the campus.</li>
                </ul>
            </li>
            <li>The use of laminated paper products such as food containers, paper cups, and paper plates is strictly discouraged. The "Bring your food container" policy shall be implemented for "take-out" food, and bringing personal sustainable tumblers/mugs for water refilling is highly encouraged.</li>
            <li>The organizer must ensure that the function room is clean and damage-free after the activity.</li>
        </ol>
<br>
        <p>These guidelines are part of our continuous efforts to promote a sustainable and environmentally conscious campus. Your cooperation in adhering to these guidelines is essential in making our university a model of sustainability.</p>
        
        <div class="contact-info">
            <p>For further clarification and queries, please contact us at 09756164034 or email us at <a href="mailto:hostel_nasubu@batstate-u.edu.ph">hostel_nasubu@batstate-u.edu.ph</a>.</p>
            <p>Thank you. We look forward to welcoming you to the Hostel.</p>
        </div>
            
            <p>
                <input type="checkbox" id="acknowledgementCheckbox" required>
                I have read and understand all the guidelines and prohibited acts at BatStateU ARASOF Hostel during my stay.
                I am acknowledging my liabilities as stated in the guidelines above.
            </p>
        </div>

        <div class="submit-btn-container">
            <button type="button" class="btn text-secondary shadow-none" onclick="cancelAgreement()">CANCEL</button>
            <button class="btn text-white shadow-none custom-bg" type="button" onclick="submitAgreement()">I Agree</button>
        </div>
    </form>
</div>







<script>
// Function for the "Cancel" button
function cancelAgreement() {
  document.getElementById("guidelinesModal").style.display = "none";
  window.history.back(); // Redirect to the previous page
}

// Submit Agreement function
function submitAgreement() {
  const checkbox = document.getElementById("acknowledgementCheckbox");

  // Ensure the checkbox is checked before proceeding
  if (checkbox.checked) {
      document.getElementById("guidelinesModal").style.display = "none";
  } else {

    alert('error','Please acknowledge the guidelines by checking the box.');

  }
}


 // Set the min attribute to today's date
 document.getElementById("doe").setAttribute("min", new Date().toISOString().split("T")[0]);
 
 document.getElementById('doe').addEventListener('change', checkAvailability);
document.getElementById('toe').addEventListener('change', checkAvailability);
document.getElementById('room-type').addEventListener('change', checkAvailability);

function checkAvailability() {
    var date = document.getElementById('doe').value;
    var time = document.getElementById('toe').value;
    var roomType = document.getElementById('room-type').value;

    if (date && time && roomType) {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'function_availability.php?date=' + date + '&time=' + time + '&room_type=' + roomType, true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                var message = document.getElementById('availabilityMessage');
                var submitButton = document.getElementById('submitBtn');

                if (response.available) {
                    message.textContent = 'Room is available!';
                    message.style.color = 'green';
                    submitButton.disabled = false;
                } else {
                    message.textContent = 'Room is not available for the selected date or time.' ;
                    message.style.color = 'red';
                    submitButton.disabled = true;
                }
            }
        };
        xhr.send();
    }
}







</script>
<script src="script/guest_room.js"></script>


<!-- submit reservation -->

 <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hostelweb";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['submitReservation'])) {
        $function_no = $_POST['function-no'];
        $date = $_POST['date'];
        $full_name = $_POST['principal-guest-name'];
        $department = $_POST['department'];
        $purpose = $_POST['purpose'];
        $room_type = $_POST['room-type'];
        $event_name = $_POST['event-name'];
        $doe = $_POST['doe'];
        $toe = $_POST['toe'];
        $eoe = $_POST['eoe']; 
        $nop = $_POST['nop'];
        $vsetup = $_POST['vsetup'];
        $email = $_POST['email'];
        $contact = $_POST['contact'];
        $remarks = $_POST['remarks'];
        $banquet_type = $_POST['banquet_type'];
        $miscellaneous = isset($_POST['option']) ? implode(', ', $_POST['option']) : '';

        // Generate booking number

        $booking_no = "EV RES-" . date('Ymd') . "-" . $function_no;

        $insertStmt = $conn->prepare("
            INSERT INTO reservations 
            (user_id,function_no, date, full_name, department, purpose, room_type, event_name, doe, toe, end_of_event, nop, vsetup, email, contact, remarks, banquet_type, miscellaneous, booking_no)
            VALUES (?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?, ?)
        ");
        $insertStmt->execute([$_SESSION['uId'],$function_no, $date, $full_name, $department, $purpose, $room_type, $event_name, $doe, $toe, $eoe, $nop, $vsetup, $email, $contact, $remarks, $banquet_type, $miscellaneous, $booking_no]);

                    // Insert notification for user
                    $notification_message = "Your reservation with Booking No. $booking_no has been submitted successfully.";
                    $sql_notification = "INSERT INTO notifications (user_id, message, is_read) VALUES (:user_id, :message, 0)";
                    $stmt_notification = $conn->prepare($sql_notification);
                    $stmt_notification->bindParam(':user_id', $_SESSION['uId']); // Assume user_id is stored in session
                    $stmt_notification->bindParam(':message', $notification_message);
                    $stmt_notification->execute();

                                        // Insert notification for the admin with source_table and booking_no
                    $notification_message_admin = "New reservation submitted with Booking No. $booking_no.";
                    $sql_notification_admin = "INSERT INTO admin_notifications (message, booking_no, source_table, is_read) 
                                            VALUES (:message, :booking_no, :source_table, 0)";
                    $stmt_notification_admin = $conn->prepare($sql_notification_admin);
                    $stmt_notification_admin->bindParam(':message', $notification_message_admin);
                    $stmt_notification_admin->bindParam(':booking_no', $booking_no);
                    $stmt_notification_admin->bindParam(':source_table', $source_table);
                    $source_table = 'reservations'; // Since this is a room reservation
                    $stmt_notification_admin->execute();

        // Redirect to confirmation page
        header("Location: function_confirmation.php?booking_no=" . urlencode($booking_no));
        exit();
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>








  
    </body>
</html>
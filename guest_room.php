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
            <?php echo $settings_r['site_title'] ?>
        </div>

        <div class="form-title">
            Hostel Room Guest’s Registration Form
        </div>

        <div class="container">  
            <div class="class-row">
                <div class="class-lg-12 bg-white shadow-none p-4 mb-1 rounded">
                    <h5 class="mb-4">GUEST INFORMATION </h5>
                    
                    <?php

                    // Retrieve user data from session
                    $user_name = $_SESSION['uName'] ?? '';  // Use null coalescing operator for safety
                    $user_email = $_SESSION['uEmail'] ?? '';  // Default to empty string if the key doesn't exist
                    $user_address = $_SESSION['uAddress'] ?? '';
                    $user_contact = $_SESSION['uPhone'] ?? '';
                    $user_dob = $_SESSION['uDob'] ?? '';
                    ?>

                    <div class="form-group">
                    <label for="principal-guest-name">Principal Guest Name:</label>
                    <input type="text" id="principal-guest-name" name="principal-guest-name" value="<?php echo htmlspecialchars($user_name); ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="dob">Date of Birth:</label>
                        <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($user_dob); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail Address:</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_email); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($user_address); ?>" required>
                </div>

                <div class="form-group">
                    <label for="contact">Contact No.:</label>
                    <input type="number" id="contact" name="contact" value="<?php echo htmlspecialchars($user_contact); ?>" required>
                </div>
                </div>


                <?php
                    $room_quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1; 
                    ?>
                    <script>
                        var maxGuests = <?php echo $room_quantity; ?>; // Assign sa JavaScript variable
                    </script>

                <div class="class-lg-12 bg-white shadow-none p-4 rounded">
                <div id="guestAlert" style="color: red; font-weight: bold; margin-top: 10px;"></div>

                    <h5 class="mb-4">OTHER GUESTS </h5>
                    <table id="guestTable">
                        <tr>
                            <th class="center">No.</th>
                            <th>Name</th>
                            <th class="center">Age</th>
                            <th>Date of Birth</th>
                            <th class="center">Action</th>
                        </tr>
                        <tr>
                            <td class="center">1.</td>
                            <td class="center">
                                <input type="text" name="guests[1][name]" style="width: 100%;">
                            </td>
                            <td class="center">
                                <input type="text" name="guests[1][age]" style="width: 50px;" readonly>
                            </td>
                            <td class="center">
                                <input type="date" name="guests[1][dob]" style="width: 100%;" onchange="validateDOB(1)">
                            </td>
                            <td class="center">
                                <button type="button" onclick="deleteRow(this)">Delete</button>
                            </td>
                        </tr>
                    </table>

                    <button type="button" onclick="addGuestRow()">Add Guest</button>

                </div>



                

                <div class="class-lg-12 bg-white shadow-none p-4 mb-1 rounded">
                <?php if (!empty($error_message)): ?>
                                <div class="error-message" style="color: red; font-weight: bold; margin-bottom: 10px;">
                                    <?php echo $error_message; ?>
                                </div>
                            <?php endif; ?>
                            <div id="availability-message" style="margin-bottom: 10px;"></div>
                    <div class="form-row">
                        <div class="form-group">

                            <label for="arrival-date">Arrival Date:</label>
                            <input type="date" id="arrival-date" name="arrival-date"required>
                        </div>
                        <div class="form-group">
                            <label for="departure-date">Departure Date:</label>
                            <input type="date" id="departure-date" name="departure-date"required>
                        </div>
                    </div>




                        <div class="form-row">
                            <div class="form-group">
                                <label for="checkin-time">Check-In Time:</label>
                                <input type="time" id="checkin-time" name="checkin-time" value="14:00" readonly required>
                            </div>
                            <div class="form-group">
                                <label for="checkout-time">Check-Out Time:</label>
                                <input type="time" id="checkout-time" name="checkout-time" value="12:00" readonly required>
                            </div>
                        </div>



                    <?php
                        // Get the room name from the query parameter if it exists
                        $room_name = isset($_GET['room_name']) ? $_GET['room_name'] : '';
                        ?>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="room-type">Room Type:</label>
                                <input type="text" id="room-type" name="room-type" value="<?php echo htmlspecialchars($room_name); ?>" readonly>
                            </div>
                        </div>

                    <!-- Special Remarks -->
                    <div class="form-group">
                        <label for="remarks">Remarks/Special Arrangements:</label>
                        <textarea id="remarks" name="remarks" rows="3"></textarea>
                    </div>
                </div>

                <div class="class-lg-12 bg-white shadow-none p-4 mb-1 rounded">
                            <h5 class="mb-4 ">Data Privacy and Protection</h5>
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
                
            <!-- signiture -->
            <div>
                <label for="signature-draw">PRINCIPAL GUEST’S SIGNATURE:</label><br>
                <canvas id="signature-pad" class="signature-pad"></canvas><br>
                <button type="button" onclick="clearSignature()">Clear Signature</button>
                <input type="hidden" name="signature" id="signature-input">
                <div class="upload-section mb-4">
                    <label for="signature-upload">Or upload your signature file:</label>
                    <input type="file" id="signature-upload" name="signature-file" accept="image/*" onchange="handleFileUpload()">
                </div>
                <p id="error-message" style="display:none; color:red;">Please input a required information.</p>
            </div>
            <div class="submit-btn-container">
                <button class="btn text-white shadow-none custom-bg" type="submit" name="submitReservation">Submit</button>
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
            HOSTEL ROOM GUIDELINES
        </div>

        <div class="bg-white shadow-none p-4 mb-1 rounded">
            <ol class="guidelines-list">
            <li>BatStateU Hostel is a non-smoking area</li>
                    <li>Standard Check-in time at 2:00 pm and 12:00 noon check out time.</li>
                    <li>The hostel is located at BatStateU ARASOF - Nasugbu Campus. Maintaining good relationships with faculty and students must be observed. 
                        Be generally mindful by their presence as they move around the building.</li>
                    <li>Toned-down sounds between 7 AM until 6 PM are observed in consideration for the faculty and students during class hours.</li>
                    <li>No Curfew administered for all the guests, however perceive not to disturb others upon returning to the Hostel late at night</li>
                    <li>Hostel Laundry Service for Php 100.00 per kilogram, inclusive of powder detergent w/ color protection and fabric softener. Housekeeping to assist with laundry provided with laundry bag</li>
                    <li>Trash Bins are placed around the Hostel. Proper throwing of trash helps us maintain the cleanliness of the facilities for the guests as well as for the faculty and students</li>
                    <li>Turning off the lights and air-conditioning as well as the faucet before leaving the Hostel room will help us conserve energy and water</li>
                    <li>BatStateU Hostel is not liable for any lost or damage of guest’s personal belongings.</li>
                    <li>Room Keys can be deposited at the reception. Any lost key will be charged accordingly.</li>
                    <li>Incidental charges will apply for any loss or damages at the Hostel property during the guest’s stay.
                         Settlement must be done before check-out/departure and must be settled through cash.</li>
                    <li>The management reserves the right to refuse entry/stay to individuals violating Hotel policies and guidelines.</li>
                    <li>Hostel Housekeeping staff is authorized to enter your room with or without guests inside for a housekeeping operation</li>
            </ol>
            
            <div class="prohibited-title">PROHIBITED ACTS</div>
            <ul class="prohibited-list">
                <!-- Prohibited acts list -->
                <li>Uncooked foods and cooking inside the Hostel room of prohibited.</li>
                    <li>Deadly weapons and illegal drugs are STRICTLY PROHIBITED inside the hostel</li>
                    <li>Drinking inside the Hostel room is not allowed. Hostel Bar on the ground floor can be used for any alcoholic beverage consumption</li>
                    <li>Pets are not allowed inside the property.</li>
                    <li>Only registered guests are allowed to stay in the Hostel room</li>
            </ul>
            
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


//Calutaltinng age and shoiw automatik of age

function calculateAge(index) {
        const dobInput = document.querySelector(`input[name="guests[${index}][dob]"]`);
        const ageInput = document.querySelector(`input[name="guests[${index}][age]"]`);

        if (dobInput && ageInput) {
            const dob = new Date(dobInput.value);
            const today = new Date();

            if (!isNaN(dob.getTime())) { // Check if the date is valid
                let age = today.getFullYear() - dob.getFullYear();
                const monthDifference = today.getMonth() - dob.getMonth();
                const dayDifference = today.getDate() - dob.getDate();

                // Adjust age if the birthday hasn't occurred yet this year
                if (monthDifference < 0 || (monthDifference === 0 && dayDifference < 0)) {
                    age--;
                }

                ageInput.value = age > 0 ? age : 0; // Set age to 0 if it's negative
            } else {
                ageInput.value = ''; // Clear the age if the date is invalid
            }
        }
    }

    function validateDOB(index) {
        const dobInput = document.querySelector(`input[name="guests[${index}][dob]"]`);
        const dob = new Date(dobInput.value);
        const today = new Date();

        // Prevent today's or future dates
        if (dob > today) {
            alert('warning',"The date of birth cannot be today or a future date.");
            dobInput.value = ''; // Clear the invalid date
        } else {
            calculateAge(index); // Proceed to calculate age if valid
        }
    }



function addGuestRow() {
    const table = document.getElementById("guestTable");
    const rowCount = table.rows.length - 1; // Exclude header row

    if (rowCount >= maxGuests) {
        document.getElementById("guestAlert").innerText = "You have reached the maximum number of guests allowed.";
        return;
    }

    const newRow = table.insertRow(rowCount + 1);
    newRow.innerHTML = `
        <td class="center">${rowCount + 1}.</td>
        <td class="center">
            <input type="text" name="guests[${rowCount + 1}][name]" style="width: 100%;">
        </td>
        <td class="center">
            <input type="text" name="guests[${rowCount + 1}][age]" style="width: 50px;" readonly>
        </td>
        <td class="center">
            <input type="date" name="guests[${rowCount + 1}][dob]" style="width: 100%;" onchange="validateDOB(${rowCount + 1})">
        </td>
        <td class="center">
            <button type="button" onclick="deleteRow(this)">Delete</button>
        </td>
    `;
}



function deleteRow(button) {
    const row = button.parentNode.parentNode;
    row.parentNode.removeChild(row);

    // Update guest count and remove alert message if guests are below max limit
    const table = document.getElementById("guestTable");
    const rows = table.querySelectorAll("tr");

    for (let i = 1; i < rows.length; i++) { // Skip header row
        const cells = rows[i].children;
        cells[0].textContent = `${i}.`; // Update row number
        cells[1].querySelector('input').name = `guests[${i}][name]`;
        cells[2].querySelector('input').name = `guests[${i}][age]`;
        const dobInput = cells[3].querySelector('input');
        dobInput.name = `guests[${i}][dob]`;
        dobInput.setAttribute("onchange", `validateDOB(${i})`);
    }

    if (rows.length - 1 < maxGuests) {
        document.getElementById("guestAlert").innerText = ""; // Remove alert if below max
    }
}




    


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

    alert('warning','Please acknowledge the guidelines by checking the box.');

  }
}





///for signiture pasd 

      const canvas = document.getElementById('signature-pad');
        const ctx = canvas.getContext('2d');
        const signatureInput = document.getElementById('signature-input');
        const uploadInput = document.getElementById('signature-upload');
        const errorMessage = document.getElementById('error-message');
        let drawing = false;

        // Set canvas dimensions
        canvas.width = 300;
        canvas.height = 150;

        // Mouse events
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mousemove', draw);

        // Touch events
        canvas.addEventListener('touchstart', startDrawing);
        canvas.addEventListener('touchend', stopDrawing);
        canvas.addEventListener('touchmove', draw);

        function startDrawing(event) {
            drawing = true;
            ctx.beginPath();
            ctx.moveTo(getX(event), getY(event));
        }

        function stopDrawing() {
            if (drawing) {
                drawing = false;
                ctx.closePath();
                updateSignatureInput();
                toggleUpload();
            }
        }

        function draw(event) {
            if (!drawing) return;
            ctx.lineTo(getX(event), getY(event));
            ctx.stroke();
        }

        function getX(event) {
            const rect = canvas.getBoundingClientRect();
            return event.clientX - rect.left || event.touches[0].clientX - rect.left;
        }

        function getY(event) {
            const rect = canvas.getBoundingClientRect();
            return event.clientY - rect.top || event.touches[0].clientY - rect.top;
        }

        

        // function updateSignatureInput() {
        //     // Convert canvas to data URL and store in hidden input
        //     signatureInput.value = canvas.toDataURL();
        // }


        function toggleUpload() {
            if (signatureInput.value) {
                uploadInput.disabled = true;
            } else {
                uploadInput.disabled = false;
            }
        }



                    // Convert canvas to Base64 and store in hidden input
            function updateSignatureInput() {
                const canvas = document.getElementById('signature-pad');
                const signatureInput = document.getElementById('signature-input');
                if (canvas) {
                    signatureInput.value = canvas.toDataURL('image/png');
                }
            }

            // Clear the canvas and reset hidden input
            function clearSignature() {
                const canvas = document.getElementById('signature-pad');
                const context = canvas.getContext('2d');
                context.clearRect(0, 0, canvas.width, canvas.height);
                document.getElementById('signature-input').value = ''; // Clear hidden input
            }

            // Handle file upload and disable drawing if a file is uploaded
            function handleFileUpload() {
                const fileInput = document.getElementById('signature-upload');
                const canvas = document.getElementById('signature-pad');
                const signatureInput = document.getElementById('signature-input');
                const context = canvas.getContext('2d');

                if (fileInput.files && fileInput.files[0]) {
                    signatureInput.value = ''; // Clear the canvas value
                    context.clearRect(0, 0, canvas.width, canvas.height); // Clear the canvas
                }
            }

            // Attach form submit event to ensure proper handling
            document.getElementById('guestFormss').addEventListener('submit', function () {
                const fileInput = document.getElementById('signature-upload');
                const signatureInput = document.getElementById('signature-input');

                // If no file is uploaded, save canvas signature
                if (!fileInput.files.length) {
                    updateSignatureInput();
                }
            });


            document.getElementById('arrival-date').addEventListener('change', checkDateAvailability);
document.getElementById('departure-date').addEventListener('change', checkDateAvailability);

function checkDateAvailability() {
    const arrivalDate = document.getElementById('arrival-date').value;
    const departureDate = document.getElementById('departure-date').value;
    const roomType = document.getElementById('room-type').value;

    if (arrivalDate && departureDate && roomType) {
        fetch('check_availability.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ arrival_date: arrivalDate, departure_date: departureDate, room_type: roomType })
        })
        .then(response => response.json())
        .then(data => {
            const messageContainer = document.getElementById('availability-message');
            if (data.available) {
                messageContainer.textContent = "The selected dates are available.";
                messageContainer.style.color = "green";
            } else {
                messageContainer.textContent = "The selected dates are not available. Please choose another date.";
                messageContainer.style.color = "red";
            }
        })
        .catch(error => console.error('Error:', error));
    }
}



</script>
<script src="script/guest_room.js"></script>


<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hostelweb";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>

<?php
if (isset($_POST['submitReservation'])) {
    try {
            $arrival_date = $_POST['arrival-date'];
            $departure_date = $_POST['departure-date'];
            $room_type = $_POST['room-type'];
    
            // Check for date overlaps
            $sql = "SELECT * FROM room_reservation 
                    WHERE room_type = :room_type 
                      AND (
                        (:arrival_date BETWEEN arrival_date AND departure_date) OR
                        (:departure_date BETWEEN arrival_date AND departure_date) OR
                        (arrival_date BETWEEN :arrival_date AND :departure_date)
                      )";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':room_type', $room_type);
            $stmt->bindParam(':arrival_date', $arrival_date);
            $stmt->bindParam(':departure_date', $departure_date);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $error_message = "The selected dates overlap with an existing booking. Please choose a different date.";
            } else {

        $conn->beginTransaction(); // Start transaction

        // Handle Signature (either from canvas or file upload)
        $signature_path = ''; // Default empty if no file or canvas signature provided
        $upload_dir = UPLOAD_IMAGE_PATH . SIGNATURE_FOLDER; // Ensure these constants are defined

        // Ensure directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Check if a file is uploaded
        if (isset($_FILES['signature-file']) && $_FILES['signature-file']['error'] === UPLOAD_ERR_OK) {
            // Get file details
            $file_tmp = $_FILES['signature-file']['tmp_name'];
            $file_name = $_FILES['signature-file']['name'];
            $file_type = mime_content_type($file_tmp);
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];

            // Validate file type
            if (!in_array($file_type, $allowed_types)) {
                throw new Exception("Invalid file type for signature. Only JPEG, PNG, and GIF are allowed.");
            }

            // Generate a unique name for the file
            $unique_name = time() . '_' . $file_name;
            $destination = $upload_dir . $unique_name;

            // Move the uploaded file
            if (move_uploaded_file($file_tmp, $destination)) {
                $signature_path = SIGNATURE_IMG_PATH . $unique_name; // Set public URL for the database
            } else {
                throw new Exception("Failed to upload the signature file.");
            }
        } elseif (!empty($_POST['signature'])) {
            // Handle Base64 canvas signature
            $base64_string = $_POST['signature'];
            $image_parts = explode(";base64,", $base64_string);

            if (count($image_parts) === 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $unique_name = time() . "_signature.png"; // Unique file name
                $file_path = $upload_dir . $unique_name;

                // Save the image file
                if (file_put_contents($file_path, $image_base64)) {
                    $signature_path = SIGNATURE_IMG_PATH . $unique_name; // Set public URL for the database
                } else {
                    throw new Exception("Failed to save the signature image.");
                }
            }
        }

        // Insert the principal guest's data into room_reservation
        $sql = "INSERT INTO room_reservation 
                (user_id,principal_guest_name, dob, email, address, contact, arrival_date, departure_date, checkin_time, checkout_time, room_type, remarks, signature, status) 
                VALUES (:user_id,:principal_guest_name, :dob, :email, :address, :contact, :arrival_date, :departure_date, :checkin_time, :checkout_time, :room_type, :remarks, :signature, :status)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':user_id', $_SESSION['uId']);
        $stmt->bindParam(':principal_guest_name', $_POST['principal-guest-name']);
        $stmt->bindParam(':dob', $_POST['dob']);
        $stmt->bindParam(':email', $_POST['email']);
        $stmt->bindParam(':address', $_POST['address']);
        $stmt->bindParam(':contact', $_POST['contact']);
        $stmt->bindParam(':arrival_date', $_POST['arrival-date']);
        $stmt->bindParam(':departure_date', $_POST['departure-date']);
        $stmt->bindParam(':checkin_time', $_POST['checkin-time']);
        $stmt->bindParam(':checkout_time', $_POST['checkout-time']);
        $stmt->bindParam(':room_type', $_POST['room-type']);
        $stmt->bindParam(':remarks', $_POST['remarks']);
        $stmt->bindParam(':signature', $signature_path); // Use the file path here
        $stmt->bindParam(':status', $status);
        $status = 'Pending'; // Default status
        
        $stmt->execute();
        $reservation_id = $conn->lastInsertId();

        // Generate booking number
        $booking_no = "GM RES-" . date('Ymd') . "-" . $reservation_id;

        // Update reservation with booking number
        $sql_update = "UPDATE room_reservation SET booking_no = :booking_no WHERE id = :reservation_id";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bindParam(':booking_no', $booking_no);
        $stmt_update->bindParam(':reservation_id', $reservation_id);
        $stmt_update->execute();

        // Insert the other guests into room_guests
        if (isset($_POST['guests']) && is_array($_POST['guests'])) {
            $sql = "INSERT INTO room_guests (reservation_id, guest_name, dob, age) VALUES (:reservation_id, :guest_name, :dob, :age)";
            $stmt = $conn->prepare($sql);
            
            foreach ($_POST['guests'] as $guest) {
                $stmt->bindParam(':reservation_id', $reservation_id);
                $stmt->bindParam(':guest_name', $guest['name']);
                $stmt->bindParam(':dob', $guest['dob']);
                $stmt->bindParam(':age', $guest['age']);
                $stmt->execute();
            }
        }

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
                    $source_table = 'room_reservation'; // Since this is a room reservation
                    $stmt_notification_admin->execute();



    
        $conn->commit(); // Commit transaction
        header("Location: confirmation.php?booking_no=" . urlencode($booking_no));
        exit();
    }
    } catch (Exception $e) {
        $conn->rollBack(); // Rollback transaction on error
        echo "Failed to add reservation: " . $e->getMessage();
    }
}
?>

  
    </body>
</html>
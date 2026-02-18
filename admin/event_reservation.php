<?php 
   require ('inc/essentials.php');
   require ('inc/db_config.php');
   adminLogin();
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel Rooms</title>
    <?php require ('inc/link.php'); ?>
</head>


<body class="bg-ligth">
    
<?php require('inc/header.php');
$contact_q = "SELECT * FROM `contact_details` WHERE `sr_no`=?";
$settings_q = "SELECT * FROM `settings` WHERE `sr_no`=?";
$values = [1];
$contact_r = mysqli_fetch_assoc(select($contact_q,$values,'i'));
$settings_r = mysqli_fetch_assoc(select($settings_q,$values,'i'));
?>



<div class="container-fluid" id="main-content">
    <div class="row">
    <style>
    .content-wrapper {
    margin-top: calc(50px + 1rem); /* 50px = taas ng header, adjust as needed */
}
</style>
    <div class="col-lg-10 ms-auto p-5 overflow-hidden content-wrapper">
            <h3 class="mb-4">FUNCTION ROOM RESERVATION</h3>
            
                    <!-- Filter Section -->
                    <div class="container-fluid mb-3">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                            <h5 class="mb-2 mb-md-0">Filters</h5>
                            <button id="resetFilters" class="btn btn-danger px-4 py-2 rounded-pill shadow">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </button>
                        </div>
                    </div>

                    <div class="container-fluid mb-3">
                        <div class="row g-2 mt-2 row-cols-1 row-cols-md-2 row-cols-lg-3">
                            <!-- Search Filter -->
                            <div class="col">
                                <input type="text" id="searchFilter" class="form-control shadow w-100" 
                                    placeholder="🔍 Search EV RESERV NO, Function No., Full Name, User Type...">
                            </div>
                            <!-- Payment Status Filter
                            <div class="col">
                                <select id="paymentStatusFilter" class="form-control shadow w-100">
                                    <option value="">All Payment Status</option>
                                    <option value="PAID">💰 PAID</option>
                                    <option value="UNPAID">❌ UNPAID</option>
                                </select>
                            </div> -->
                            <!-- Status Filter -->
                            <div class="col">
                                <select id="statusFilter" class="form-control shadow w-100">
                                    <option value="">All Status</option>
                                    <option value="Approved">✅ Approved</option>
                                    <option value="Canceled">❌ Canceled</option>
                                </select>
                            </div>

                                    <!-- Archive Filter + Reset Button (Grouped Together) -->
                                    <div class="d-flex gap-2 align-items-center">
                                        <select id="archiveFilter" class="form-control">
                                            <option value="">Date Filter</option>
                                            <option value="7">📅 Last Week</option>
                                            <option value="30">📅 Last Month</option>
                                            <option value="365">📅 Last Year</option>
                                            <option value="custom">📅 Custom Date</option>
                                        </select>

                                        <div id="customDateContainer" style="display: none; gap: 5px; align-items: center;">
                                            <input type="date" id="startDate" class="form-control">
                                            <input type="date" id="endDate" class="form-control">
                                        </div>


                                </div>

                        </div>
                    </div>


            <!-- table for types of rooms -->
            <div class="card border-0 shadow mb-4">
    <div class="card-body">
        <?php
        $sql = "SELECT r.*, ur.client_type FROM reservations r JOIN user_reg ur ON r.user_id = ur.id";
        $result = mysqli_query($con, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            echo '<div class="table-responsive-md" style="overflow-y: scroll;">
                <table class="table table-hover table-bordered" id="reservationTable">
                    <thead>
                        <tr style="background-color: #b22234; color: #FFFFFF;">
                            <th>EV RESERV NO.</th>
                            <th>Function No.</th>
                            <th>Full Name</th>
                            <th>User Type</th>
                            <th>Department</th>
                            <th>Room Type</th>
                            <th>Status</th>
                            <th>Payment Status</th>
                            <th>Attachment</th>
                            <th>Date Submitted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>';
            while ($row = mysqli_fetch_assoc($result)) {
                // Status dropdown
                $statusDropdown = '<select class="status-dropdown form-control" data-id="'.$row['id'].'">';
                if ($row['status'] == "Pending" || empty($row['status'])) {
                    $statusDropdown .= "<option value='' selected>-- Select Status --</option>";
                }
                foreach (["Approved" => "✅ Approved", "Canceled" => "❌ Canceled"] as $value => $label) {
                    $selected = ($row['status'] == $value) ? 'selected' : '';
                    $statusDropdown .= "<option value='$value' $selected>$label</option>";
                }
                $statusDropdown .= '</select>';

                // Payment status dropdown (only for external users)
                if ($row['client_type'] != 'internal') {
                    $paymentStatusDropdown = '<select class="payment-status-dropdown form-control" data-id="'.$row['id'].'">';
                    foreach (["PAID" => "💰 PAID", "UNPAID" => "❌ UNPAID"] as $value => $label) {
                        $selected = ($row['payment_status'] == $value) ? 'selected' : '';
                        $paymentStatusDropdown .= "<option value='$value' $selected>$label</option>";
                    }
                    $paymentStatusDropdown .= '</select>';
                } else {
                    $paymentStatusDropdown = 'N/A'; // Internal users do not see the dropdown
                }

                // Attachment button (only for external users)
                if ($row['client_type'] != 'internal') {
                    $attachment = !empty($row['attachment']) ? "<button class='btn btn-info btn-sm' onclick=\"viewAttachment('" . SITE_URL . "images/attachments/" . $row['attachment'] . "')\">View</button>" : "No Attachment";
                } else {
                    $attachment = 'N/A'; // Internal users do not see attachments
                }

                $formattedDate = date("F d Y", strtotime($row['created_at']));

                echo "<tr data-id='{$row['id']}'
                        data-function-no='{$row['function_no']}'
                        data-date='{$row['date']}'
                        data-full-name='{$row['full_name']}'
                        data-department='{$row['department']}'
                        data-contact='{$row['contact']}'
                        data-room-type='{$row['room_type']}'
                        data-status='{$row['status']}'
                        data-purpose='{$row['purpose']}'
                        data-email='{$row['email']}'
                        data-event-name='{$row['event_name']}'
                        data-doe='{$row['doe']}'
                        data-toe='{$row['toe']}'
                        data-end_of_event='{$row['end_of_event']}'
                        data-nop='{$row['nop']}'
                        data-vsetup='{$row['vsetup']}'
                        data-remarks='{$row['remarks']}'
                        data-miscellaneous='{$row['miscellaneous']}'
                        data-banquet-type='{$row['banquet_type']}'>
                        <td>{$row['booking_no']}</td>
                        <td>{$row['function_no']}</td>
                        <td>{$row['full_name']}</td>
                        <td>{$row['client_type']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['room_type']}</td>
                        <td>{$statusDropdown}</td>
                        <td>{$paymentStatusDropdown}</td>
                        <td>{$attachment}</td>
                        <td>{$formattedDate}</td>
                        <td class='action-buttons'>
                            <button class='delete btn btn-danger' onclick='deleteReservation({$row['id']})'>Delete <i class='bi bi-trash'></i></button>
                            <button type='button' class='btn btn-primary' onclick='printReservation({$row['id']})'>Print <i class='bi bi-printer-fill'></i></button>
                        </td>
                    </tr>";
            }
            echo '</tbody></table></div>';
        } else {
            echo "<div class='alert alert-warning'>No reservations found.</div>";
        }
        ?>
    </div>
</div>




        </div>
    </div>
</div>




<script>
    document.getElementById("searchFilter").addEventListener("keyup", function() {
        let filter = this.value.toLowerCase();
        document.querySelectorAll("#reservationTable tbody tr").forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
        });
    });
    
    document.getElementById("statusFilter").addEventListener("change", function() {
        let filter = this.value;
        document.querySelectorAll("#reservationTable tbody tr").forEach(row => {
            let status = row.cells[6].querySelector("select").value;
            row.style.display = (filter === "" || status === filter) ? "" : "none";
        });
    });
    
    // document.getElementById("paymentStatusFilter").addEventListener("change", function() {
    //     let filter = this.value;
    //     document.querySelectorAll("#reservationTable tbody tr").forEach(row => {
    //         let paymentStatus = row.cells[7].querySelector("select").value;
    //         row.style.display = (filter === "" || paymentStatus === filter) ? "" : "none";
    //     });
    // });
    
    document.getElementById("resetFilters").addEventListener("click", function() {
        document.querySelectorAll("#searchFilter, #paymentStatusFilter, #statusFilter,#archiveFilter").forEach(input => input.value = "");
        document.querySelectorAll("#reservationTable tbody tr").forEach(row => row.style.display = "");
    });


    document.getElementById("archiveFilter").addEventListener("change", function() {
    const filterValue = this.value;
    const customDateContainer = document.getElementById("customDateContainer");
    const startDate = document.getElementById("startDate");
    const endDate = document.getElementById("endDate");

    // Show or hide the custom date inputs
    if (filterValue === "custom") {
        customDateContainer.style.display = "flex";
    } else {
        customDateContainer.style.display = "none";
    }

    // Filter based on selected value (Last Week, Last Month, etc.)
    document.querySelectorAll("#reservationTable tbody tr").forEach(row => {
        const reservationDate = new Date(row.getAttribute("data-date"));
        const currentDate = new Date();
        let showRow = true;

        if (filterValue === "7") { // Last Week
            const lastWeek = new Date();
            lastWeek.setDate(currentDate.getDate() - 7);
            showRow = reservationDate >= lastWeek;
        } else if (filterValue === "30") { // Last Month
            const lastMonth = new Date();
            lastMonth.setMonth(currentDate.getMonth() - 1);
            showRow = reservationDate >= lastMonth;
        } else if (filterValue === "365") { // Last Year
            const lastYear = new Date();
            lastYear.setFullYear(currentDate.getFullYear() - 1);
            showRow = reservationDate >= lastYear;
        }

        if (filterValue !== "custom" && !showRow) {
            row.style.display = "none";
        } else {
            row.style.display = "";
        }
    });
});

document.getElementById("startDate").addEventListener("change", filterByDate);
document.getElementById("endDate").addEventListener("change", filterByDate);

function filterByDate() {
    const startDate = document.getElementById("startDate").value;
    const endDate = document.getElementById("endDate").value;
    
    if (startDate && endDate) {
        document.querySelectorAll("#reservationTable tbody tr").forEach(row => {
            const reservationDate = new Date(row.getAttribute("data-date"));
            const start = new Date(startDate);
            const end = new Date(endDate);

            // Check if reservation date is within custom range
            if (reservationDate >= start && reservationDate <= end) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }
}


// Reset Filters
document.getElementById("resetFilters").addEventListener("click", function() {
    document.getElementById("searchFilter").value = "";
    document.getElementById("statusFilter").value = "";
    document.getElementById("archiveFilter").value = "";
    document.getElementById("startDate").value = "";
    document.getElementById("endDate").value = "";

    let rows = document.querySelectorAll("#reservationTable tbody tr");
    rows.forEach(row => {
        row.style.display = "";
    });

    // Hide custom date inputs on reset
    document.getElementById("customDateContainer").style.display = "none";
});

</script>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Include Popper.js (for tooltips, popovers, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</head>







<!-- View Attachment Modal -->
<div class="modal fade  " id="attachmentModal" tabindex="-1" aria-labelledby="attachmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="attachmentModalLabel">Attachment Preview</h5>
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <iframe id="attachmentFrame" src="" width="100%" height="500px"></iframe>
            </div>
        </div>
    </div>
</div>

<!-- View Attachment Script -->
<script>
function viewAttachment(filePath) {
    document.getElementById('attachmentFrame').src = filePath;
    var attachmentModal = new bootstrap.Modal(document.getElementById('attachmentModal'));
    attachmentModal.show();
}
</script>




<!-- update status -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Update status
    $('.status-dropdown').change(function() {
        var id = $(this).data('id');
        var status = $(this).val();

        $.ajax({
            url: 'ajax/update_event_status.php',
            type: 'POST',
            data: { id: id, status: status },
            success: function(response) {
                alert('success',response);
            }
        });
    });

    // Update payment status
    $('.payment-status-dropdown').change(function() {
        var id = $(this).data('id');
        var payment_status = $(this).val();

        $.ajax({
            url: 'ajax/update_event_status.php',
            type: 'POST',
            data: { id: id, payment_status: payment_status },
            success: function(response) {
                alert('success',response);
            }
        });
    });
});
</script>




 

        <!-- Delete Modal -->
         <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Delete Reservation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this reservation?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Close</button>
                    <button type="button" class="btn btn-danger" id="deleteConfirmBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>
        



    
<!-- Print Modal -->
<div class="modal fade" id="printModal" tabindex="-1" aria-labelledby="printModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="printModalLabel">Print Reservation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="printContent">
                <!-- Print content will be dynamically inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printDiv('printContent')">Print</button>
            </div>
        </div>
    </div>
</div>



    <script>



// DELETE A MODAL

//delete reservation
function deleteReservation(id) {
    $('#deleteConfirmBtn').attr('data-id', id);
    $('#deleteModal').modal('show');
}

$(document).on('click', '#deleteConfirmBtn', function() {
    var id = $(this).attr('data-id');
    
    var formData = new FormData();
    formData.append('id', id);
    formData.append('delete', 'true');

    fetch('event_reservation.php', {
        method: 'POST',
        body: formData
    }).then(response => response.text())
    .then(data => {
        if (data.includes("Room reservation deleted successfully!")) {
            alert('success', "Room reservation deleted successfully!");
            $('#deleteModal').modal('hide');
            location.reload(); // Reload the page to see changes
        } else {
            alert("Error: " + data);
        }
    }).catch(error => {
        console.error('Error:', error);
        alert("An error occurred. Please try again.");
    });
});






function closeModal() {
    $('#printModal').modal('hide');
    $('#editModal').modal('hide');
    $('#deleteModal').modal('hide');
}


function printDiv(contentId) {
    const printContent = document.getElementById(contentId).innerHTML;
    const originalContent = document.body.innerHTML;

    // Prepare the printable content
    document.body.innerHTML = `
        <div style="width: 100%; margin: auto; max-width: 800px;">
            ${printContent}
        </div>
    `;

    // Apply print settings
    window.print();

    // Restore the original content
    document.body.innerHTML = originalContent;

    // Rebind modal and events
    location.reload();
}


      
function printReservation(id) {
    // Fetch the reservation row based on data-id attribute
    const row = document.querySelector(`[data-id='${id}']`);
    if (!row) {
        console.error('Row not found for ID: ' + id);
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
   const departmentLabel = "<?php echo isset($_SESSION['user_type'])
    && $_SESSION['user_type'] === 'external' ? 'ORGANIZATION/COMPANY:' : 'DEPARTMENT/COLLEGE:';  ?>";

var siteTitle = "<?php echo $settings_r['site_title']; ?>";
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


            </style>
            <div class="header">
                <img src="../images/form/BSU.png" alt="University Logo" class="header-logo">
                <div class="university-info">
                    <p>
                        Republic of the Philippines<br>
                        <strong>BATANGAS STATE UNIVERSITY</strong><br>
                        ARASOF-Nasugbu<br>
                        Nasugbu, Batangas
                    </p>
                </div>
                <img src="../images/form/hostel.jpg" alt="Hostel Image" class="hostel-image">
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

    document.getElementById('printContent').innerHTML = printContent;
    $('#printModal').modal('show');
}




</script>



    <?php require ('inc/script.php'); ?>


    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['edit'])) {
            // Capture form data
            $id = $_POST['id'];
            $full_name = $_POST['full-name'];
            $department = $_POST['department'];
            $purpose = $_POST['purpose'];
            $room_type = $_POST['room-type'];
            $event_name = $_POST['event-name'];
            $doe = $_POST['doe'];
            $toe = $_POST['toe'];
            $end_of_event = $_POST['end_of_event'];
            $nop = $_POST['nop'];
            $vsetup = $_POST['vsetup'];
            $email = $_POST['email'];
            $contact = $_POST['contact'];
            $remarks = $_POST['remarks'];
            $miscellaneous = $_POST['miscellaneous'];
            $banquet_type = $_POST['banquet-type'];
            $status = $_POST['status'];
            $payment_status = $_POST['payment_status'];

            // Get the current reservation details
            $sql = "SELECT booking_no, status, payment_status, user_id FROM reservations WHERE id = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            // Update query
            $update_sql = "UPDATE reservations SET 
                            full_name = ?, department = ?, purpose = ?, room_type = ?, 
                            event_name = ?, doe = ?, toe = ?, end_of_event =?, nop = ?, vsetup = ?, email = ?, 
                            contact = ?, remarks = ?, miscellaneous = ?, banquet_type = ?, status = ?, payment_status = ?
                            WHERE id = ?";

            // Prepare the statement for updating
            $stmt = $con->prepare($update_sql);
            if ($stmt->execute([$full_name, $department, $purpose, $room_type, $event_name, 
                                $doe, $toe, $end_of_event, $nop, $vsetup, $email, $contact, $remarks, 
                                $miscellaneous, $banquet_type, $status, $payment_status, $id])) {

                echo "Room reservation updated successfully!";

                // Prepare notification messages for status change
                if ($status != $row['status']) {
                    // Define color for status
                    $status_color = '';
                    switch ($status) {
                        case 'Pending':
                            $status_color = 'blue';
                            break;
                        case 'Approved':
                            $status_color = 'green';
                            break;
                        case 'Denied':
                            $status_color = 'red';
                            break;
                        case 'Canceled':
                          $status_color = 'gray';
                          break;
                        default:
                            $status_color = 'black'; // Default color
                    }

                    $status_message = "Your reservation with Booking No. {$row['booking_no']} has been updated. Status changed to: <span style='color: $status_color;'>$status</span>";

                    // Insert notification for status change
                    $notif_sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
                    $notif_stmt = $con->prepare($notif_sql);
                    $notif_stmt->bind_param("is", $row['user_id'], $status_message);
                    $notif_stmt->execute();
                }

                // Prepare notification messages for payment status change
                if ($payment_status != $row['payment_status']) {
                    // Define color for payment status
                    $payment_color = '';
                    switch ($payment_status) {
                        case 'UNPAID':
                            $payment_color = 'red';
                            break;
                        case 'PAID':
                            $payment_color = 'green';
                            break;
                        default:
                            $payment_color = 'black'; // Default color
                    }

                    $payment_message = "Your reservation with Booking No. {$row['booking_no']} has been updated. Payment status updated to: <span style='color: $payment_color;'>$payment_status</span>";

                    // Insert notification for payment status change
                    $notif_sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
                    $notif_stmt = $con->prepare($notif_sql);
                    $notif_stmt->bind_param("is", $row['user_id'], $payment_message);
                    $notif_stmt->execute();
                }

            } else {
                echo "Error: Could not update the reservation.";
            }
        }elseif (isset($_POST['delete'])) {
            $id = $_POST['id'];

            // Use mysqli connection for delete operation
            $sql = "DELETE FROM reservations WHERE id = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Room reservation deleted successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error: Could not delete the reservation.']);
            }
        }
    }
?>




  
</body>
</html>
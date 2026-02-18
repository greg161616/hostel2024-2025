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
            <h3 class="mb-4">GUEST ROOM RESERVATION</h3>
            
            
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
                                    placeholder="🔍 Search RESERV NO, Principal Guest Name, User Type, Room Type...">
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



            <!-- Table for guest room reservation -->
            <?php if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'external'): ?>
    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            <?php
                $startDate = isset($_GET['startDate']) ? $_GET['startDate'] : null;
                $endDate = isset($_GET['endDate']) ? $_GET['endDate'] : null;
                $dateFilter = "";

                if ($startDate && $endDate) {
                    $dateFilter = "AND rr.created_at BETWEEN '$startDate' AND '$endDate'";
                } elseif ($startDate) {
                    $dateFilter = "AND rr.created_at >= '$startDate'";
                } elseif ($endDate) {
                    $dateFilter = "AND rr.created_at <= '$endDate'";
                }

                $sql = "SELECT rr.*, ur.client_type, rr.created_at FROM room_reservation rr 
                        JOIN user_reg ur ON rr.user_id = ur.id
                        $dateFilter";
                $result = mysqli_query($con, $sql);

                if ($result && mysqli_num_rows($result) > 0) {
                    echo '<div class="table-responsive-md" style="overflow-y: scroll;">
                        <table class="table table-hover table-bordered" id="reservationTable">
                            <thead>
                                <tr style="background-color: #b22234; color: #FFFFFF;">
                                    <th>RM RESERV NO.</th>
                                    <th>Principal Guest Name</th>
                                    <th>User Type</th>
                                    <th>Address</th>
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
                        // Status dropdown (removes "Pending" and forces selection)
                        $statusDropdown = '<select class="status-dropdown form-control" data-id="'.$row['id'].'">';
                        $statusDropdown .= "<option value='' disabled selected>-- Select Status --</option>";
                        foreach (["Approved" => "✅ Approved",  "Canceled" => "❌ Canceled"] as $value => $label) {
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
                            $paymentStatusDropdown = 'N/A';  // For internal users, hide the dropdown
                        }

                        // Attachment button (only for external users)
                        if ($row['client_type'] != 'internal') {
                            $attachment = !empty($row['attachment']) 
                                ? "<button class='btn btn-info btn-sm' onclick=\"viewAttachment('" . SITE_URL . "images/attachments/" . $row['attachment'] . "')\">View</button>" 
                                : "No Attachment";
                        } else {
                            $attachment = 'N/A';  // For internal users, display N/A
                        }

                        $formattedDate = date("F d Y", strtotime($row['created_at']));

                        echo "<tr data-id='{$row['id']}'
                            data-principal-guest-name='{$row['principal_guest_name']}'
                            data-dob='{$row['dob']}'
                            data-address='{$row['address']}'
                            data-contact='{$row['contact']}'
                            data-room-type='{$row['room_type']}'
                            data-status='{$row['status']}'
                            data-email='{$row['email']}'
                            data-arrival-date='{$row['arrival_date']}'
                            data-departure-date='{$row['departure_date']}'
                            data-checkin-time='{$row['checkin_time']}'
                            data-checkout-time='{$row['checkout_time']}'
                            data-remarks='{$row['remarks']}'
                            data-signature='{$row['signature']}'>
                            <td>{$row['booking_no']}</td>
                            <td>{$row['principal_guest_name']}</td>
                            <td>{$row['client_type']}</td>
                            <td>{$row['address']}</td>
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
<?php endif; ?>



        </div>
    </div>
</div>



<script>
    document.getElementById("searchFilter").addEventListener("keyup", function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll("#reservationTable tbody tr");
        rows.forEach(row => {
            let bookingNo = row.cells[0].textContent.toLowerCase();
            let guestName = row.cells[1].textContent.toLowerCase();
            let userType = row.cells[2].textContent.toLowerCase();
            let roomType = row.cells[4].textContent.toLowerCase();
            if (bookingNo.includes(filter) || guestName.includes(filter) || userType.includes(filter) || roomType.includes(filter)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });

    document.getElementById("statusFilter").addEventListener("change", function() {
        let filter = this.value;
        let rows = document.querySelectorAll("#reservationTable tbody tr");
        rows.forEach(row => {
            let statusValue = row.cells[5].querySelector("select").value;
            row.style.display = (filter === "" || statusValue === filter) ? "" : "none";
        });
    });

    // document.getElementById("paymentStatusFilter").addEventListener("change", function() {
    //     let filter = this.value;
    //     let rows = document.querySelectorAll("#reservationTable tbody tr");
    //     rows.forEach(row => {
    //         let paymentValue = row.cells[6].querySelector("select").value;
    //         row.style.display = (filter === "" || paymentValue === filter) ? "" : "none";
    //     });
    // });

    document.getElementById("resetFilters").addEventListener("click", function() {
    document.getElementById("searchFilter").value = "";
    // document.getElementById("paymentStatusFilter").value = "";
    document.getElementById("statusFilter").value = "";

    let rows = document.querySelectorAll("#reservationTable tbody tr");
    rows.forEach(row => {
        row.style.display = "";
    });
});
    


// Date Filter Listener
document.getElementById("archiveFilter").addEventListener("change", function() {
    let filterValue = this.value;
    let rows = document.querySelectorAll("#reservationTable tbody tr");

    if (filterValue === "custom") {
        // Show custom date inputs if 'Custom Date' is selected
        document.getElementById("customDateContainer").style.display = "flex";
    } else {
        document.getElementById("customDateContainer").style.display = "none";
        filterByDate(filterValue);
    }
});

// Custom Date Range Listener
document.getElementById("startDate").addEventListener("change", function() {
    let startDate = this.value;
    let endDate = document.getElementById("endDate").value;
    filterByCustomDate(startDate, endDate);
});

document.getElementById("endDate").addEventListener("change", function() {
    let startDate = document.getElementById("startDate").value;
    let endDate = this.value;
    filterByCustomDate(startDate, endDate);
});

// Function to Filter By Date
function filterByDate(filterValue) {
    let rows = document.querySelectorAll("#reservationTable tbody tr");
    let currentDate = new Date();
    let filterDate = new Date();
    let comparisonDate = new Date();

    rows.forEach(row => {
        let rowDate = new Date(row.cells[8].textContent);  // The 'Date Submitted' column (8th column)

        // Date Logic based on filter selection
        if (filterValue === "7") { // Last Week
            comparisonDate.setDate(currentDate.getDate() - 7);
        } else if (filterValue === "30") { // Last Month
            comparisonDate.setMonth(currentDate.getMonth() - 1);
        } else if (filterValue === "365") { // Last Year
            comparisonDate.setFullYear(currentDate.getFullYear() - 1);
        }

        if (rowDate >= comparisonDate) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}

// Function to Filter By Custom Date Range
function filterByCustomDate(startDate, endDate) {
    let rows = document.querySelectorAll("#reservationTable tbody tr");

    if (startDate && endDate) {
        let start = new Date(startDate);
        let end = new Date(endDate);

        rows.forEach(row => {
            let rowDate = new Date(row.cells[8].textContent);  // The 'Date Submitted' column (8th column)

            if (rowDate >= start && rowDate <= end) {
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


    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .action-buttons {
            display: flex;
            justify-content: space-around;
        }
        .action-buttons button {
            padding: 4px 8px;
            border: none;
            cursor: pointer;
        }
        .action-buttons .edit {
            background-color: #4CAF50;
            color: white;
        }
        .action-buttons .delete {
            background-color: #f44336;
            color: white;
        }
    </style>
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
            url: 'ajax/update_status.php',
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
            url: 'ajax/update_status.php',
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
                <button type="button" class="close" onclick="closeModal()" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="printContent">
                <!-- Print content will be dynamically inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Close</button>
                <button type="button" class="btn btn-primary" onclick="printDiv('printContent')">Print</button>
            </div>
        </div>
    </div>
</div>







    <script>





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

    fetch('guest_room_reservation.php', {
        method: 'POST',
        body: formData
    }).then(response => response.text())
    .then(data => {
        if (data.includes("Room reservation deleted successfully!")) {
            alert('success',"Room reservation deleted successfully!");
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
    // Fetch reservation row based on data-id
    const row = document.querySelector(`[data-id='${id}']`);
    if (!row) {
        console.error('Row not found for ID: ' + id);
        return;
    }

    // Extract reservation details from the row
    const principalGuestName = row.getAttribute('data-principal-guest-name');
    const dob = row.getAttribute('data-dob');
    const address = row.getAttribute('data-address');
    const contact = row.getAttribute('data-contact');
    const roomType = row.getAttribute('data-room-type');
    const status = row.getAttribute('data-status');
    const email = row.getAttribute('data-email');
    const arrivalDate = row.getAttribute('data-arrival-date');
    const departureDate = row.getAttribute('data-departure-date');
    const checkinTime = row.getAttribute('data-checkin-time');
    const checkoutTime = row.getAttribute('data-checkout-time');
    const remarks = row.getAttribute('data-remarks');
    const signature = row.getAttribute('data-signature');

    // AJAX request to fetch other guests
    $.ajax({
        url: 'fetch_guests.php', // Replace with the correct PHP file path
        method: 'POST',
        data: {
            action: 'fetchGuests',
            reservation_id: id
        },
        dataType: 'json',
        success: function (guests) {
            // Build guest table dynamically
            let guestTableRows = '';
            if (guests.length > 0) {
                guests.forEach((guest, index) => {
                    guestTableRows += `
                        <tr>
                            <td class="center">${index + 1}</td>
                            <td>${guest.guest_name}</td>
                            <td class="center">${guest.age}</td>
                            <td>${guest.dob}</td>
                        </tr>`;
                });
            } else {
                guestTableRows = `
                    <tr>
                        <td colspan="4" class="center">No other guests found.</td>
                    </tr>`;
            }

            var siteTitle = "<?php echo $settings_r['site_title']; ?>";
    // Build the printable content
    var printContent = `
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

                <div class="title">
                    ${siteTitle}
                </div>

        <div class="form-title">
            Hostel Room Guest’s Registration Form
        </div>

            <div class="container">
                <div class="class-row">
                    <div class="class-lg-12">
                        <h5 class="mb-4">GUEST INFORMATION</h5>
                        <div class="form-group">
                            <label for="principal-guest-name">Principal Guest Name:</label>
                            <span>${principalGuestName}</span>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="dob">Date of Birth:</label>
                                <span>${dob}</span>
                            </div>
                            <div class="form-group">
                                <label for="email">E-mail Address:</label>
                                <span>${email}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Address:</label>
                            <span>${address}</span>
                        </div>

                        <div class="form-group">
                            <label for="contact">Contact No.:</label>
                            <span>${contact}</span>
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
                                <span>${arrivalDate}</span>
                            </div>
                            <div class="form-group">
                                <label for="departure-date">Departure Date:</label>
                                <span>${departureDate}</span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="checkin-time">Check-In Time:</label>
                                <span>${checkinTime}</span>
                            </div>
                            <div class="form-group">
                                <label for="checkout-time">Check-Out Time:</label>
                                <span>${checkoutTime}</span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="room-type">Room Type:</label>
                                <span>${roomType}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="remarks">Remarks/Special Arrangements:</label>
                            <span>${remarks}</span>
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

                    <div class="class-lg-12">
                        <h5 class="mb-4 ">PRINCIPAL GUEST’S SIGNATURE:</h5>
                        ${signature ? `<img src="${signature}" alt="Signature" style="max-width: 200px;"/>` : `<p>No signature available.</p>`}
                    </div>
                </div>
            </div>
        </div>
    `;

    document.getElementById('printContent').innerHTML = printContent;
            $('#printModal').modal('show');
        },
        error: function (error) {
            console.error('Error fetching other guests:', error);
        }
    });
}

</script>



    <?php require ('inc/script.php'); ?>

    <?php
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        // Fields for the edit functionality...
        $principal_guest_name = $_POST['principal-guest-name'];
        $dob = $_POST['dob'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $contact = $_POST['contact'];
        $arrival_date = $_POST['arrival-date'];
        $departure_date = $_POST['departure-date'];
        $checkin_time = $_POST['checkin-time'];
        $checkout_time = $_POST['checkout-time'];
        $room_type = $_POST['room-type'];
        $remarks = $_POST['remarks'];
        $signature = $_POST['signature'];
        $status = $_POST['status'];
        $payment_status = $_POST['payment_status'];

        // Get the current reservation details
        $sql = "SELECT booking_no, status, payment_status, user_id FROM room_reservation WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Update query
        $sql = "UPDATE room_reservation SET 
                principal_guest_name=:principal_guest_name, dob=:dob, email=:email, address=:address, 
                contact=:contact, arrival_date=:arrival_date, departure_date=:departure_date, checkin_time=:checkin_time, 
                checkout_time=:checkout_time, room_type=:room_type, remarks=:remarks, 
                status=:status, payment_status=:payment_status WHERE id=:id";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':principal_guest_name', $principal_guest_name);
        $stmt->bindParam(':dob', $dob);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':contact', $contact);
        $stmt->bindParam(':arrival_date', $arrival_date);
        $stmt->bindParam(':departure_date', $departure_date);
        $stmt->bindParam(':checkin_time', $checkin_time);
        $stmt->bindParam(':checkout_time', $checkout_time);
        $stmt->bindParam(':room_type', $room_type);
        $stmt->bindParam(':remarks', $remarks);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':payment_status', $payment_status);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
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
                $notif_sql = "INSERT INTO notifications (user_id, message) VALUES (:user_id, :message)";
                $notif_stmt = $conn->prepare($notif_sql);
                $notif_stmt->bindParam(':user_id', $row['user_id']);
                $notif_stmt->bindParam(':message', $status_message);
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
                $notif_sql = "INSERT INTO notifications (user_id, message) VALUES (:user_id, :message)";
                $notif_stmt = $conn->prepare($notif_sql);
                $notif_stmt->bindParam(':user_id', $row['user_id']);
                $notif_stmt->bindParam(':message', $payment_message);
                $notif_stmt->execute();
            }
        } else {
            echo "Error: " . $sql . "<br>" . $conn->errorInfo();
        }
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];

        $sql = "DELETE FROM room_reservation WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Room reservation deleted successfully!']);
        } else {
            echo "Error: " . $sql . "<br>" . $conn->errorInfo();
        }
    }
}
?>



</body>
</html>
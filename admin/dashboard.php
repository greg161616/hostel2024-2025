<?php 
   require ('inc/essentials.php');
   adminLogin();
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <?php require ('inc/link.php'); ?>
</head>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }

    .dashboard-title {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e9ecef;
    }

    .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        padding: 1.5rem;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .card-footer {
        background-color: rgba(0, 0, 0, 0.03);
        padding: 1rem 1.5rem;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    /* Enhanced gradient backgrounds */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }

    .bg-gradient-success {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
    }

    .bg-gradient-info {
        background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
    }

    .bg-gradient-warning {
        background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
    }

    .bg-gradient-danger {
        background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
    }

    /* Icon styles */
    .dashboard-icon {
        font-size: 2.5rem;
        opacity: 0.8;
        margin-bottom: 0.5rem;
    }

    /* Table enhancements */
    .table {
        margin-bottom: 0;
    }

    .table thead th {
        border-bottom: 2px solid #e3e6f0;
        font-weight: 600;
        color:rgb(13, 13, 14);
    }

    .table td {
        vertical-align: middle;
    }

    /* Modal enhancements */
    .modal-content {
        border-radius: 15px;
        border: none;
    }

    .modal-header {
        background-color:rgb(223, 78, 78);
        color: white;
        border-radius: 15px 15px 0 0;
    }

    .modal-footer {
        border-top: 1px solid #e3e6f0;
    }

    /* Button styles */
    .btn {
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    /* Custom scrollbar */
    .table-responsive::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    /* Stats number style */
    .stats-number {
        font-size: 2rem;
        font-weight: 700;
        color: white;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    /* Upcoming events section */
    .upcoming-events {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        margin-top: 2rem;
    }

    .upcoming-events .card-header {
        background: #4e73df;
        color: white;
        border-radius: 15px 15px 0 0;
        padding: 1rem 1.5rem;
    }

    /* Badge styles */
    .badge {
        padding: 0.5em 1em;
        border-radius: 6px;
        font-weight: 500;
    }

    /* Animation for cards */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card {
        animation: fadeInUp 0.5s ease-out;
    }





    
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>


<body class="bg-ligth">
    
<?php require('inc/header.php');
?>

<div class="container-fluid" id="main-content">
    <div class="row">
      <div class="col-lg-10 ms-auto p-5 overflow-hidden ">

        <h1 class="mt-4">Dashboard</h1>

        <!-- Overview Section -->
        <section id="overview" class="my-4">
          <div class="row">
            <?php
            // Query to fetch internal users
            $internalQuery = "SELECT * FROM user_reg WHERE client_type = 'internal'";
            $internalResult = mysqli_query($con, $internalQuery);
            $totalInternalUsers = mysqli_num_rows($internalResult);

            // Query to fetch external users
            $externalQuery = "SELECT * FROM user_reg WHERE client_type = 'external'";
            $externalResult = mysqli_query($con, $externalQuery);
            $totalExternalUsers = mysqli_num_rows($externalResult);
            ?>

            <!-- Internal User Card -->
            <div class="col-lg-3 col-md-6">
              <div class="card bg-gradient-primary text-white mb-4 shadow" data-bs-toggle="modal" data-bs-target="#internalUserModal" style="cursor: pointer;">
                <div class="card-body d-flex align-items-center justify-content-between">
                  <div>
                    <h5>INTERNAL USER</h5>
                  </div>
                  <i class="bi bi-person-workspace" style="font-size: 2rem;"></i>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                  <h1 id="totalInternalUsers" class="fw-bold"><?php echo $totalInternalUsers; ?></h1>
                </div>
              </div>
            </div>

            <!-- External User Card -->
            <div class="col-lg-3 col-md-6">
              <div class="card bg-gradient-primary text-white mb-4 shadow" data-bs-toggle="modal" data-bs-target="#externalUserModal" style="cursor: pointer;">
                <div class="card-body d-flex align-items-center justify-content-between">
                  <div>
                    <h5>EXTERNAL USER</h5>
                  </div>
                  <i class="bi bi-person-video3" style="font-size: 2rem;"></i>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                  <h1 id="totalExternalUsers" class="fw-bold"><?php echo $totalExternalUsers; ?></h1>
                </div>
              </div>
            </div>

            <!-- Internal Users Modal -->
            <div class="modal fade" id="internalUserModal" tabindex="-1" aria-labelledby="internalUserModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="internalUserModalLabel">Internal Users</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <!-- Table for internal users -->
                    <div class="table-responsive">
                      <table class="table table-striped">
                        <thead>
                          <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Phone Number</th>
                            <th>Pincode</th>
                            <th>DOB</th>
                            <th>Profile</th>
                            <th>Status</th>
                            <th>Created At</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          mysqli_data_seek($internalResult, 0);
                          while ($row = mysqli_fetch_assoc($internalResult)) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['phonenum']) . "</td>";
                            echo "<td>" . $row['pincode'] . "</td>";
                            echo "<td>" . $row['dob'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['profile']) . "</td>";
                            echo "<td>" . $row['status'] . "</td>";
                            echo "<td>" . $row['datentime'] . "</td>";
                            echo "</tr>";
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- External Users Modal -->
            <div class="modal fade" id="externalUserModal" tabindex="-1" aria-labelledby="externalUserModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="externalUserModalLabel">External Users</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <!-- Table for external users -->
                    <div class="table-responsive">
                      <table class="table table-striped">
                        <thead>
                          <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Phone Number</th>
                            <th>Pincode</th>
                            <th>DOB</th>
                            <th>Profile</th>
                            <th>Status</th>
                            <th>Created At</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          mysqli_data_seek($externalResult, 0);
                          while ($row = mysqli_fetch_assoc($externalResult)) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['phonenum']) . "</td>";
                            echo "<td>" . $row['pincode'] . "</td>";
                            echo "<td>" . $row['dob'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['profile']) . "</td>";
                            echo "<td>" . $row['status'] . "</td>";
                            echo "<td>" . $row['datentime'] . "</td>";
                            echo "</tr>";
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>






            <?php
            // Query to count verified users
            $query = "SELECT COUNT(*) AS verified_count FROM user_reg WHERE is_verified = 1";
            $result = mysqli_query($con, $query);
            $verifiedCount = ($result) ? mysqli_fetch_assoc($result)['verified_count'] : 0;
            ?>
            <div class="col-lg-3 col-md-6">
              <div class="card bg-gradient-info text-white mb-4 shadow-sm" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#verifiedUsersModal">
                <div class="card-body d-flex align-items-center justify-content-between">
                  <div>
                    <h5>Verified Users</h5>
                    <p class="mb-0">Users Signed Up</p>
                  </div>
                  <i class="bi bi-person-check-fill" style="font-size: 2rem;"></i>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                  <h1 id="newRegistrations" class="fw-bold"><?php echo $verifiedCount; ?></h1>
                </div>
              </div>
            </div>


  <!-- Verified Users Modal -->
    <div class="modal fade" id="verifiedUsersModal" tabindex="-1" aria-labelledby="verifiedUsersModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="verifiedUsersModalLabel">Verified Users List</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <?php
              // Query to get verified users details
              $verifiedUsersQuery = "SELECT name, client_type, email, datentime FROM user_reg WHERE is_verified = 1 ORDER BY datentime DESC";
              $verifiedUsersResult = mysqli_query($con, $verifiedUsersQuery);
            ?>
            <div class="table-responsive">
              <table class="table table-striped w-100" style="border: 3px solid black;">
                <thead>
                  <tr class="text-center">
                    <th>No.</th>
                    <th>Name</th>
                    <th>Client Type</th>
                    <th>Email</th>
                    <th>Registered On</th>
                  </tr>
                </thead>
                <tbody class="text-center">
                  <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($verifiedUsersResult)) : 
                  ?>
                    <tr>
                      <td><?php echo $no++; ?></td>
                      <td><?php echo htmlspecialchars($row['name']); ?></td>
                      <td><?php echo htmlspecialchars($row['client_type'] ?? 'N/A'); ?></td>
                      <td><?php echo htmlspecialchars($row['email']); ?></td>
                      <td><?php echo date("F d, Y h:i A", strtotime($row['datentime'])); ?></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>








            
            <!-- Total Liabilities Card -->
            <?php
            $query = "SELECT COUNT(*) AS total_liabilities FROM liabilities";
            $result = mysqli_query($con, $query);
            $totalLiabilities = mysqli_fetch_assoc($result)['total_liabilities'];
            ?>
            <div class="col-lg-3 col-md-6">
              <div class="card bg-gradient-danger text-white mb-4 shadow-sm" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#totalLiabilitiesModal">
                <div class="card-body d-flex align-items-center justify-content-between">
                  <div>
                    <h5>Total Liabilities</h5>
                  </div>
                  <i class="bi bi-credit-card-fill" style="font-size: 2rem;"></i>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                  <h1 class="fw-bold text-center"><?php echo $totalLiabilities; ?></h1>
                </div>
              </div>
            </div>


  <!-- Total Liabilities Modal -->
  <div class="modal fade" id="totalLiabilitiesModal" tabindex="-1" aria-labelledby="totalLiabilitiesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="totalLiabilitiesModalLabel">Total Liabilities Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php
            $liabilitiesQuery = "SELECT reservation_no, name, amount, date_created FROM liabilities";
            $liabilitiesResult = mysqli_query($con, $liabilitiesQuery);
          ?>
          <div class="table-responsive">
            <table class="table table-striped w-100" style="border: 3px solid black;">
              <thead>
                <tr class="text-center">
                  <th>No.</th>
                  <th>Reservation No.</th>
                  <th>Name</th>
                  <th>Amount</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody class="text-center">
                <?php 
                  $no = 1;
                  while ($row = mysqli_fetch_assoc($liabilitiesResult)) : 
                ?>
                  <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['reservation_no']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo date("F d, Y H:i A", strtotime($row['date_created'])); ?></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

            




  <!-- Total Piad -->
            
        <?php
        // Query to count total paid users in both tables
        $query = "
            SELECT COUNT(*) AS total_paid FROM (
                SELECT id FROM room_reservation WHERE payment_status = 'paid'
                UNION ALL
                SELECT id FROM reservations WHERE payment_status = 'paid'
            ) AS combined";
            
        $result = mysqli_query($con, $query);
        $totalPaidUsers = ($result) ? mysqli_fetch_assoc($result)['total_paid'] : 0;
        ?>
        <div class="col-lg-3 col-md-6">
          <div class="card bg-gradient-success text-white mb-4 shadow-sm" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#paidUsersModal">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5>Total Paid Users</h5>
              </div>
              <i class="bi bi-cash-coin" style="font-size: 2rem;"></i>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center">
              <h1 class="fw-bold"><?php echo $totalPaidUsers; ?></h1>
            </div>
          </div>
        </div>

  <!-- Paid Users Modal -->
  <div class="modal fade" id="paidUsersModal" tabindex="-1" aria-labelledby="paidUsersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="paidUsersModalLabel">Total Paid Users List</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php
            // Query to get all paid users
            $paidUsersQuery = "
                SELECT booking_no, principal_guest_name AS full_name, email, payment_status, updated_at FROM room_reservation WHERE payment_status = 'paid'
                UNION ALL
                SELECT booking_no, full_name, email, payment_status, created_at FROM reservations WHERE payment_status = 'paid'
                ORDER BY updated_at DESC";
                
            $paidUsersResult = mysqli_query($con, $paidUsersQuery);
          ?>
          <div class="table-responsive">
            <table class="table table-striped w-100" style="border: 3px solid black;">
              <thead>
                <tr class="text-center">
                  <th>No.</th>
                  <th>Booking No.</th>
                  <th>Full Name</th>
                  <th>Email</th>
                  <th>Status</th>
                  <th>Paid On</th>
                </tr>
              </thead>
              <tbody class="text-center">
                <?php 
                  $no = 1;
                  while ($row = mysqli_fetch_assoc($paidUsersResult)) : 
                ?>
                  <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['booking_no']); ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><span class="badge bg-success"><?php echo htmlspecialchars($row['payment_status']); ?></span></td>
                    <td><?php echo date("F d, Y h:i A", strtotime($row['updated_at'])); ?></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>








  <div class="col-lg-3 col-md-6">
    <div class="card bg-gradient-primary text-white mb-4 shadow-sm" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#approvedEventsModal">
      <div class="card-body d-flex align-items-center justify-content-between">
        <div>
          <h5>Approved Events</h5>
        </div>
        <i class="bi bi-check-circle-fill" style="font-size: 2rem;"></i>
      </div>
      <div class="card-footer d-flex justify-content-between align-items-center">
        <?php
          $approvedQuery = "
            (SELECT COUNT(*) AS approved_events FROM reservations WHERE status = 'Approved') 
            UNION ALL 
            (SELECT COUNT(*) AS approved_events FROM room_reservation WHERE status = 'Approved')
          ";
          
          $approvedResult = mysqli_query($con, $approvedQuery);
          $approvedEvents = 0;
          
          while ($row = mysqli_fetch_assoc($approvedResult)) {
            $approvedEvents += $row['approved_events'];
          }
        ?>
        <h1 class="fw-bold text-center"><?php echo $approvedEvents; ?></h1>
      </div>
    </div>
  </div>


  <div class="col-lg-3 col-md-6">
    <div class="card bg-gradient-danger text-white mb-4 shadow-sm" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#cancelledEventsModal">
      <div class="card-body d-flex align-items-center justify-content-between">
        <div>
          <h5>Cancelled Events</h5>
        </div>
        <i class="bi bi-x-circle-fill" style="font-size: 2rem;"></i>
      </div>
      <div class="card-footer d-flex justify-content-between align-items-center">
        <?php
          $cancelledQuery = "
            (SELECT COUNT(*) AS cancelled_events FROM reservations WHERE status = 'Canceled') 
            UNION ALL 
            (SELECT COUNT(*) AS cancelled_events FROM room_reservation WHERE status = 'Canceled')
          ";
          
          $cancelledResult = mysqli_query($con, $cancelledQuery);
          $cancelledEvents = 0;
          
          while ($row = mysqli_fetch_assoc($cancelledResult)) {
            $cancelledEvents += $row['cancelled_events'];
          }
        ?>
        <h1 class="fw-bold text-center"><?php echo $cancelledEvents; ?></h1>
      </div>
    </div>
  </div>

      
  <!-- Todays Booking  -->

   
        <?php
        // Query for today's approved bookings
        $todaysApprovedQuery = "
        (SELECT booking_no, full_name, room_type, doe AS arrival_date, created_at AS reservation_date 
         FROM reservations 
         WHERE status = 'Approved' AND DATE(created_at) = CURDATE())
        UNION
        (SELECT booking_no, principal_guest_name AS full_name, room_type, arrival_date, created_at AS reservation_date
         FROM room_reservation 
         WHERE status = 'Approved' AND DATE(created_at) = CURDATE())
        ";
        
        
      

        $todaysApprovedResult = mysqli_query($con, $todaysApprovedQuery);
        $todaysApprovedBookings = mysqli_num_rows($todaysApprovedResult);
        ?>

        <div class="col-lg-3 col-md-6">
          <div class="card bg-info text-white text-white mb-4 shadow-sm" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#todaysBookingsModal">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5 class="mb-0">Today's Bookings</h5>
              </div>
              <i class="bi bi-journal-text" style="font-size: 2rem;"></i>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center">
              <h1 class="fw-bold text-center"><?php echo $todaysApprovedBookings; ?></h1>
            </div>
          </div>
        </div>

        <!-- Today's Bookings Modal -->
<!-- Today's Bookings Modal -->
<div class="modal fade" id="todaysBookingsModal" tabindex="-1" aria-labelledby="todaysBookingsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="todaysBookingsModalLabel">Today's Approved Bookings</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
          <table class="table table-striped w-100">
            <thead>
              <tr class="text-center">
                <th>Booking No.</th>
                <th>Full Name</th>
                <th>Room Type</th>
                <th>Arrival Date</th>
                <th>Reservation Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody class="text-center">
              <?php while ($row = mysqli_fetch_assoc($todaysApprovedResult)) : ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['booking_no']); ?></td>
                  <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                  <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                  <td><?php echo date('F j, Y', strtotime($row['arrival_date'])); ?></td>
                  <td><?php echo date('F j, Y', strtotime($row['reservation_date'])); ?></td>
                  <td>
                    <button class="btn btn-success approve-btn" data-id="<?php echo $row['booking_no']; ?>" data-toggle="modal" data-target="#approveModal">Approve</button>
                    <button class="btn btn-danger cancel-btn" data-id="<?php echo $row['booking_no']; ?>" data-toggle="modal" data-target="#cancelModal">Cancel</button>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

            



        <style>
/* Enhanced Calendar Styles */
.calendar-container {
    max-width: 500px;
    margin: 0 auto;
    padding: 20px;
    background: linear-gradient(135deg, #f6f9fc 0%, #ffffff 100%);
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

#calendar {
    max-width: 100%;
    height: auto;
    min-height: 300px;
    font-size: 13px;
    background: rgba(255, 255, 255, 0.9);
    padding: 15px;
    border-radius: 12px;
}

/* Calendar Header Styles */
.fc-header-toolbar {
  background: linear-gradient(135deg, #ff6b6b 0%,rgb(206, 32, 50) 100%);
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 15px !important;
}

.fc-toolbar-title {
    color: white !important;
    font-size: 1.5em !important;
    font-weight: 600 !important;
}

.fc-button-primary {
    background: rgba(255, 255, 255, 0.2) !important;
    border: none !important;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.fc-button-primary:hover {
    background: rgba(255, 255, 255, 0.3) !important;
    transform: translateY(-1px);
}

/* Calendar Body Styles */
.fc-daygrid-day {
    transition: all 0.2s ease;
}

.fc-daygrid-day:hover {
    background: rgba(74, 144, 226, 0.1);
}

.fc-day-today {
    background: rgba(74, 144, 226, 0.15) !important;
}

/* Event Styles */
.fc-event {
    border-radius: 5px !important;
    padding: 3px !important;
    font-size: 0.85em !important;
    transition: transform 0.2s ease;
}

.fc-event:hover {
    transform: scale(1.02);
}

.function-room {
  background: linear-gradient(135deg, #ff6b6b 0%,rgb(206, 32, 50) 100%) !important;
    border: none !important;
    box-shadow: 0 2px 4px rgba(220, 53, 69, 0.2);
}

.guest-room {
  background: linear-gradient(135deg,rgb(143, 179, 255) 0%,rgb(107, 112, 255) 100%) !important;
    border: none !important;
    box-shadow: 0 2px 4px rgba(255, 107, 107, 0.2);
}

/* Calendar Legend Styles */
.calendar-legend {
    margin-top: 20px;
    padding: 15px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.legend-item {
    display: inline-flex;
    align-items: center;
    margin-right: 25px;
    padding: 5px 10px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.9);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
}

.legend-color {
    width: 18px;
    height: 18px;
    margin-right: 8px;
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.function-room-color {
    background: linear-gradient(135deg, #ff6b6b 0%,rgb(206, 32, 50) 100%);
}

.guest-room-color {
    background: linear-gradient(135deg,rgb(143, 179, 255) 0%,rgb(107, 112, 255) 100%);
}

/* Table Styles */
.card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
}

.card-header {
    padding: 1.2rem;
    border: none;
}

.card-header h4 {
    font-weight: 600;
    letter-spacing: 0.5px;
}

.table {
    margin-bottom: 0;
}

.table thead th {
    background: rgba(0, 0, 0, 0.03);
    border-bottom: none;
    padding: 15px;
    font-weight: 600;
}

.table tbody td {
    padding: 15px;
    vertical-align: middle;
}

.btn {
    border-radius: 8px;
    padding: 8px 15px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

/* Scrollbar Styling */
.table-responsive::-webkit-scrollbar {
    width: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>
        

        <div class="row">
        <div class="col-md-6">
        <div class="calendar-container">
            <h4 class="mb-4">Reservation Calendar</h4>
            <div id="calendar"></div>
            <!-- Calendar Legend -->
            <div class="calendar-legend">
                <div class="legend-item">
                    <span class="legend-color function-room-color"></span>
                    <span>Function Room</span>
                </div>
                <div class="legend-item">
                    <span class="legend-color guest-room-color"></span>
                    <span>Guest Room</span>
                </div>
            </div>
        </div>
    </div>

                          <!-- Upcoming Events (Next 7 Days) Table -->
  
            <?php
                  // Query to get approved bookings from both reservations and room_reservations for the next 7 days
                  $reservationQuery = "
                      SELECT 
                          r.booking_no, 
                          r.full_name, 
                          r.room_type, 
                          r.created_at AS reservation_date, 
                          r.doe AS arrival_date
                      FROM reservations r
                      WHERE r.status = 'Approved'
                      AND r.doe BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)

                      UNION ALL

                      SELECT 
                          rr.booking_no, 
                          rr.principal_guest_name AS full_name, 
                          rr.room_type, 
                          rr.created_at AS reservation_date, 
                          rr.arrival_date
                      FROM room_reservation rr
                      WHERE rr.status = 'Approved'
                      AND rr.arrival_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                      
                      ORDER BY arrival_date ASC  -- Sort by arrival date in ascending order
                  ";

                  // Execute the query
                  $reservationResult = mysqli_query($con, $reservationQuery);
                  ?>

           <div class="col-md-6">
            <!-- Upcoming Events -->
            <div class="card text-white shadow w-100 mb-4">
                <div class="card-header bg-primary">
                    <h4 class="mb-0">Upcoming Events (Next 7 Days)</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-striped w-100">
                            <thead>
                                <tr class="text-center">
                                    <th>Booking No.</th>
                                    <th>Full Name</th>
                                    <th>Room Type</th>
                                    <th>Arrival Date</th>
                                    <th>Reservation Date</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php while ($row = mysqli_fetch_assoc($reservationResult)) : ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['booking_no']); ?></td>
                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                                        <td><?php echo date('F j, Y', strtotime($row['arrival_date'])); ?></td>
                                        <td><?php echo date('F j, Y', strtotime($row['reservation_date'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>



            <!-- Pending Events Row -->


              <?php
                  // Query for upcoming pending events from both reservations and room_reservation
                  $pendingQuery = "
                      SELECT 
                          r.booking_no, 
                          r.full_name, 
                          r.room_type, 
                          r.doe AS arrival_date, 
                          r.created_at AS reservation_date
                      FROM reservations r
                      WHERE r.status = 'Pending'
                      AND r.doe >= CURDATE()  -- Ensure events are in the future

                      UNION ALL

                      SELECT 
                          rr.booking_no, 
                          rr.principal_guest_name AS full_name, 
                          rr.room_type, 
                          rr.arrival_date, 
                          rr.created_at AS reservation_date
                      FROM room_reservation rr
                      WHERE rr.status = 'Pending'
                      AND rr.arrival_date >= CURDATE()  -- Ensure room reservations are in the future
                  ";

                  // Execute the query
                  $pendingResult = mysqli_query($con, $pendingQuery);
                  ?>

            <!-- Pending Events -->
            <div class="card text-white shadow w-100">
                <div class="card-header bg-warning">
                    <h4 class="mb-0">Upcoming Pending Events</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-striped w-100">
                            <thead>
                                <tr class="text-center">
                                    <th>Booking No.</th>
                                    <th>Full Name</th>
                                    <th>Room Type</th>
                                    <th>Arrival Date</th>
                                    <th>Reservation Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php while ($row = mysqli_fetch_assoc($pendingResult)) : ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['booking_no']); ?></td>
                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                                        <td><?php echo date('F j, Y', strtotime($row['arrival_date'])); ?></td>
                                        <td><?php echo date('F j, Y', strtotime($row['reservation_date'])); ?></td>
                                        <td>
                                            <button class="btn btn-success approve-btn" data-id="<?php echo $row['booking_no']; ?>" data-toggle="modal" data-target="#approveModal">Approve</button>
                                            <button class="btn btn-danger cancel-btn" data-id="<?php echo $row['booking_no']; ?>" data-toggle="modal" data-target="#cancelModal">Cancel</button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


                <!-- Graphs Section
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="graph-container">
                            <h4 class="mb-4">Monthly Reservations</h4>
                            <canvas id="reservationsChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="graph-container">
                            <h4 class="mb-4">Room Type Distribution</h4>
                            <canvas id="roomTypeChart"></canvas>
                        </div>
                    </div>
                </div> -->





 <link href='https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css' rel='stylesheet' />
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js'></script>


    <script>
    $(document).ready(function() {
        // Initialize Calendar
        $('#calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay'
            },
            events: [
                <?php
                // Fetch function room reservations
                $functionRoomQuery = "
                    SELECT 
                        event_name as title,
                        doe as start,
                        CONCAT(doe, ' ', end_of_event) as end,
                        'function-room' as className
                    FROM reservations 
                    WHERE status = 'Approved'";
                $functionRoomResult = mysqli_query($con, $functionRoomQuery);
                
                while($row = mysqli_fetch_assoc($functionRoomResult)) {
                    echo "{
                        title: '".addslashes($row['title'])."',
                        start: '".$row['start']."',
                        end: '".$row['end']."',
                        className: '".$row['className']."',
                        allDay: true
                    },";
                }

                // Fetch guest room reservations
                $guestRoomQuery = "
                    SELECT 
                        CONCAT(room_type, ' - ', principal_guest_name) as title,
                        arrival_date as start,
                        departure_date as end,
                        'guest-room' as className
                    FROM room_reservation 
                    WHERE status = 'Approved'";
                $guestRoomResult = mysqli_query($con, $guestRoomQuery);
                
                while($row = mysqli_fetch_assoc($guestRoomResult)) {
                    echo "{
                        title: '".addslashes($row['title'])."',
                        start: '".$row['start']."',
                        end: '".$row['end']."',
                        className: '".$row['className']."',
                        allDay: true
                    },";
                }
                ?>
            ]
        });


        
    });
    </script>

</div>
</div>












              <style>
                      body {
                          font-family: Arial, sans-serif;
                          margin: 0;
                          padding: 20px;
                          background-color: #f5f5f5;
                      }
                      .container {
                          max-width: 1200px;
                          margin: 0 auto;
                      }
                      .header {
                          display: flex;
                          justify-content: space-between;
                          align-items: center;
                          margin-bottom: 20px;
                      }
                      .chart-grid {
                          display: grid;
                          grid-template-columns: repeat(2, 1fr);
                          gap: 20px;
                          margin-bottom: 20px;
                      }
                      .chart-container {
                          background: white;
                          padding: 20px;
                          border-radius: 8px;
                          box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3); /* Mas malalim na shadow */
                      }

                      .full-width {
                          grid-column: 1 / -1;
                      }
                      select {
                          padding: 8px;
                          border-radius: 4px;
                          border: 1px solid #ddd;
                      }
                      h1 {
                          margin: 0;
                          color: #333;
                      }
                      h2 {
                          margin-top: 0;
                          color: #666;
                          font-size: 1.2em;
                      }

/* Basic responsive settings */
.chart-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.chart-container {
    width: 100%;
    max-width: 800px;
    padding: 15px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Responsive header */
.header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.header h1 {
    font-size: 1.5rem;
    flex: 1;
}

.header select {
    padding: 8px;
    font-size: 1rem;
    border-radius: 5px;
}

/* Responsive date picker */
#custom-date-range {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
}

#custom-date-range input {
    padding: 8px;
    font-size: 1rem;
}

#custom-date-range button {
    padding: 8px 12px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

/* Mobile adjustments */
@media (max-width: 768px) {
    .header {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .header h1 {
        font-size: 1.3rem;
    }

    .chart-container {
        width: 100%;
        padding: 10px;
    }

    #custom-date-range {
        flex-direction: column;
        align-items: center;
    }

    #custom-date-range input {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .header h1 {
        font-size: 1.1rem;
    }

    .header select {
        font-size: 0.9rem;
        padding: 6px;
    }

    .chart-container {
        padding: 8px;
    }

    #custom-date-range input, 
    #custom-date-range button {
        font-size: 0.9rem;
        width: 100%;
    }
}



                  </style>




<div class="chart-grid">
    <div class="chart-container full-width">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="margin: 0;">Revenue by Room Type</h2>
            <select id="timeframe">
                <option value="all" selected>ALL</option>
                <option value="yesterday">Yesterday</option>
                <option value="week">Last 7 days</option>
                <option value="month">Last 1 month</option>
                <option value="year">Last 1 year</option>
                <option value="custom">Custom Range</option>
            </select>
        </div>
        <div id="custom-date-range" style="display: none; margin-top: 10px;">
            <input type="date" id="start-date"> to
            <input type="date" id="end-date">
            <button id="apply-custom-dates">Apply</button>
        </div>
        <br>
        <div class="total-revenue">
            <h3>Total Revenue: ₱ <span id="totalRevenueDisplay">0</span></h3>
        </div>
        <canvas id="revenueChart"></canvas>
    </div>
</div>



                  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


                  <script>

 document.addEventListener("DOMContentLoaded", function () {
        setupDateInputs();
        fetchData();
    });

    function setupDateInputs() {
        const timeframeSelect = document.getElementById("timeframe");
        const customDateInputs = document.getElementById("custom-date-range");

        timeframeSelect.addEventListener("change", function () {
            if (this.value === "custom") {
                customDateInputs.style.display = "block";
            } else {
                customDateInputs.style.display = "none";
                fetchData();
            }
        });

        document.getElementById("apply-custom-dates").addEventListener("click", fetchData);
    }

    function fetchData() {
        const timeframe = document.getElementById("timeframe").value;
        let url = `ajax/fetch_analytics.php?timeframe=${timeframe}`;

        if (timeframe === "custom") {
            const startDate = document.getElementById("start-date").value;
            const endDate = document.getElementById("end-date").value;
            if (!startDate || !endDate) {
                alert("Please select both start and end dates.");
                return;
            }
            url += `&start_date=${startDate}&end_date=${endDate}`;
        }

        fetch(url)
            .then(response => response.json())
            .then(data => {
                console.log("Fetched Data:", data);
                if (data.error) {
                    console.error("Error fetching data:", data.error);
                    return;
                }
                updateChart(data);
            })
            .catch(error => console.error("Error fetching data:", error));
    }

    function updateChart(roomStats) {
        const labels = Object.keys(roomStats);
        const revenueData = labels.map(room => roomStats[room].totalRevenue || 0);

        console.log("Updating Chart with Labels:", labels);
        console.log("Revenue Data:", revenueData);

        revenueChart.data.labels = labels;
        revenueChart.data.datasets[0].data = revenueData;
        revenueChart.update();
        document.getElementById("totalRevenueDisplay").textContent = roomStats.totalRevenueAllRooms || 0;
    }

    // Initialize empty chart
    const ctx = document.getElementById("revenueChart").getContext("2d");
    const revenueChart = new Chart(ctx, {
        type: "bar",
        data: {
            labels: [],
            datasets: [{
                label: "Total Revenue",
                data: [],
                backgroundColor: "rgba(54, 162, 235, 0.5)",
                borderColor: "rgba(54, 162, 235, 1)",
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        font: {
                            size: 14,
                            weight: "bold"
                        },
                        color: "#333"
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        font: {
                            size: 14
                        },
                        color: "#333"
                    },
                    title: {
                        display: true,
                        text: "Room Type",
                        font: {
                            size: 16,
                            weight: "bold"
                        },
                        color: "#222"
                    },
                    grid: {
                        color: "rgba(0, 0, 0, 0.2)",
                        lineWidth: 1.5
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 14
                        },
                        color: "#333"
                    },
                    title: {
                        display: true,
                        text: "Revenue",
                        font: {
                            size: 16,
                            weight: "bold"
                        },
                        color: "#222"
                    },
                    grid: {
                        color: "rgba(0, 0, 0, 0.3)",
                        lineWidth: 1.5
                    }
                }
            }
        }
    });



                  // // Distribution Chart
                  // new Chart(document.getElementById('distributionChart'), {
                  //     type: 'pie',
                  //     data: {
                  //         labels: Object.keys(roomStats),
                  //         datasets: [{
                  //             label: 'Number of Reservations',
                  //             data: Object.values(roomStats).map(room => room.reservations),
                  //             backgroundColor: Object.keys(roomStats).map((_, i) => `hsl(${i * (360 / Object.keys(roomStats).length)}, 70%, 60%)`)
                  //         }]
                  //     },
                  //     options: { responsive: true }
                  // });

                  // // Trend Chart
                  // new Chart(document.getElementById('trendChart'), {
                  //     type: 'line',
                  //     data: {
                  //         labels: Object.keys(monthlyStats),
                  //         datasets: [
                  //             { label: 'Approved', data: Object.values(monthlyStats).map(m => m.Approved), borderColor: 'rgb(75, 192, 192)', tension: 0.1 },
                  //             { label: 'Pending', data: Object.values(monthlyStats).map(m => m.Pending), borderColor: 'rgb(255, 205, 86)', tension: 0.1 },
                  //             { label: 'Denied', data: Object.values(monthlyStats).map(m => m.Denied), borderColor: 'rgb(255, 99, 132)', tension: 0.1 }
                  //         ]
                  //     },
                  //     options: {
                  //         responsive: true,
                  //         scales: {
                  //             y: { beginAtZero: true, title: { display: true, text: 'Number of Reservations' } }
                  //         }
                  //     }
                  // });

                  // // Timeframe Change Event
                  // document.getElementById('timeframe').addEventListener('change', function(e) {
                  //     console.log('Selected timeframe:', e.target.value);
                  // });
              </script>







            </div>


  <!-- Approve Confirmation Modal -->
  <div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="approveModalLabel">Confirm Approval</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
              </div>
              <div class="modal-body">
                  Do you want to approve this reservation?
              </div>
              <div class="modal-footer">
                  <input type="hidden" id="approveReservationId">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                  <button type="button" class="btn btn-success"  data-dismiss="modal" id="confirmApprove">Yes</button>
              </div>
          </div>
      </div>
  </div>


  <!-- Cancel Confirmation Modal -->
  <div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="cancelModalLabel">Confirm Cancellation</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
              </div>
              <div class="modal-body">
                  Do you want to cancel this reservation?
              </div>
              <div class="modal-footer">
                  <input type="hidden" id="cancelReservationId">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                  <button type="button" class="btn btn-danger" data-dismiss="modal" id="confirmCancel">Yes</button>
              </div>
          </div>
      </div>
  </div>

  <!-- for approve and camncel modal  -->

  <script>
  $(document).ready(function() {
      // Handle the approve button click (open the modal and set the reservation ID)
      $(document).on('click', '.approve-btn', function() {
          var reservationId = $(this).data('id');
          $('#approveReservationId').val(reservationId); // Set the reservation ID in the modal
      });

      // Handle the cancel button click (open the modal and set the reservation ID)
      $(document).on('click', '.cancel-btn', function() {
          var reservationId = $(this).data('id');
          $('#cancelReservationId').val(reservationId); // Set the reservation ID in the modal
      });

      // Handle approve confirmation
      $('#confirmApprove').on('click', function() {
          var reservationId = $('#approveReservationId').val();
          $.ajax({
              url: 'ajax/update_reservation_status.php', // PHP file to handle the update
              type: 'POST',
              data: { reservation_id: reservationId, status: 'Approved' },
              dataType: 'json',
              success: function(response) {
                  if (response.success) {
                      alert('success','Reservation approved successfully!');
                      // Remove the row from the table
                      $('tr').filter(function() {
                          return $(this).find('td').first().text() == reservationId;
                      }).remove();
                      $('#approveModal').modal('hide'); // Hide the modal
                  } else {
                      alert('Error: ' + response.message);
                  }
              },
              error: function(xhr, status, error) {
                  console.error('AJAX Error:', error);
                  alert('warning','An error occurred while approving the reservation.');
              }
          });
      });

      // Handle cancel confirmation
      $('#confirmCancel').on('click', function() {
          var reservationId = $('#cancelReservationId').val();
          $.ajax({
              url: 'ajax/update_reservation_status.php', // PHP file to handle the update
              type: 'POST',
              data: { reservation_id: reservationId, status: 'Canceled' },
              dataType: 'json',
              success: function(response) {
                  if (response.success) {
                      alert('success','Reservation canceled successfully!');
                      // Remove the row from the table
                      $('tr').filter(function() {
                          return $(this).find('td').first().text() == reservationId;
                      }).remove();
                      $('#cancelModal').modal('hide'); // Hide the modal
                  } else {
                      alert('Error: ' + response.message);
                  }
              },
              error: function(xhr, status, error) {
                  console.error('AJAX Error:', error);
                  alert('warning','An error occurred while canceling the reservation.');
              }
          });
      });
  });
  </script>




        </section>


  <!-- Approved Events Modal -->
  <div class="modal fade" id="approvedEventsModal" tabindex="-1" aria-labelledby="approvedEventsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="approvedEventsModalLabel">Approved Events Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php
            $approvedListQuery = "
              (SELECT booking_no AS reservation_no, full_name, room_type, doe AS date, NULL AS departure_date, nop 
              FROM reservations 
              WHERE status = 'Approved')
              UNION
              (SELECT booking_no AS reservation_no, principal_guest_name AS full_name, room_type, arrival_date AS date, departure_date, 0 AS nop 
              FROM room_reservation 
              WHERE status = 'Approved')
            ";
            
            $approvedListResult = mysqli_query($con, $approvedListQuery);
          ?>
          <div class="table-responsive">
            <table class="table table-striped w-100" style="border: 3px solid black;">
              <thead>
                <tr class="text-center">
                  <th>No.</th>
                  <th>Reservation No.</th>
                  <th>Full Name</th>
                  <th>Room Type</th>
                  <th>Arrival/Departure Date</th>
                </tr>
              </thead>
              <tbody class="text-center">
                <?php 
                  $no = 1;
                  while ($row = mysqli_fetch_assoc($approvedListResult)) : 
                ?>
                  <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['reservation_no']); ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                    <td>
                      <?php 
                        if ($row['departure_date'] !== NULL) {
                          $arrivalDate = date("F d, Y", strtotime($row['date']));
                          $departureDate = date("F d, Y", strtotime($row['departure_date']));
                          echo $arrivalDate . " / " . $departureDate;
                        } else {
                          $eventDate = date("F d, Y", strtotime($row['date']));
                          echo $eventDate;
                        }
                      ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>






    <!-- Cancelled Events Modal -->
          <div class="modal fade" id="cancelledEventsModal" tabindex="-1" aria-labelledby="cancelledEventsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="cancelledEventsModalLabel">Cancelled Events Details</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <?php
                    // Query for canceled events list from both reservations and room_reservation tables
                    $cancelledListQuery = "
                      (SELECT booking_no AS reservation_no, full_name, room_type, doe AS date, NULL AS departure_date, nop 
                      FROM reservations 
                      WHERE status = 'Canceled')
                      UNION
                      (SELECT booking_no AS reservation_no, principal_guest_name AS full_name, room_type, arrival_date AS date, departure_date, 0 AS nop 
                      FROM room_reservation 
                      WHERE status = 'Canceled')
                    ";
                    
                    $cancelledListResult = mysqli_query($con, $cancelledListQuery);
                  ?>
                  <div class="table-responsive">
                    <table class="table table-striped w-100" style="border: 3px solid black;">
                      <thead>
                        <tr class="text-center">
                          <th>No.</th>
                          <th>Reservation No.</th>
                          <th>Full Name</th>
                          <th>Room Type</th>
                          <th>Arrival/Departure Date</th>
                        </tr>
                      </thead>
                      <tbody class="text-center">
                        <?php 
                          $no = 1; // Initialize counter for row number
                          while ($row = mysqli_fetch_assoc($cancelledListResult)) : 
                        ?>
                          <tr>
                            <td><?php echo $no++; ?></td> <!-- Display row number -->
                            <td><?php echo htmlspecialchars($row['reservation_no']); ?></td>
                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                            <td>
                              <?php 
                                // Conditional logic to display dates in the required format
                                if ($row['departure_date'] !== NULL) {
                                  // Format both arrival and departure dates
                                  $arrivalDate = date("F d, Y", strtotime($row['date']));
                                  $departureDate = date("F d, Y", strtotime($row['departure_date']));
                                  echo $arrivalDate . " / " . $departureDate;
                                } else {
                                  // Format only the event date (doe)
                                  $eventDate = date("F d, Y", strtotime($row['date']));
                                  echo $eventDate;
                                }
                              ?>
                            </td>
                          </tr>
                        <?php endwhile; ?>
                      </tbody>
                    </table>
                  </div>
                </div>


                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        




        
    </div>
  </div>


        </section>
      </div>
    </div>
</div>


<!-- Confirmation -->

<?php require ('inc/script.php'); ?>
</body>
</html>

 
 <!-- NAvbar for home -->
<nav id="nav-bar" class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand me-5 fw-bold fs-3 h-font" href="index.php"><?php echo $settings_r['site_title'] ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon shadow-none"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                <a class="nav-link  me-2 "  href="index.php">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link me-2" href="room.php">Rooms</a>
                </li>
                <li class="nav-item">
                <a class="nav-link me-2" href="banguet.php">Banquet</a>
                </li>
                <li class="nav-item">
                <a class="nav-link me-2" href="facilities.php">Facilities</a>
                </li>
                     <?php
                    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
                        ?>
                        <li class="nav-item">
                            <a class="nav-link me-2" href="contact.php">Contact Us</a>
                        </li>
                        <?php
                    }
                    ?>

                <li class="nav-item">
                <a class="nav-link me-2" href="about.php">About</a>
                </li>


             


                      <?php

                      if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
                          $user_id = $_SESSION['uId']; // Assuming you have stored user_id in session
    
                          // Count unread messages from the admin for the logged-in user
                          $query = "SELECT COUNT(*) AS unread_count FROM chat_messages WHERE sender = 'admin' AND user_id = ? AND is_read = 0";
                          $stmt = $con->prepare($query);
                          $stmt->bind_param("i", $user_id);
                          $stmt->execute();
                          $result = $stmt->get_result();
                          $row = $result->fetch_assoc();
                          $unread_count = $row['unread_count'] ?? 0;


                      }
                      ?>

                        <?php
                        if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
                            $user_id = $_SESSION['uId']; // Assuming you have stored user_id in the session
                            ?>
                            <li class="nav-item"> 
                                <a class="nav-link me-2" href="calendar.php">Calendar</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link me-2" href="chat.php">
                                    Chat
                                    <?php if (!empty($unread_count) && $unread_count > 0): ?>
                                        <span class="badge bg-danger"><?php echo $unread_count; ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                            <?php
                        }
                        ?>



            </ul>


      <style>
      /* Notification dropdown container */
      .notification_header h3 {
          font-size: 14px;
          margin-bottom: 10px;
          padding-left: 10px;
          color: #333;
      }

      /* Notification description area */
      .notification_desc {
          padding: 10px;
          background-color: #fff;
          width: 250px; /* Fixed width for the container */
          max-height: 250px; /* Limit the height to prevent div from expanding */
          overflow-y: auto; /* Vertical scrollbar if necessary */
          overflow-x: hidden; /* Hide horizontal scrollbar */
          word-wrap: break-word; /* Ensure text wraps instead of overflowing */
          overflow-wrap: break-word; /* Ensure long words break */
          white-space: normal; /* Allow multiline text */
          box-sizing: border-box; /* Ensure padding doesn't affect the width */
          word-break: break-word; /* Break long words if necessary */
          display: block; /* Ensure block display */
      }

      /* Individual notification item */
      .notification_desc a {
          display: block;
          font-size: 13px;
          color: #757575;
          padding: 5px 0;
          text-decoration: none;
          word-wrap: break-word; /* Ensure text within the item wraps */
          overflow-wrap: break-word;
      }

      /* Notification bottom section */
      .notification_bottom {
          padding: 10px;
          background-color: #f8f8f8;
          text-align: center;
          border-top: 1px solid #ddd;
      }

      .notification_bottom a {
          font-size: 13px;
          color: #007bff;
          text-decoration: none;
      }

      .notification_bottom a:hover {
          text-decoration: underline;
      }

      /* Badge for unread notifications */
      .position-absolute.top-0.start-100.translate-middle.badge {
          font-size: 10px;
          padding: 3px 6px;
      }

      /* Additional style for spacing and layout */
      .dropdown-menu {
          width: auto;
          max-width: 300px;
          border-radius: 5px;
      }

      .dropdown-item {
          padding: 10px;
      }

      hr {
          margin: 5px 0;
          border-top: 1px solid #f1f1f1;
      }



      </style>



            
            <?php if (isset($_SESSION['login']) && $_SESSION['login'] === true): ?>
                <div class="dropdown me-3">
                    <button class="btn btn-outline-secondary shadow-none position-relative" id="notificationButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell"></i>
                        <?php
                        $user_id = $_SESSION['uId']; // Assuming you have stored user_id in session

                        // Pag-query para sa unread notifications count
                        $sql = "SELECT COUNT(*) AS unread_count FROM notifications WHERE user_id = $user_id AND is_read = 0";
                        $result = $con->query($sql);
                        $unread_count = 0;

                        if ($result) {
                            $row = $result->fetch_assoc();
                            $unread_count = $row['unread_count'] ?? 0;
                        }
                        ?>
                        <?php if ($unread_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?= $unread_count ?>
                            </span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu">
                <li>
                    <div class="notification_header">
                        <h3>You have <?= $unread_count ?> new notifications</h3>
                    </div>
                </li>
                <li>


                <div class="notification_desc" id="notificationContent">
                      <?php
                      // Default: load only unread notifications
                      $sql = "SELECT * FROM notifications WHERE user_id = $user_id AND is_read = 0 ORDER BY created_at DESC LIMIT 5";
                      $result = $con->query($sql);

                      if ($result && $result->num_rows > 0) {
                          while ($notification = $result->fetch_assoc()) {
                              $notification_id = $notification['id'];
                              $message = $notification['message'];
                              $created_at = $notification['created_at']; // Get the creation date
                              
                              // Format the creation date to a more readable format (optional)
                              $formatted_date = date('F j, Y, g:i a', strtotime($created_at)); // Example: January 15, 2025, 3:00 pm
                              
                              // Check if the notification is related to liabilities and set the appropriate link
                              if (strpos($message, 'liability') !== false) {
                                  // If the notification is about liabilities, link to liabilities.php
                                  $notification_link = 'markAsRead.php?notification_id=' . $notification_id;
                              } else {
                                  // Default link for other notifications
                                  $notification_link = 'markAsRead.php?notification_id=' . $notification_id;
                              }

                              // Output the notification with the correct link
                              echo "<a class='dropdown-item' href='$notification_link' style='white-space: normal; word-wrap: break-word;'>
                                      {$message} <br>
                                      <small class='text-muted'>$formatted_date</small>
                                    </a><hr />";
                          }
                      } else {
                          echo "<a class='dropdown-item' href='#'>No new notifications</a>";
                      }
                      ?>
                      </div>

                </li>
                <li>
                    <div class="notification_bottom">
                        <a href="#" id="seeAllNotifications">See all notifications</a>
                    </div>
                </li>
            </ul>
                </div>
            <?php endif; ?>




    <script>
        // Ensure the DOM is fully loaded before executing the script
        document.addEventListener('DOMContentLoaded', function () {
            // When "See all notifications" is clicked, load all notifications via AJAX
            document.getElementById('seeAllNotifications').addEventListener('click', function(e) {
                e.preventDefault(); // Prevent the default link behavior
                
                // Send an AJAX request to fetch all notifications
                fetch('get_notifications.php?user_id=<?= $_SESSION['uId']; ?>')
                    .then(response => response.text())
                    .then(data => {
                        // Ensure the target element exists before updating
                        const notificationContent = document.getElementById('notificationContent');
                        if (notificationContent) {
                            notificationContent.innerHTML = data; // Update the dropdown with the new notifications
                            document.getElementById('seeAllNotifications').style.display = 'none'; // Hide "See all notifications"
                        }
                    })
                    .catch(error => console.error('Error loading notifications:', error));
            });
        });
    </script>







            <br>

            <div class="d-flex">
                          <!-- Session for login and dynamic buttons -->
                          <?php if (isset($_SESSION['login']) && $_SESSION['login'] === true): ?>
                    <?php $path = USERS_IMG_PATH; ?>
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-danger shadow-none dropdown-toggle" 
                            data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                            <img src="<?php echo $path . $_SESSION['uPic']; ?>" 
                                style="width: 25px; height: 25px;" class="me-1">
                            <?php echo $_SESSION['uName']; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-lg-end">
                            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="bookings.php">Bookings</a></li>
                            <li><a class="dropdown-item" href="archive.php">Archive</a></li>
                            <li><a class="dropdown-item" href="liabilities.php">Liabilities</a></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <button type="button" class="btn btn-outline-danger shadow-none me-lg-3 me-2" 
                        data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                    <button type="button" class="btn btn-outline-danger shadow-none" 
                        data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
                <?php endif; ?>

                
            </div>
            </div>
        </div>
</nav>

        <!-- loginModal -->
        <div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
          <div class="modal-dialog">
              <div class="modal-content">
              <form id="login-form" >
                  <div class="modal-header ">
                  <h5 class="modal-title d-flex align-items-center">
                  <i class="bi bi-person-circle fs-3 me-2"></i> User Login
                      </h5>
                      <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                  <div class="mb-3">
                      <label class="form-label">Email / Mobile</label>
                      <input type="text" name="email_mob" required class="form-control shadow-none">
                  </div>
                  <div class="mb-4">
                      <label class="form-label">Password</label>
                      <input type="password" name="pass" class="form-control shadow-none">
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-2">
                  <button type="submit" class="btn btn-danger shadow-none">Login</button>
                  <button type="button"  class="btn text-secondary text-decoration-none shadow-none p-0" data-bs-toggle="modal" data-bs-target="#forgotModal" data-bs-dismiss="modal">
                  Forget Password
                      </button> 
                  </div>
                  </div>
              </form>
              
              </div>
          </div>
        </div>

 <!--registerModal for internal and external-->

 <div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="register-form">
        <div class="modal-header">
          <h5 class="modal-title d-flex align-items-center">
            <i class="bi bi-person-lines-fill fs-3 me-2"></i>User Registration
          </h5>
          <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
       
          <!-- Registration Form -->
          <div class="container-fluid mb-2">
            <div class="row">
                 <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
Please ensure that your email address is correct and active, as the verification link will be sent there.
          </span>
              <div class="col-md-6 ps-0 mb-3">
                <label class="form-label">Name</label>
                <input name="name" type="text" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 p-0 mb-3">         
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 ps-0 mb-3">
                <label class="form-label">Phone Number</label>
                <input name="phonenum" type="number" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 p-0 mb-3">
                <label class="form-label">Picture</label>
                <input name="profile" type="file" accept="image/*" class="form-control shadow-none" required>

              </div>
              <div class="col-md-12 p-0 mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control shadow-none" rows="1" required></textarea>
              </div>
              <div class="col-md-6 ps-0 mb-3">
                <label class="form-label">Zip Code</label>
                <input name="pincode" type="number" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 p-0 mb-3">
                <label class="form-label">Date of Birth</label>
                <input name="dob" type="date" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 ps-0 mb-3">
                <label class="form-label">Password</label>
                <input name="pass" type="password" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 p-0 mb-3">
                <label class="form-label">Confirm Password</label>
                <input name="cpass" type="password" class="form-control shadow-none" required>
              </div>
            </div>
          </div>

          <!-- Radio Buttons for Client Type -->
          <div class="mb-4">
              
          <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
            Note: If you enter and are within the premises of our campus, you are considered internal; however, if you are from outside and not originally from within, you are considered external.
          </span>
            <label class="form-label mb-3">What customer you are?</label>
            <div class="d-flex">
              <div class="form-check flex-grow-1 me-3">
                <input class="form-check-input" type="radio" name="clientType" id="internalClient" value="internal" required>
                <label class="form-check-label" for="internalClient">
                <h4><i class="bi bi-people-fill"></i>  Internal Client</h4>
                </label>
              </div>
              <div class="form-check flex-grow-1">
                <input class="form-check-input" type="radio" name="clientType" id="externalClient" value="external" required>
                <label class="form-check-label" for="externalClient">
                <h4><i class="bi bi-people-fill"></i>  External Client</h4>
                </label>
              </div>
            </div>
          </div>
          <div class="text-center my-1">
            <button type="submit" class="btn btn-danger shadow-none" id="submitRegisterBtn">REGISTER</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- forgot modal  -->

<div class="modal fade" id="forgotModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <form id="forgot-form" >
                <div class="modal-header ">
                <h5 class="modal-title d-flex align-items-center">
                <i class="bi bi-person-circle fs-3 me-2"></i> Forgot Password
                    </h5>
                </div>
                <div class="modal-body">
                  <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
                    Note: A link will be sent to your email to reset your password!.
                  </span>
                  <div class="mb-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" required class="form-control shadow-none">
                </div>
                <div class="mb-2 text-end">
                 <button type="button"  class="btn  shadow-none p-0 me-2" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">
                 CANCEL
                    </button> 
                 <button type="submit" class="btn btn-danger shadow-none">SEND LINK</button>
                </div>
                </div>
            </form>
            
            </div>
        </div>
  </div>

   
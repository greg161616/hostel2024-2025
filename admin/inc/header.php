
<style>
    .dropdown-menu {
        background-color: #b22234 !important; /* Background color */
    }

    .dropdown-menu .dropdown-item {
        color: #FFFFFF !important; /* White text */
    }

    .dropdown-menu .dropdown-item:hover {
        background-color: #8b1a24 !important; /* Darker red on hover */
    }

    .sticky-header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1050; /* Para siguradong nasa ibabaw ng ibang elements */
    background-color: #b22234; 
    color: #000000; 
    box-shadow: 0 4px 2px -2px grey;
    border-top: 1px solid #000;
    padding: 15px; /* Para may space sa content */
}



</style>
<div class="container-fluid p-3 d-flex align-items-center justify-content-between sticky-header">

 

    <?php
    require_once('db_config.php');

    // Kunin ang settings data mula sa database
    $query = "SELECT * FROM settings LIMIT 1";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $settings_r = mysqli_fetch_assoc($result);
    } else {
        $settings_r = ['site_title' => 'Default Title']; // Default value kung walang laman ang settings table
    }
    ?>

<h1 style="color: #FFFFFF;"><?php echo $settings_r['site_title']; ?></h1>




      <?php
        require_once('db_config.php');

        $path = "uploads/profile_pics/"; // Adjust this to the correct path for your project

        if (isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] === true) {
            $uPic = $_SESSION['uPic'] ?? 'default.png'; // Default profile picture
            $uName = $_SESSION['uName'] ?? 'Admin';    // Default username
        } else {
            header("Location: login.php"); 
            exit;
        }

        // Query for unread notifications
        $notifications = mysqli_query($con, "SELECT * FROM admin_notifications WHERE is_read = 0");
        ?>



<!-- notification admin -->

    <div class="d-flex align-items-center">
  




                <div class="position-relative me-3">
                    <button class="btn btn-light shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell"></i>
                    </button>

                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="admin-notif-count"></span>

                    <ul class="dropdown-menu dropdown-menu-end p-2" id="admin-notifications" style="max-width: 300px; max-height: 400px; overflow-y: auto;">
                        <li class="dropdown-header notification_header">
                            <h3>Notifications</h3>
                        </li>
                        <li>
                            <div class="notification_desc" id="notificationContent">
                                <!-- Notifications will be loaded here -->
                            </div>
                        </li>
                        <li class="notification_bottom text-center mt-2">
                            <a href="#" id="seeAllNotifications" class="text-decoration-none">See All Notifications</a>
                        </li>
                    </ul>
                </div>



                <?php
                    require_once('db_config.php');

                    // Fetch notifications
                    $notifications = mysqli_query($con, "SELECT * FROM admin_notifications WHERE is_read = 0");

                    // Query for recent messages (one thread per user)
                    $messages = mysqli_query($con, "
                    SELECT cm.user_id, cm.message, cm.timestamp, ur.name AS sender_name, ur.profile
                    FROM chat_messages cm
                    JOIN user_reg ur ON cm.user_id = ur.id
                    INNER JOIN (
                        SELECT user_id, MAX(timestamp) AS last_time
                        FROM chat_messages
                        GROUP BY user_id
                    ) latest ON cm.user_id = latest.user_id AND cm.timestamp = latest.last_time
                    ORDER BY cm.timestamp DESC
                    LIMIT 5
                    ");
                    ?>


<!-- Message Icon (Chat) -->
<div class="position-relative me-3">
    <button class="btn btn-light shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-chat-dots"></i>
    </button>
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success" id="admin-msg-count">
        <?php echo mysqli_num_rows($messages); ?>
    </span>

    <ul class="dropdown-menu dropdown-menu-end p-2 bg-light text-dark" id="admin-messages" 
        style="max-width: 350px; max-height: 400px; overflow-y: auto;">
        
        <!-- Header -->
        <li class="dropdown-header bg-light text-dark">
            <h3 class="mb-0">Recent Messages</h3>
        </li>

        <?php while($mRow = mysqli_fetch_assoc($messages)) { 
            $senderName = isset($mRow['sender_name']) ? htmlspecialchars($mRow['sender_name']) : 'Unknown';
            $messageText = isset($mRow['message']) ? htmlspecialchars($mRow['message']) : '';
            $avatar = (!empty($mRow['profile'])) ? USERS_IMG_PATH . htmlspecialchars($mRow['profile']) : USERS_IMG_PATH . 'default-avatar.png';
        ?>
        <!-- Message Item -->
        <li class="dropdown-item bg-light text-dark" 
            onclick="openConversation(<?php echo htmlspecialchars($mRow['user_id']); ?>, '<?php echo $senderName; ?>')">
            <div class="d-flex align-items-center">
                <img src="<?php echo $avatar; ?>" alt="Avatar" class="rounded-circle me-2" width="40">
                <div>
                    <strong class="text-dark"><?php echo $senderName; ?></strong><br>
                    <small class="text-dark"><?php echo substr($messageText, 0, 30); ?>...</small>
                </div>
            </div>
        </li>
        <?php } ?>

        <!-- Footer -->
        <li class="text-center mt-2 bg-light">
            <a href="chat.php" class="text-decoration-none text-dark">See All Messages</a>
        </li>
    </ul>
</div>



                    <!-- Admin Button Section -->
                    <div class="btn-group">
                        <button type="button" class="btn btn btn-light shadow-none dropdown-toggle" 
                            data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                            ADMIN
                        </button>
                        <ul class="dropdown-menu dropdown-menu-lg-end ">
                            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="calendar.php">Calendar</a></li>
                            <li><a class="dropdown-item" href="chat.php">Message</a></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </div>
</div>

      
  </div>

<!-- for notification -->

<script>
document.addEventListener("DOMContentLoaded", function () {
    loadAdminNotifications();


    document.getElementById('notificationContent').addEventListener('click', function (event) {
        const notification = event.target.closest('.notification');
        if (notification) {
            const bookingNo = notification.dataset.bookingNo;
            const sourceTable = notification.dataset.sourceTable;
            const notificationId = notification.dataset.notificationId;

            let redirectUrl = '';
            if (sourceTable === 'reservations') {
                redirectUrl = `event_reservation.php?booking_no=${bookingNo}`;
            } else if (sourceTable === 'room_reservation') {
                redirectUrl = `guest_room_reservation.php?booking_no=${bookingNo}`;
            }

            // Mark notification as read and redirect
            markNotificationAsRead(notificationId, redirectUrl);
        }
    });

    // Show all notifications directly in the dropdown when "See All Notifications" is clicked
    document.getElementById('seeAllNotifications').addEventListener('click', function (event) {
        event.preventDefault();
        loadAllNotifications();
    });
});

function loadAdminNotifications() {
    fetch('ajax/fetch_admin_notifications.php')
        .then(response => response.json())
        .then(data => {
            const notifCount = document.getElementById('admin-notif-count');
            const notifContent = document.getElementById('notificationContent');

            notifCount.textContent = data.unread_count > 0 ? data.unread_count : "";
            notifContent.innerHTML = "";

            if (data.notifications.length > 0) {
                data.notifications.forEach(notification => {
                    const formattedDate = formatDate(notification.created_at);
                    notifContent.innerHTML += `
                        <div class="notification" 
                            data-booking-no="${notification.booking_no}" 
                            data-source-table="${notification.source_table}" 
                            data-notification-id="${notification.id}">
                            <p>${notification.message}</p>
                            <small class="text-muted">${formattedDate}</small>
                        </div>
                        <hr>
                    `;
                });

                // Add event listeners for delete buttons
                document.querySelectorAll('.delete-notification').forEach(button => {
                    button.addEventListener('click', function (event) {
                        const notificationId = button.dataset.notificationId;
                        deleteNotification(notificationId);
                    });
                });
            } else {
                notifContent.innerHTML = `<p class="text-muted text-center">No new notifications</p>`;
            }
        })
        .catch(error => console.error('Error fetching notifications:', error));
}

function loadAllNotifications() {
    fetch('ajax/fetch_all_admin_notifications.php') // New fetch endpoint to load all notifications
        .then(response => response.json())
        .then(data => {
            const notifContent = document.getElementById('notificationContent');
            notifContent.innerHTML = "";

            if (data.notifications.length > 0) {
                data.notifications.forEach(notification => {
                    const formattedDate = formatDate(notification.created_at);
                    notifContent.innerHTML += `
                        <div class="notification" 
                            data-booking-no="${notification.booking_no}" 
                            data-source-table="${notification.source_table}" 
                            data-notification-id="${notification.id}">
                            <p>${notification.message}</p>
                            <small class="text-muted">${formattedDate}</small>
                            <button class="btn btn-sm btn-outline-danger delete-notification" data-notification-id="${notification.id}">Delete</button>
                        </div>
                        <hr>
                    `;
                });

                // Add event listeners for delete buttons
                document.querySelectorAll('.delete-notification').forEach(button => {
                    button.addEventListener('click', function (event) {
                        const notificationId = button.dataset.notificationId;
                        deleteNotification(notificationId);
                    });
                });
            } else {
                notifContent.innerHTML = `<p class="text-muted text-center">No notifications available</p>`;
            }
        })
        .catch(error => console.error('Error fetching all notifications:', error));
}

function markNotificationAsRead(notificationId, redirectUrl) {
    fetch('ajax/mark_notification_as_read.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: notificationId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the notification from the list
            const notificationElement = document.querySelector(`.notification[data-notification-id="${notificationId}"]`);
            if (notificationElement) notificationElement.remove();

            // Update the notification count
            const notifCount = document.getElementById('admin-notif-count');
            notifCount.textContent = data.unread_count > 0 ? data.unread_count : "";

            // Redirect to the appropriate page
            if (redirectUrl) window.location.href = redirectUrl;
        } else {
            console.error('Error marking notification as read:', data.error);
        }
    })
    .catch(error => console.error('Error:', error));
}

function deleteNotification(notificationId) {
    fetch('ajax/delete_notification.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: notificationId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the notification from the UI
            const notificationElement = document.querySelector(`.notification[data-notification-id="${notificationId}"]`);
            if (notificationElement) notificationElement.remove();

            // Update the notification count
            const notifCount = document.getElementById('admin-notif-count');
            notifCount.textContent = data.unread_count > 0 ? data.unread_count : "";
        } else {
            console.error('Error deleting notification:', data.error);
        }
    })
    .catch(error => console.error('Error:', error));
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    const date = new Date(dateString);
    return date.toLocaleString('en-US', options);
}
</script>




<!-- design notification -->

<style>

#admin-notifications {
    max-height: 400px;
    overflow-y: auto;
}



.notification_desc {
        word-wrap: break-word; /* Ensures text wraps to the next line */
    }
    .dropdown-menu {
        max-width: 300px; /* Adjust width as needed */
        max-height: 400px; /* Set max height with scrollable content */
        overflow-y: auto; /* Adds scroll bar for overflowing content */
        white-space: normal; /* Prevents text truncation */
    }
    .dropdown-item {
        word-wrap: break-word;
        white-space: normal; /* Ensures long words are wrapped */
    }



    /* Similar layout to user's notifications */
    .notification_header h3 {
        font-size: 14px;
        margin-bottom: 10px;
        padding-left: 10px;
        color: #333;
    }

    .notification_desc {
        padding: 10px;
        background-color: #fff;
        width: 250px;
        max-height: 250px;
        overflow-y: auto;
        overflow-x: hidden;
        word-wrap: break-word;
        white-space: normal;
        box-sizing: border-box;
        display: block;
    }

    .notification_desc a {
        display: block;
        font-size: 13px;
        color: #757575;
        padding: 5px 0;
        text-decoration: none;
        word-wrap: break-word;
    }

    .notification_desc a:hover {
        color: #000;
    }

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

    .position-absolute.top-0.start-100.translate-middle.badge {
        font-size: 10px;
        padding: 3px 6px;
    }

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


<div class="col-lg-2 border-top border-3 border-dark fixed-sidebar" id="dashboard-menu">

    <nav class="navbar navbar-expand-lg navbar-dark flex-column">
    <br>
    <br>
    <br>
    <br>
        <div class="container-fluid flex-lg-column align-items-stretch">
            <h4 class="mt-2 text-light text-center">Admin Panel</h4>
            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse flex-column align-items-stretch mt-2" id="adminDropdown">
                <ul class="nav nav-pills flex-column" style="font-size:18px;">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    
                    <!-- Reservations Dropdown -->
                    <li class="nav-item">
                        <a class="nav-link d-flex justify-content-between" href="#" data-bs-toggle="collapse" data-bs-target="#reservationsMenu">
                            <span><i class="fas fa-book"></i> Reservations</span>
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="nav flex-column ms-3 collapse" id="reservationsMenu">
                            <li class="nav-item">
                                <a class="nav-link" href="event_reservation.php">Event Reservations</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="guest_room_reservation.php">Room Reservations</a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="calendar.php">
                            <i class="fas fa-calendar-alt"></i> Event Calendar
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="users.php">
                            <i class="fas fa-users"></i> Users
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="liabilities.php">
                            <i class="fas fa-exclamation-circle"></i> Liabilities
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="user_message.php">
                            <i class="fas fa-envelope"></i> Message (user inquiries)
                        </a>
                    </li>

                    <!-- Facility Settings Dropdown -->
                    <li class="nav-item">
                        <a class="nav-link d-flex justify-content-between" href="#" data-bs-toggle="collapse" data-bs-target="#facilitySettingsMenu">
                            <span><i class="fas fa-cogs"></i> Facility Settings</span>
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="nav flex-column ms-3 collapse" id="facilitySettingsMenu">
                            <li class="nav-item">
                                <a class="nav-link" href="banguet.php">Banquet Management</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="rooms.php">Room Management</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="features_facilities.php">Features and Facility Management</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="hostel.php">BSU Hostel Image Carousel</a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="settings.php">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>

<style>


.fixed-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px; /* Pwede mong i-adjust depende sa layout */
    height: 100vh; /* Full height */
    background-color: #9b1c31; 
    color: #f8f9fa;
    box-shadow: 4px 0 10px rgba(0, 0, 0, 0.2);
    overflow-y: auto; /* Para may scroll sa loob kung maraming menu items */
    z-index: 1040; /* Para hindi matakpan ng ibang elements */
}




    .nav-link {
        color: #f8f9fa;
        transition: all 0.3s ease-in-out;
        padding: 10px 15px;
        border-radius: 5px;
        display: flex;
        align-items: center;
    }
    .nav-link i {
        margin-right: 10px;
    }
    .nav-link:hover, .nav-link:focus {
        background-color: #b22234;
        color: #ffffff;
        transform: scale(1.05);
    }
    .nav-item .collapse .nav-link {
        font-size: 16px;
        padding-left: 20px;
        color: #f8f9fa;
    }
    .nav-item .collapse .nav-link:hover {
        background-color: #c0392b;
    }
    .navbar-toggler {
        border: none;
    }
    .navbar-toggler:focus {
        outline: none;
        box-shadow: none;
    }
    .nav-pills .nav-link.active {
        background-color: #b22234 !important;
    }
    .nav-item .collapse .nav-link.active {
        background-color: #c0392b !important;
        font-weight: bold;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let currentPage = window.location.pathname.split("/").pop(); // Kuhanin ang filename ng kasalukuyang page

        // Reservations Section
        if (["event_reservation.php", "guest_room_reservation.php"].includes(currentPage)) {
            let reservationsMenu = document.getElementById("reservationsMenu");
            let reservationsLink = document.querySelector('[data-bs-target="#reservationsMenu"]');

            if (reservationsMenu && reservationsLink) {
                reservationsMenu.classList.add("show"); // Buksan ang dropdown
                reservationsLink.classList.add("active"); // Lagyan ng active class ang parent link
            }

            let activeLink = document.querySelector(`a[href='${currentPage}']`);
            if (activeLink) {
                activeLink.classList.add("active");
            }
        }

        // Facility Settings Section
        if (["banguet.php", "rooms.php", "features_facilities.php", "hostel.php"].includes(currentPage)) {
            let facilitySettingsMenu = document.getElementById("facilitySettingsMenu");
            let facilitySettingsLink = document.querySelector('[data-bs-target="#facilitySettingsMenu"]');

            if (facilitySettingsMenu && facilitySettingsLink) {
                facilitySettingsMenu.classList.add("show"); // Buksan ang dropdown
                facilitySettingsLink.classList.add("active"); // Lagyan ng active class ang parent link
            }

            let activeLink = document.querySelector(`a[href='${currentPage}']`);
            if (activeLink) {
                activeLink.classList.add("active");
            }
        }
    });
</script>






<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">



  
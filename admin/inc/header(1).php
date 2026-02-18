<div class="container-fluid text-light p-3 d-flex align-items-center justify-content-between sticky-top" style="background-color:#3F3F4E;">
      <h1>BSU-Arasof</h1>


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





                    <!-- Admin Button Section -->
                    <div class="btn-group">
                        <button type="button" class="btn btn btn-light shadow-none dropdown-toggle" 
                            data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                            ADMIN
                        </button>
                        <ul class="dropdown-menu dropdown-menu-lg-end">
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







  
  <!--admin navbar-->

<div class="col-lg-2 border-top border-3 border-secondary" style="background-color:#3F3F4E;" id="dashboard-menu">
     <nav class="navbar navbar-expand-lg navbar-dark ">
             <div class="container-fluid flex-lg-column align-items-strech ">
                <h4 class="mt-2 text-light">Admin Panel</h4>
                <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminDropdown" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse flex-column align-items-strech mt-2" id="adminDropdown">
                   <ul class="nav nav-pills flex-column" style="font-size:24px;">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="users.php">
                                <i class="fas fa-users"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="user_message.php">
                                <i class="fas fa-envelope"></i> User Message
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="banguet.php">
                                <i class="fas fa-utensils"></i> Banquet
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="guest_room_reservation.php">
                                <i class="fas fa-bed"></i> Guest Room Reservation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="event_reservation.php">
                                <i class="fas fa-calendar-check"></i> Event Reservation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="liabilities.php">
                                <i class="fas fa-exclamation-circle"></i> Liabilities
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="rooms.php">
                                <i class="fas fa-door-closed"></i> Rooms
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="features_facilities.php">
                                <i class="fas fa-building"></i> Features and Facilities
                            </a>
                        </li>
                       <li class="nav-item">
                            <a class="nav-link text-white" href="review.php">
                                <i class="fas fa-star"></i> Reviews
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="hostel.php">
                                <i class="fas fa-images"></i> Carousel
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="calendar.php">
                                <i class="fas fa-calendar-alt"></i> Event Calendar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="settings.php">
                                <i class="fas fa-cog"></i> Setting
                            </a>
                        </li>
                    </ul>
                </div>
             </div>
      </nav>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">



  
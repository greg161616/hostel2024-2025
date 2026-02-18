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
    <title>Admin Panel User Message</title>
    <?php require ('inc/link.php'); ?>
</head>

<style>

/* Elegant Red Theme Chat Styles */
.chat-container {
    max-width: 800px;
    margin: 30px auto;
    background: #ffffff;
    box-shadow: 0 8px 24px rgba(149, 0, 0, 0.1);
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 700px;
    border: 1px solid rgba(180, 0, 0, 0.1);
}

.chat-header {
    background: linear-gradient(135deg, #8B0000, #B22222);
    color: white;
    padding: 20px;
    text-align: center;
    font-size: 1.25rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.chat-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    background: #fafafa;
    border-bottom: 1px solid rgba(180, 0, 0, 0.1);
}

.message {
    margin-bottom: 20px;
    max-width: 80%;
}

.message .sender {
    font-weight: 600;
    color: #8B0000;
    margin-bottom: 4px;
}

.message .text {
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 0.95rem;
    line-height: 1.4;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.message.user {
    margin-right: auto;
}

.message.admin {
    margin-left: auto;
}

.message.user .text {
    background: #fff;
    color: #333;
    border: 1px solid rgba(180, 0, 0, 0.1);
}

.message.admin .text {
    background: linear-gradient(135deg, #8B0000, #B22222);
    color: white;
}

.chat-input {
    padding: 20px;
    background: #fff;
    border-top: 1px solid rgba(180, 0, 0, 0.1);
    display: flex;
    gap: 12px;
    align-items: center;
}

.chat-input input[type="text"] {
    flex: 1;
    padding: 12px 16px;
    border: 1px solid rgba(180, 0, 0, 0.2);
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.chat-input input[type="text"]:focus {
    outline: none;
    border-color: #8B0000;
    box-shadow: 0 0 0 2px rgba(139, 0, 0, 0.1);
}

.chat-input button {
    padding: 12px 24px;
    background: linear-gradient(135deg, #8B0000, #B22222);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.chat-input button:hover {
    background: linear-gradient(135deg, #B22222, #8B0000);
    transform: translateY(-1px);
}

.users-list {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.user {
    padding: 15px;
    border-bottom: 1px solid rgba(180, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.user:hover {
    background: rgba(139, 0, 0, 0.05);
}

.user-avatar img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    border: 2px solid #8B0000;
    padding: 2px;
}

.user-name {
    color: #333;
    font-weight: 600;
    font-size: 0.95rem;
}

.badge {
    background: #8B0000 !important;
    padding: 6px 10px;
    border-radius: 12px;
}

.delete-user {
    background: #8B0000;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    color: white;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.delete-user:hover {
    background: #B22222;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: rgba(139, 0, 0, 0.5);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(139, 0, 0, 0.7);
}


    </style>

<body class="bg-ligth">
    
<?php require('inc/header.php');
?>

<div class="container-fluid" id="main-content">

    <div class="col-lg-10 ms-auto p-4 overflow-hidden"id="customAlert" class="custom-alert">
       <div class="card border-0 shadow " >
       <div class="card-body">
    <div class="row">
        <div class="col-lg-3">
            <div class="sidebar" id="userListSidebar">
                <h4 class="mb-3">Client List</h4>
                <?php
                // Query to fetch users who have sent messages and count unread messages
                $sql = "SELECT ur.id, ur.name, ur.profile, 
                           COUNT(CASE WHEN cm.is_read = 0 THEN 1 END) AS unread_count
                        FROM chat_messages cm
                        JOIN user_reg ur ON cm.user_id = ur.id
                        WHERE cm.sender = 'user'
                        GROUP BY ur.id, ur.name, ur.profile";
                $result = $con->query($sql);

                if ($result->num_rows > 0) {
                    echo '<ul class="list-group users-list" id="usersList">';
                    while ($row = $result->fetch_assoc()) {
                        $profileImage = !empty($row['profile']) 
                            ? USERS_IMG_PATH . htmlspecialchars($row['profile']) 
                            : USERS_IMG_PATH . 'default-avatar.png';
                        
                        $unreadCount = $row['unread_count'] > 0 ? $row['unread_count'] : null;

                        echo '<li class="list-group-item user d-flex justify-content-between align-items-center" data-user-id="' . htmlspecialchars($row['id']) . '">'
                            . '<div class="d-flex align-items-center">'
                            . '<div class="user-avatar me-2">'
                            . '<img src="' . $profileImage . '" alt="Avatar" class="rounded-circle" width="40">'
                            . '</div>'
                            . '<div class="user-name">' . htmlspecialchars($row['name']) . '</div>';
                        
                        if ($unreadCount) {
                            echo '<span class="badge bg-danger ms-2">' . $unreadCount . '</span>';
                        }

                        echo '</div>'
                            . '<button class="btn btn-danger btn-sm delete-user" data-user-id="' . htmlspecialchars($row['id']) . '">Delete</button>'
                            . '</li>';
                    }
                    echo '</ul>';
                } else {
                    echo "No users found.";
                }
                ?>
            </div>
        </div>
        <div class="col-lg-9">
            <div class="chat-container">
                <div class="chat-header" id="chatHeader">
                    Chat with Client
                </div>
                <div class="chat-messages" id="chatMessages"></div>
                <div class="chat-input mt-3">
                    <div class="image-input-container mb-2">
                        <input type="file" id="imageInput" accept="image/*">
                        <label for="imageInput">Send Image</label>
                    </div>
                    <input type="text" id="chatInput" class="form-control" placeholder="Type a message...">
                    <button id="sendButton" class="btn btn-primary mt-2">Send Message</button>
                </div>
            </div>
        </div>
    </div>
</div>

     
         </div>

     </div>


</div>


<script src="script/chat.js" ></script>
 


    <?php require ('inc/script.php'); ?>


</body>
</html>
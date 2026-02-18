<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('inc/link.php'); ?>
    <title><?php echo $settings_r['site_title'] ?> Banquet</title>
    <style>
        .chat-container {
            max-width: 800px;
            margin: 50px auto;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(149, 0, 0, 0.15);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 700px;
            border: 1px solid rgba(149, 0, 0, 0.1);
        }

        .chat-header {
            background: linear-gradient(135deg, #8B0000, #CD0000);
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .chat-messages {
            flex: 1;
            padding: 24px;
            overflow-y: auto;
            background: #fafafa;
        }

        .message {
            margin-bottom: 20px;
            max-width: 80%;
        }

        .message.user {
            margin-left: auto;
        }

        .message .sender {
            font-weight: 600;
            margin-bottom: 4px;
            color: #666;
            font-size: 0.9em;
        }

        .message .text {
            padding: 12px 16px;
            border-radius: 12px;
            position: relative;
            font-size: 15px;
            line-height: 1.4;
        }

        .message.user .text {
            background: #8B0000;
            color: white;
            border-top-right-radius: 2px;
        }

        .message.admin .text {
            background: #f0f0f0;
            color: #333;
            border-top-left-radius: 2px;
        }

        .message .image {
            max-width: 300px;
            border-radius: 12px;
            margin-top: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .chat-input {
            display: flex;
            padding: 20px;
            gap: 12px;
            background: white;
            border-top: 1px solid rgba(149, 0, 0, 0.1);
        }

        .chat-input input[type="text"] {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid rgba(149, 0, 0, 0.2);
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .chat-input input[type="text"]:focus {
            outline: none;
            border-color: #8B0000;
            box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
        }

        .chat-input input[type="file"] {
            display: none;
        }

        .chat-input label,
        .chat-input button {
            padding: 12px 24px;
            background: #8B0000;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .chat-input label:hover,
        .chat-input button:hover {
            background: #A00000;
            transform: translateY(-1px);
        }

        .chat-input label:active,
        .chat-input button:active {
            transform: translateY(1px);
        }

        /* Custom scrollbar */
        .chat-messages::-webkit-scrollbar {
            width: 8px;
        }

        .chat-messages::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: rgba(139, 0, 0, 0.5);
            border-radius: 4px;
        }

        .chat-messages::-webkit-scrollbar-thumb:hover {
            background: rgba(139, 0, 0, 0.7);
        }

        .my-5 {
            margin-top: 3rem !important;
            margin-bottom: 3rem !important;
        }

        .h-font {
            color: #8B0000;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .text-center {
            text-align: center;
            color: #666;
            font-size: 1.1rem;
            line-height: 1.6;
        }
    </style>
</head>

<?php
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    $user_id = $_SESSION['uId'];
    $query = "UPDATE chat_messages SET is_read = 1 WHERE sender = 'admin' AND user_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
}
?>

<body class="bg-light">
    <?php require('inc/header.php'); ?>

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">Message Center</h2>
        <p class="text-center mt-3">
            Connect with our admin team for any questions or concerns you may have.
        </p>
        <div class="chat-container">
            <div class="chat-header">Chat with Admin</div>
            <div class="chat-messages" id="chatMessages">
                <!-- Messages will appear here -->
            </div>
            <div class="chat-input">
                <div class="image-input-container">
                    <input type="file" id="imageInput" accept="image/*">
                    <label for="imageInput">
                        <i class="fas fa-image"></i> Add Image
                    </label>
                </div>
                <input type="text" id="chatInput" placeholder="Type your message here...">
                <button id="sendButton">
                    <i class="fas fa-paper-plane"></i> Send
                </button>
            </div>
        </div>
    </div>

    <?php require('inc/footer.php'); ?>

    <script>
    const userId = <?php echo isset($_SESSION['uId']) ? $_SESSION['uId'] : 'null'; ?>;
    let messages = [];

    const chatMessages = document.getElementById('chatMessages');
    const chatInput = document.getElementById('chatInput');
    const imageInput = document.getElementById('imageInput');
    const sendButton = document.getElementById('sendButton');

    function renderMessages() {
        chatMessages.innerHTML = '';
        messages.forEach(message => {
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('message');
            messageDiv.classList.add(message.sender);

            const senderDiv = document.createElement('div');
            senderDiv.classList.add('sender');
            senderDiv.textContent = message.sender === 'user' ? 'You' : 'Admin';

            messageDiv.appendChild(senderDiv);

            if (message.text) {
                const textDiv = document.createElement('div');
                textDiv.classList.add('text');
                textDiv.textContent = message.text;
                messageDiv.appendChild(textDiv);
            }

            if (message.image) {
                const image = document.createElement('img');
                image.classList.add('image');
                image.src = message.image;
                messageDiv.appendChild(image);
            }

            chatMessages.appendChild(messageDiv);
        });

        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function fetchMessages() {
        fetch('get_messages.php?user_id=' + userId)
            .then(response => response.json())
            .then(data => {
                messages = data.messages;
                renderMessages();
            })
            .catch(error => console.error('Error:', error));
    }

    sendButton.addEventListener('click', () => {
        const messageText = chatInput.value.trim();
        if (messageText !== '') {
            messages.push({ sender: 'user', text: messageText });
            chatInput.value = '';
            renderMessages();

            const formData = new FormData();
            formData.append('sender', 'user');
            formData.append('message', messageText);
            formData.append('user_id', userId);

            fetch('send_message.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log(data);
                setTimeout(() => {
                    messages.push({ sender: 'admin', text: 'Thank you for your message. I will assist you shortly.' });
                    renderMessages();
                }, 1000);
            })
            .catch(error => console.error('Error:', error));
        }
    });

    imageInput.addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                messages.push({ sender: 'user', image: e.target.result });
                renderMessages();

                const formData = new FormData();
                formData.append('sender', 'user');
                formData.append('user_id', userId);
                formData.append('image', file);

                fetch('send_message.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    console.log(data);
                    setTimeout(() => {
                        messages.push({ sender: 'admin', text: 'How can I assist you further?' });
                        renderMessages();
                    }, 1000);
                })
                .catch(error => console.error('Error:', error));
            };
            reader.readAsDataURL(file);
        }
    });

    window.addEventListener('load', fetchMessages);

    // Add Enter key support for sending messages
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendButton.click();
        }
    });
    </script>
</body>
</html>
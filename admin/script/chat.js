document.addEventListener('DOMContentLoaded', () => {
const usersList = document.getElementById('usersList');
const chatHeader = document.getElementById('chatHeader');
const chatMessages = document.getElementById('chatMessages');
const chatInput = document.getElementById('chatInput');
const imageInput = document.getElementById('imageInput');
const sendButton = document.getElementById('sendButton');

let activeUserId = null;

function renderMessages(messages) {
    chatMessages.innerHTML = '';
    if (messages.length === 0) {
        chatMessages.innerHTML = '<div class="no-messages">No messages found</div>';
        return;
    }

    messages.forEach(message => {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('message', message.sender);

        // Text message rendering
        const textDiv = document.createElement('div');
        textDiv.classList.add('text');
        textDiv.textContent = message.message;
        messageDiv.appendChild(textDiv);

        // Check if image_url exists and is not null
        if (message.image_url) {
            const image = document.createElement('img');
            image.classList.add('image');
            image.src = message.image_url;
            messageDiv.appendChild(image);
        }

        chatMessages.appendChild(messageDiv);
    });

    // Scroll to the bottom of the chat window
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function loadMessages(userId) {
    if (!userId) return;

    fetch('ajax/get_messages.php', {
        method: 'POST',
        body: JSON.stringify({ user_id: userId }),
        headers: { 'Content-Type': 'application/json' }
    })
    .then(response => response.json())
    .then(messages => renderMessages(messages))
    .catch(error => console.error('Error loading messages:', error));
}

// Handle user selection from the sidebar
usersList.addEventListener('click', (e) => {
    const user = e.target.closest('.user');
    if (user) {
        activeUserId = user.getAttribute('data-user-id'); // Get user ID
        chatHeader.textContent = `Chat with ${user.querySelector('.user-name').textContent}`;
        loadMessages(activeUserId);

        // Mark messages as read when user is selected
        fetch('ajax/mark_as_read.php', {
            method: 'POST',
            body: JSON.stringify({ user_id: activeUserId }),
            headers: { 'Content-Type': 'application/json' }
        })
        .then(response => response.text())
        .then(() => {
            // Remove the unread badge after marking messages as read
            const unreadBadge = user.querySelector('.badge.bg-danger');
            if (unreadBadge) {
                unreadBadge.remove();
            }
        })
        .catch(error => console.error('Error marking messages as read:', error));
    }
});

sendButton.addEventListener('click', () => {
    const messageText = chatInput.value.trim();
    if (messageText && activeUserId) {
        const formData = new FormData();
        formData.append('sender', 'admin');
        formData.append('message', messageText);
        formData.append('user_id', activeUserId);

        fetch('ajax/send_message.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(() => {
            loadMessages(activeUserId);
        });

        chatInput.value = '';
    }
});

imageInput.addEventListener('change', () => {
    const file = imageInput.files[0];
    if (file && activeUserId) {
        const formData = new FormData();
        formData.append('sender', 'admin');
        formData.append('user_id', activeUserId);
        formData.append('image', file);

        fetch('ajax/send_message.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(() => {
            loadMessages(activeUserId);
        });
    }
});
});


// delete list
document.addEventListener('DOMContentLoaded', () => {
const usersList = document.getElementById('usersList');

usersList.addEventListener('click', (e) => {
if (e.target.classList.contains('delete-user')) {
    const userId = e.target.getAttribute('data-user-id');
    
    // Call backend API to delete/hide user
    fetch('ajax/delete_user.php', {
        method: 'POST',
        body: JSON.stringify({ user_id: userId }),
        headers: { 'Content-Type': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove user from the list
            const userItem = e.target.closest('.list-group-item');
            userItem.remove();
        } else {
            console.error('Failed to delete user');
        }
    })
    .catch(error => console.error('Error deleting user:', error));
}
});
});




const unreadBadge = user.querySelector('.badge.bg-danger');
if (unreadBadge) {
    unreadBadge.remove();
}


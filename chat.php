<?php
// chat.php
require_once 'includes/session.php';
require_once 'includes/database.php';
requireLogin();

// Get current user info
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT username, profile_pic, bio, phone_number FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$currentUser = $stmt->fetch();
$username = $currentUser['username'] ?? 'User';
$profile_pic = $currentUser['profile_pic'] ?? 'default.png';
$bio = $currentUser['bio'] ?? 'Hey there! I am using WhatsApp Clone.';
$phone = $currentUser['phone_number'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhatsApp Clone - Chat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(180deg, #00a884 0%, #00a884 127px, #e5ddd5 127px, #e5ddd5 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin: 0;
        }

        .app-container {
            width: 100%;
            height: 100vh;
            background: #f0f2f5;
            display: flex;
            overflow: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 30%;
            background: white;
            border-right: 1px solid #e9edef;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            background: #f0f2f5;
            padding: 10px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
        }

        .avatar-large {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
        }

        .sidebar-actions {
            display: flex;
            gap: 20px;
            color: #54656f;
        }

        .sidebar-actions i {
            font-size: 1.2rem;
            cursor: pointer;
            transition: color 0.2s;
        }

        .sidebar-actions i:hover {
            color: #00a884;
        }

        .search-bar {
            padding: 7px 12px;
            background: white;
        }

        .search-bar input {
            width: 100%;
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            background: #f0f2f5;
            font-size: 0.9rem;
            outline: none;
        }

        .search-bar input:focus {
            background: #e9edef;
        }

        .chat-list {
            flex: 1;
            overflow-y: auto;
            background: white;
        }

        .chat-item {
            display: flex;
            padding: 12px 16px;
            cursor: pointer;
            transition: background 0.2s;
            border-bottom: 1px solid #f0f2f5;
        }

        .chat-item:hover {
            background: #f5f6f6;
        }

        .chat-item.active {
            background: #f0f2f5;
        }

        .chat-avatar {
            margin-right: 12px;
            position: relative;
        }

        .chat-avatar img {
            width: 49px;
            height: 49px;
            border-radius: 50%;
            object-fit: cover;
        }

        .online-status {
            width: 10px;
            height: 10px;
            background: #31a24c;
            border-radius: 50%;
            position: absolute;
            bottom: 2px;
            right: 2px;
            border: 2px solid white;
        }

        .chat-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .chat-info-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .chat-info h4 {
            font-size: 1rem;
            font-weight: 500;
            color: #111b21;
        }

        .chat-time {
            font-size: 0.7rem;
            color: #667781;
        }

        .chat-last-message {
            display: flex;
            gap: 4px;
            color: #667781;
            font-size: 0.85rem;
        }

        .chat-last-message i {
            font-size: 0.8rem;
        }

        .message-status {
            color: #53bdeb;
        }

        /* Chat Window Styles */
        .chat-window {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #efeae2;
        }

        .chat-header {
            background: #f0f2f5;
            padding: 10px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
            border-left: 1px solid #e9edef;
        }

        .chat-user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chat-user-info h3 {
            font-size: 1rem;
            font-weight: 500;
            color: #111b21;
        }

        .chat-user-status {
            font-size: 0.8rem;
            color: #667781;
        }

        .chat-actions {
            display: flex;
            gap: 20px;
            color: #54656f;
        }

        .chat-actions i {
            font-size: 1.2rem;
            cursor: pointer;
        }

        .chat-messages {
            flex: 1;
            padding: 20px 30px;
            overflow-y: auto;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4MCIgaGVpZ2h0PSI4MCIgdmlld0JveD0iMCAwIDQwIDQwIj48cGF0aCBkPSJNMjAgMjBhMjAgMjAgMCAwIDEgMjAgMjAgMjAgMjAgMCAwIDEtMjAgMjAgMjAgMjAgMCAwIDEtMjAtMjAgMjAgMjAgMCAwIDEgMjAtMjB6IiBmaWxsPSIjZTBlMGUwIiBmaWxsLW9wYWNpdHk9IjAuMSIvPjwvc3ZnPg==');
            background-repeat: repeat;
        }

        .message {
            display: flex;
            margin-bottom: 12px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.sent {
            justify-content: flex-end;
        }

        .message.received {
            justify-content: flex-start;
        }

        .message-content {
            max-width: 65%;
            padding: 8px 12px;
            border-radius: 12px;
            position: relative;
            word-wrap: break-word;
        }

        .message.sent .message-content {
            background: #d9fdd3;
            border-top-right-radius: 0;
        }

        .message.received .message-content {
            background: white;
            border-top-left-radius: 0;
        }

        .message-text {
            font-size: 0.95rem;
            color: #111b21;
            margin-bottom: 4px;
        }

        .message-time {
            font-size: 0.65rem;
            color: #667781;
            text-align: right;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 3px;
        }

        .message-status i {
            font-size: 0.7rem;
            color: #53bdeb;
        }

        .message-media {
            max-width: 300px;
            border-radius: 8px;
            margin-bottom: 5px;
            cursor: pointer;
        }

        /* Chat Input Area */
        .chat-input-area {
            background: #f0f2f5;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .input-actions {
            display: flex;
            gap: 15px;
            color: #54656f;
        }

        .input-actions i {
            font-size: 1.5rem;
            cursor: pointer;
            transition: color 0.2s;
        }

        .input-actions i:hover {
            color: #00a884;
        }

        #messageInput {
            flex: 1;
            padding: 12px 16px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            outline: none;
            background: white;
        }

        #sendBtn {
            background: #00a884;
            color: white;
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        #sendBtn i {
            font-size: 1.2rem;
        }

        #sendBtn:hover {
            background: #008f72;
        }

        .emoji-picker {
            position: absolute;
            bottom: 80px;
            right: 20px;
            display: none;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            padding: 10px;
        }

        .emoji-picker.active {
            display: block;
        }

        /* Modals and Menus */
        .modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;
        }

        .modal-content {
            background: white; width: 400px; max-width: 90%; border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: flex; flex-direction: column;
            overflow: hidden;
        }

        .attachment-menu {
            display: none; position: absolute; bottom: 70px; left: 10px; background: white;
            border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); padding: 10px;
            width: 200px; z-index: 100; flex-direction: column; gap: 5px;
        }

        .attachment-item {
            display: flex; align-items: center; padding: 10px; cursor: pointer;
            border-radius: 5px; transition: background 0.2s; color: #41525d; font-size: 14px;
        }

        .attachment-item:hover { background: #f0f2f5; }
        .attachment-item i { margin-right: 15px; font-size: 20px; width: 25px; text-align: center; }

        .icon-document { color: #7f66ff; }
        .icon-photos { color: #007bff; }
        .icon-camera { color: #ff2e74; }
        .icon-audio { color: #fe4d4d; }

        .preview-container {
            display: none; padding: 10px; background: #e9edef; border-top: 1px solid #d1d7db;
            text-align: center; position: absolute; bottom: 60px; width: 100%; left: 0;
            z-index: 50;
        }
        .preview-container img { max-height: 150px; border-radius: 5px; }
        .preview-close { position:absolute; top:5px; right:10px; cursor:pointer; font-size:20px; color:#d00; }

        /* Empty State */
        .empty-state {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #667781;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #c0c0c0;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a0a0a0;
        }

        .mobile-back-btn {
            display: none;
            margin-right: 15px;
            font-size: 1.2rem;
            cursor: pointer;
            color: #54656f;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
            }
            .chat-window {
                display: none !important;
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100vh;
                z-index: 100;
            }
            .chat-window.active {
                display: flex !important;
            }
            .mobile-back-btn {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <header class="sidebar-header">
                <div class="user-profile">
                    <img src="assets/images/<?php echo htmlspecialchars($profile_pic); ?>" onerror="this.src='assets/images/default.png'" alt="Profile" class="avatar" id="myProfileBtn">
                    <span><?php echo htmlspecialchars($username); ?></span>
                </div>
                <div class="sidebar-actions">
                    <i class="fas fa-circle-notch" title="Status"></i>
                    <i class="fas fa-comment" title="New chat"></i>
                    <a href="logout.php" style="color:inherit; text-decoration:none;"><i class="fas fa-sign-out-alt" title="Logout"></i></a>
                </div>
            </header>
            
            <div class="search-bar">
                <input type="text" id="searchChat" placeholder="Search or start new chat">
            </div>
            
            <div class="chat-list" id="chatList">
                <!-- Chat items will be loaded dynamically -->
                <div class="chat-item active">
                    <div class="chat-avatar">
                        <img src="assets/images/default.png" alt="User">
                        <span class="online-status"></span>
                    </div>
                    <div class="chat-info">
                        <div class="chat-info-header">
                            <h4>John Doe</h4>
                            <span class="chat-time">12:30 PM</span>
                        </div>
                        <div class="chat-last-message">
                            <i class="fas fa-check-double message-status"></i>
                            <span>Hey, how are you?</span>
                        </div>
                    </div>
                </div>
                
                <div class="chat-item">
                    <div class="chat-avatar">
                        <img src="assets/images/default.png" alt="User">
                    </div>
                    <div class="chat-info">
                        <div class="chat-info-header">
                            <h4>Jane Smith</h4>
                            <span class="chat-time">11:45 AM</span>
                        </div>
                        <div class="chat-last-message">
                            <i class="fas fa-check"></i>
                            <span>See you tomorrow!</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Chat Window -->
        <main class="chat-window">
            <header class="chat-header">
                <div class="chat-user-info" id="activeChatHeader" style="cursor:pointer;" title="View Profile">
                    <img src="assets/images/default.png" alt="Chat User" class="avatar" id="activeChatAvatar">
                    <div>
                        <h3 id="activeChatName">Select a chat</h3>
                        <div class="chat-user-status" id="activeChatStatus">Click to start messaging</div>
                    </div>
                </div>
                <div class="chat-actions">
                    <i class="fas fa-search" title="Search"></i>
                    <i class="fas fa-paperclip" title="Attach"></i>
                    <i class="fas fa-ellipsis-v" title="Menu"></i>
                </div>
            </header>

            <div class="chat-messages" id="chatMessages">
                <!-- Messages will be loaded dynamically -->
                <div class="empty-state">
                    <i class="fas fa-comments"></i>
                    <h3>Your messages</h3>
                    <p>Send private messages to your contacts</p>
                </div>
            </div>

            <div class="chat-input-area" style="position: relative;">
                
                <!-- Attachment Menu -->
                <div class="attachment-menu" id="attachment-menu">
                    <div class="attachment-item" onclick="document.getElementById('mediaInput').click()">
                        <i class="fas fa-image icon-photos"></i>
                        <span>Photos & videos</span>
                    </div>
                    <div class="attachment-item" onclick="document.getElementById('mediaInput').click()">
                        <i class="fas fa-file icon-document"></i>
                        <span>Document</span>
                    </div>
                </div>

                <!-- File Preview -->
                <div id="file-preview-container" class="preview-container">
                    <span class="preview-close" onclick="cancelFile()">×</span>
                    <img id="file-preview" src="" alt="Preview">
                    <p id="file-name" style="font-size:12px;color:#555;margin-top:5px;"></p>
                </div>

                <div class="input-actions">
                    <i class="far fa-smile" id="emojiBtn" title="Emoji"></i>
                    <i class="fas fa-paperclip" title="Attach file" id="attachment-btn" onclick="toggleAttachmentMenu()"></i>
                    <input type="file" id="mediaInput" style="display:none;" accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                </div>
                <input type="text" id="messageInput" placeholder="Type a message">
                <button id="sendBtn">
                    <i class="fas fa-microphone"></i>
                </button>
            </div>
        </main>
    </div>

    <!-- Profile Modal -->
    <div id="profile-modal" class="modal">
        <div class="modal-content">
            <div style="background: #008069; color: white; padding: 20px; display: flex; align-items: flex-end; height: 120px; position:relative;">
                <h2 style="margin: 0; font-size: 24px; font-weight: 500;">Profile</h2>
                <span class="close-modal" id="closeProfileModal" style="position: absolute; top: 15px; right: 15px; color: white; cursor: pointer; font-size: 24px;">&times;</span>
            </div>
            <div style="padding: 20px; overflow-y: auto; max-height: 70vh;">
                <form id="profileUpdateForm" onsubmit="updateMyProfile(event)">
                    <div style="text-align: center; margin-bottom: 25px; position: relative;">
                        <img id="my-profile-img-preview" src="assets/images/<?php echo htmlspecialchars($profile_pic); ?>" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; cursor: pointer;" onclick="document.getElementById('my-profile-upload').click()" onerror="this.src='assets/images/default.png';">
                        <input type="file" id="my-profile-upload" name="profile_pic" accept="image/*" style="display: none;" onchange="previewMyProfileImage(this)">
                        <div style="color: #008069; font-size: 14px; cursor: pointer; text-transform: uppercase; font-weight: 500;" onclick="document.getElementById('my-profile-upload').click()">Change Profile Photo</div>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; color: #008069; font-size: 14px; margin-bottom: 8px;">Your Name</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" style="width: 100%; border: none; border-bottom: 2px solid #e9edef; outline: none; font-size: 16px; color: #3b4a54; padding: 5px 0; background: transparent;" required>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display: block; color: #008069; font-size: 14px; margin-bottom: 8px;">About</label>
                        <input type="text" name="bio" value="<?php echo htmlspecialchars($bio); ?>" style="width: 100%; border: none; border-bottom: 2px solid #e9edef; outline: none; font-size: 16px; color: #3b4a54; padding: 5px 0; background: transparent;">
                    </div>
                    
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; color: #008069; font-size: 14px; margin-bottom: 8px;">Phone Number</label>
                        <input type="text" value="<?php echo htmlspecialchars($phone); ?>" readonly style="width: 100%; border: none; border-bottom: 2px solid #e9edef; outline: none; font-size: 16px; color: #8696a0; padding: 5px 0; background: transparent;">
                    </div>

                    <p id="profile-update-msg" style="margin-bottom: 10px; font-size: 14px; text-align: center; display: none;"></p>
                    <button type="submit" id="save-profile-btn" style="width: 100%; padding: 12px; background: #008069; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 15px; transition: 0.2s;">Save Profile</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Contact Info Modal -->
    <div id="contact-info-modal" class="modal">
        <div class="modal-content">
            <div style="background: #008069; color: white; padding: 20px; display: flex; align-items: flex-end; height: 120px; position: relative;">
                <h2 style="margin: 0; font-size: 24px; font-weight: 500;">Contact Info</h2>
                <span class="close-modal" onclick="document.getElementById('contact-info-modal').style.display='none'" style="position: absolute; top: 15px; right: 15px; color: white; cursor: pointer; font-size: 24px;">&times;</span>
            </div>
            <div style="padding: 20px; overflow-y: auto; max-height: 70vh;">
                <div style="text-align: center; margin-bottom: 25px;">
                    <img id="contact-img" src="assets/images/default.png" style="width: 200px; height: 200px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                </div>
                <div style="margin-bottom: 25px;">
                    <label style="display: block; color: #008069; font-size: 14px; margin-bottom: 8px;">Name</label>
                    <div style="border-bottom: 2px solid #e9edef; padding-bottom: 5px;">
                        <span id="contact-name" style="font-size: 17px; color: #3b4a54;"></span>
                    </div>
                </div>
                <div style="margin-bottom: 25px;">
                    <label style="display: block; color: #008069; font-size: 14px; margin-bottom: 8px;">About</label>
                    <div style="border-bottom: 2px solid #e9edef; padding-bottom: 5px;">
                        <span id="contact-about" style="font-size: 15px; color: #3b4a54;">Hey there! I am using WhatsApp Clone.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let currentUserId = <?php echo json_encode($user_id); ?>;
        let activeChatId = null;
        let messageInterval = null;
        let usersMap = {}; // store user data
        
        let pendingFile = null;

        // Modals & Menu logic
        document.getElementById('myProfileBtn').onclick = () => {
            document.getElementById('profile-modal').style.display = 'flex';
        };
        document.getElementById('closeProfileModal').onclick = () => {
            document.getElementById('profile-modal').style.display = 'none';
        };
        
        function toggleAttachmentMenu() {
            const menu = document.getElementById('attachment-menu');
            if (menu.style.display === 'flex') {
                menu.style.display = 'none';
            } else {
                menu.style.display = 'flex';
                menu.classList.add('active');
            }
        }
        
        window.onclick = function(event) {
            const profileModal = document.getElementById('profile-modal');
            const contactModal = document.getElementById('contact-info-modal');
            if (event.target == profileModal) profileModal.style.display = 'none';
            if (event.target == contactModal) contactModal.style.display = 'none';
        };

        // Profile Form Setup
        function previewMyProfileImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('my-profile-img-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function updateMyProfile(e) {
            e.preventDefault();
            const form = document.getElementById('profileUpdateForm');
            const formData = new FormData(form);
            const btn = document.getElementById('save-profile-btn');
            const msg = document.getElementById('profile-update-msg');
            
            btn.textContent = 'Saving...';
            btn.disabled = true;
            
            $.ajax({
                url: 'api/update_profile.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    btn.disabled = false;
                    btn.textContent = 'Save Profile';
                    
                    msg.style.display = 'block';
                    if (response.status === 'success') {
                        msg.style.color = 'green';
                        msg.textContent = response.message;
                        
                        // Update UI
                        document.querySelector('.user-profile span').textContent = response.data.username;
                        document.getElementById('myProfileBtn').src = 'assets/images/' + response.data.profile_pic;
                        
                        setTimeout(() => {
                            msg.style.display = 'none';
                            document.getElementById('profile-modal').style.display = 'none';
                        }, 1500);
                    } else {
                        msg.style.color = 'red';
                        msg.textContent = response.message;
                    }
                },
                error: function() {
                    btn.disabled = false;
                    btn.textContent = 'Save Profile';
                    msg.style.display = 'block';
                    msg.style.color = 'red';
                    msg.textContent = 'Network error occurred.';
                }
            });
        }

        // Load Users
        function loadUsers() {
            $.ajax({
                url: 'api/users.php',
                method: 'GET',
                success: function(response) {
                    if (response.status === 'success') {
                        let html = '';
                        response.data.forEach(user => {
                            usersMap[user.id] = user;
                            html += `
                            <div class="chat-item" onclick="openChat(${user.id}, '${user.username}')">
                                <div class="chat-avatar">
                                    <img src="assets/images/${user.profile_pic || 'default.png'}" onerror="this.src='assets/images/default.png'" alt="User">
                                    ${user.is_online ? '<span class="online-status"></span>' : ''}
                                </div>
                                <div class="chat-info">
                                    <div class="chat-info-header">
                                        <h4>${user.username}</h4>
                                    </div>
                                    <div class="chat-last-message">
                                        <span>Click to message</span>
                                    </div>
                                </div>
                            </div>`;
                        });
                        document.getElementById('chatList').innerHTML = html;
                    }
                }
            });
        }

        // Open specific user chat
        function openChat(userId, username) {
            activeChatId = userId;
            document.getElementById('activeChatName').textContent = username;
            document.getElementById('activeChatStatus').textContent = 'Online';
            
            // Set header avatar properly
            const userObj = usersMap[userId];
            if(userObj) {
                const headerAvatar = document.getElementById('activeChatAvatar');
                headerAvatar.src = 'assets/images/' + (userObj.profile_pic || 'default.png');
                headerAvatar.onerror = function() { this.src = 'assets/images/default.png'; };
            }

            // Add back button for mobile
            let backBtn = document.getElementById('mobileBackBtn');
            if(!backBtn) {
                backBtn = document.createElement('i');
                backBtn.id = 'mobileBackBtn';
                backBtn.className = 'fas fa-arrow-left mobile-back-btn';
                document.getElementById('activeChatAvatar').parentNode.insertBefore(backBtn, document.getElementById('activeChatAvatar'));
                backBtn.onclick = function() {
                    document.querySelector('.chat-window').classList.remove('active');
                };
            }
            
            // Show chat window on mobile
            document.querySelector('.chat-window').classList.add('active');

            // Set header click to view profile
            document.getElementById('activeChatHeader').onclick = function() {
                const user = usersMap[userId];
                if(user) {
                    document.getElementById('contact-name').textContent = user.username;
                    document.getElementById('contact-img').src = 'assets/images/' + (user.profile_pic || 'default.png');
                    document.getElementById('contact-info-modal').style.display = 'flex';
                }
            };

            // clear messages UI
            document.getElementById('chatMessages').innerHTML = '<div style="text-align:center; padding:20px; color:#777;">Loading...</div>';

            // Load initial messages
            loadMessages();
            
            // Re-bind interval for live chat
            if (messageInterval) clearInterval(messageInterval);
            messageInterval = setInterval(loadMessages, 3000);
        }

        // Delete a message
        function deleteMessage(msgId) {
            if (confirm('Delete this message?')) {
                $.ajax({
                    url: 'api/messages.php',
                    method: 'POST',
                    data: { action: 'delete', message_id: msgId },
                    success: function(response) {
                        if (response.status === 'success') {
                            loadMessages();
                        } else {
                            alert(response.message);
                        }
                    }
                });
            }
        }

        // Load messages for active chat
        function loadMessages() {
            if (!activeChatId) return;

            $.ajax({
                url: 'api/messages.php',
                method: 'GET',
                data: { receiver_id: activeChatId },
                success: function(response) {
                    if (response.status === 'success') {
                        let html = '';
                        if (response.data.length === 0) {
                            html = `<div class="empty-state">
                                        <i class="fas fa-comments"></i>
                                        <h3>No messages yet</h3>
                                        <p>Say hi!</p>
                                    </div>`;
                        } else {
                            response.data.forEach(msg => {
                                const isMine = msg.sender_id == currentUserId;
                                const align = isMine ? 'flex-end' : 'flex-start';
                                const bg = isMine ? '#dcf8c6' : '#fff';
                                
                                let mediaContent = '';
                                if (msg.media_url) {
                                    if (msg.media_type === 'image') {
                                        mediaContent = `<a href="${msg.media_url}" target="_blank" download><img src="${msg.media_url}" style="max-width:100%; border-radius:5px; margin-bottom:5px;"></a><br>`;
                                    } else if (msg.media_type === 'video') {
                                        mediaContent = `<video src="${msg.media_url}" style="max-width:100%; border-radius:5px; margin-bottom:5px;" controls></video><br>`;
                                    } else if (msg.media_type === 'audio') {
                                        mediaContent = `<audio src="${msg.media_url}" controls style="margin-bottom:5px; width:200px; height:40px;"></audio><br>`;
                                    } else if (msg.media_type === 'document') {
                                        mediaContent = `<div style="background:rgba(0,0,0,0.05); padding:10px; border-radius:5px; margin-bottom:5px; display:flex; align-items:center; gap:10px;">
                                            <i class="fas fa-file-alt" style="font-size:24px;"></i>
                                            <a href="${msg.media_url}" target="_blank" download style="text-decoration:none; color:#128C7E; font-weight:bold; word-wrap:anywhere;">Download Document</a>
                                        </div>`;
                                    }
                                }

                                let statusIcon = '';
                                if (isMine) {
                                    if (msg.status === 'read') {
                                        statusIcon = '<i class="fas fa-check-double" style="color:#53bdeb; font-size:10px; margin-left:5px;" title="Read"></i>';
                                    } else if (msg.status === 'delivered') {
                                        statusIcon = '<i class="fas fa-check-double" style="color:#888; font-size:10px; margin-left:5px;" title="Delivered"></i>';
                                    } else {
                                        statusIcon = '<i class="fas fa-check" style="color:#888; font-size:10px; margin-left:5px;" title="Sent"></i>';
                                    }
                                }

                                html += `<div style="display:flex; flex-direction:column; align-items:${align}; margin-bottom:10px;">
                                           <div style="background:${bg}; padding:8px 12px; border-radius:8px; max-width:60%; min-width:80px; box-shadow:0 1px 1px rgba(0,0,0,0.1); position:relative;">
                                             ${mediaContent}
                                             <span>${msg.message}</span>
                                             <div style="display:flex; justify-content:flex-end; align-items:center; margin-top:2px;">
                                                 <span style="font-size:10px; color:#667781;">${new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
                                                 ${statusIcon}
                                                 <i class="fas fa-trash" onclick="deleteMessage(${msg.id})" style="font-size:10px; color:#ff4d4d; cursor:pointer; margin-left:10px;" title="Delete"></i>
                                             </div>
                                           </div>
                                         </div>`;
                            });
                        }
                        
                        let chatMessages = document.getElementById('chatMessages');
                        let isScrolledToBottom = chatMessages.scrollHeight - chatMessages.clientHeight <= chatMessages.scrollTop + 50;
                        
                        chatMessages.innerHTML = html;
                        
                        // Auto scroll down if we were already at bottom or it's a first load
                        if (isScrolledToBottom || document.getElementById('chatMessages').scrollTop === 0) {
                            chatMessages.scrollTop = chatMessages.scrollHeight;
                        }
                    }
                }
            });
        }

        function cancelFile() {
             pendingFile = null;
             document.getElementById('mediaInput').value = '';
             document.getElementById('file-preview-container').style.display = 'none';
             
             const message = document.getElementById('messageInput').value.trim();
             document.getElementById('sendBtn').innerHTML = message ? '<i class="fas fa-paper-plane"></i>' : '<i class="fas fa-microphone"></i>';
        }

        // Handle Media File Selection Menu & Preview
        document.getElementById('mediaInput')?.addEventListener('change', function() {
            document.getElementById('attachment-menu').style.display = 'none';
            const file = this.files[0];
            if (!file) {
                 cancelFile();
                 return;
            }
            if(!activeChatId) {
                alert("Please select a chat first.");
                this.value = '';
                return;
            }
            
            pendingFile = file;
            const previewContainer = document.getElementById('file-preview-container');
            const previewImg = document.getElementById('file-preview');
            const previewName = document.getElementById('file-name');
            
            document.getElementById('messageInput').focus();
            
            // Generate Preview
            previewName.textContent = file.name;
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'inline-block';
                };
                reader.readAsDataURL(file);
            } else {
                previewImg.src = '';
                previewImg.style.display = 'none';
            }
            previewContainer.style.display = 'block';
            document.getElementById('sendBtn').innerHTML = '<i class="fas fa-paper-plane"></i>';
        });

        // Toggle emoji picker
        document.getElementById('emojiBtn')?.addEventListener('click', function() {
            alert('Emoji picker will be implemented');
        });

        // Voice Recording Variables
        let mediaRecorder;
        let audioChunks = [];
        let isRecording = false;

        // Handle send button
        document.getElementById('sendBtn')?.addEventListener('click', function() {
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            const btn = this;
            
            if (!activeChatId) {
                alert('Please select a chat first.');
                return;
            }
            
            // If recording, stop it
            if (isRecording) {
                if(mediaRecorder && mediaRecorder.state !== 'inactive') {
                    mediaRecorder.stop();
                }
                isRecording = false;
                btn.innerHTML = '<i class="fas fa-microphone"></i>';
                btn.style.color = '';
                input.placeholder = 'Type a message';
                input.disabled = false;
                return;
            }

            if (pendingFile) {
                // Upload file then send message
                let formData = new FormData();
                formData.append('file', pendingFile);
                
                input.placeholder = 'Uploading...';
                input.disabled = true;
                
                $.ajax({
                    url: 'api/upload.php',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(resp) {
                        input.placeholder = 'Type a message';
                        input.disabled = false;
                        
                        if (resp.status === 'success') {
                            const mediaUrl = resp.data.url;
                            const mediaType = resp.data.type;
                            
                            $.ajax({
                                url: 'api/messages.php',
                                method: 'POST',
                                data: { 
                                    receiver_id: activeChatId, 
                                    message: message, 
                                    media_url: mediaUrl,
                                    media_type: mediaType
                                },
                                success: function(r) {
                                    if(r.status === 'success') {
                                        input.value = '';
                                        cancelFile();
                                        loadMessages();
                                    }
                                }
                            });
                        } else {
                            alert(resp.message);
                        }
                    },
                    error: function() {
                        alert("Error uploading file.");
                        input.disabled = false;
                    }
                });
            } else if (message) {
                // Send text only via AJAX
                input.value = '';
                btn.innerHTML = '<i class="fas fa-microphone"></i>';
                
                $.ajax({
                    url: 'api/messages.php',
                    method: 'POST',
                    data: { receiver_id: activeChatId, message: message },
                    success: function(response) {
                        if(response.status === 'success') {
                            loadMessages();
                        } else {
                            alert(response.message);
                        }
                    }
                });
            } else {
                // Start voice recording
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    navigator.mediaDevices.getUserMedia({ audio: true })
                    .then(stream => {
                        mediaRecorder = new MediaRecorder(stream);
                        audioChunks = [];

                        mediaRecorder.ondataavailable = e => {
                            if (e.data.size > 0) {
                                audioChunks.push(e.data);
                            }
                        };

                        mediaRecorder.onstop = () => {
                            const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                            const audioFile = new File([audioBlob], 'voice_message_' + Date.now() + '.webm', { type: 'audio/webm' });
                            
                            // Send voice file
                            let formData = new FormData();
                            formData.append('file', audioFile);
                            
                            input.placeholder = 'Uploading Voice Memo...';
                            input.disabled = true;

                            $.ajax({
                                url: 'api/upload.php',
                                method: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(resp) {
                                    input.placeholder = 'Type a message';
                                    input.disabled = false;
                                    if (resp.status === 'success') {
                                        $.ajax({
                                            url: 'api/messages.php',
                                            method: 'POST',
                                            data: { 
                                                receiver_id: activeChatId, 
                                                message: '', 
                                                media_url: resp.data.url,
                                                media_type: 'audio'
                                            },
                                            success: function(r) {
                                                if(r.status === 'success') {
                                                    loadMessages();
                                                }
                                            }
                                        });
                                    } else {
                                        alert(resp.message);
                                    }
                                },
                                error: function() {
                                    alert("Error uploading audio.");
                                    input.disabled = false;
                                }
                            });

                            // Stop tracks to release mic
                            stream.getTracks().forEach(track => track.stop());
                        };

                        // start recording
                        mediaRecorder.start();
                        isRecording = true;
                        
                        btn.innerHTML = '<i class="fas fa-stop-circle"></i>';
                        btn.style.color = '#ff4d4d'; // recording active color
                        input.placeholder = 'Recording... click stop to send';
                        input.disabled = true;
                    })
                    .catch(err => {
                        console.error('Mic access error:', err);
                        alert('Microphone access denied or not available.');
                    });
                } else {
                    alert('Voice recording not supported in your browser.');
                }
            }
        });

        // Handle input change for send/mic toggle
        document.getElementById('messageInput')?.addEventListener('input', function() {
            const sendBtn = document.getElementById('sendBtn');
            if (this.value.trim() || pendingFile) {
                sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
            } else {
                sendBtn.innerHTML = '<i class="fas fa-microphone"></i>';
            }
        });

        // Handle enter key
        document.getElementById('messageInput')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && this.value.trim()) {
                e.preventDefault();
                document.getElementById('sendBtn').click();
            }
        });

        // initial load
        $(document).ready(function() {
            loadUsers();
        });
    </script>
</body>
</html>

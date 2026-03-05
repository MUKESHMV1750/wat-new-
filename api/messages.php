<?php
// api/messages.php
require_once '../includes/session.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    generateResponse('error', 'Unauthorized', null, 401);
}

$method = $_SERVER['REQUEST_METHOD'];
$current_user_id = $_SESSION['user_id'];

if ($method === 'GET') {
    // Fetch messages logic here
    $receiver_id = isset($_GET['receiver_id']) ? (int)$_GET['receiver_id'] : 0;
    
    if ($receiver_id > 0) {
        // Update status to read for messages sent to current logged in user
        $updateStmt = $pdo->prepare("UPDATE chats SET status = 'read' WHERE sender_id = ? AND receiver_id = ? AND status != 'read'");
        $updateStmt->execute([$receiver_id, $current_user_id]);

        $stmt = $pdo->prepare("
            SELECT * FROM chats 
            WHERE (sender_id = ? AND receiver_id = ?) 
               OR (sender_id = ? AND receiver_id = ?) 
            ORDER BY created_at ASC
        ");
        $stmt->execute([$current_user_id, $receiver_id, $receiver_id, $current_user_id]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        generateResponse('success', 'Messages fetched successfully', $messages);
    } else {
        generateResponse('error', 'Invalid receiver ID');
    }

} elseif ($method === 'POST') {
    // Send message logic here
    $action = $_POST['action'] ?? 'send';

    if ($action === 'delete') {
        $msg_id = isset($_POST['message_id']) ? (int)$_POST['message_id'] : 0;
        
        if ($msg_id > 0) {
            // Delete only if sender or receiver
            $stmt = $pdo->prepare("DELETE FROM chats WHERE id = ? AND (sender_id = ? OR receiver_id = ?)");
            $stmt->execute([$msg_id, $current_user_id, $current_user_id]);
            generateResponse('success', 'Message deleted successfully');
        } else {
            generateResponse('error', 'Invalid message ID');
        }
    } else {
        $receiver_id = isset($_POST['receiver_id']) ? (int)$_POST['receiver_id'] : 0;
        $message = trim($_POST['message'] ?? '');
        $media_url = trim($_POST['media_url'] ?? '');
        $media_type = trim($_POST['media_type'] ?? 'none');
        
        if ($receiver_id > 0 && (!empty($message) || !empty($media_url))) {
            try {
                $stmt = $pdo->prepare("INSERT INTO chats (sender_id, receiver_id, message, media_url, media_type) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$current_user_id, $receiver_id, $message, $media_url, $media_type]);
                $msg_id = $pdo->lastInsertId();
                
                // fetch the newly inserted message to return
                $stmt = $pdo->prepare("SELECT * FROM chats WHERE id = ?");
                $stmt->execute([$msg_id]);
                $new_msg = $stmt->fetch(PDO::FETCH_ASSOC);
                
                generateResponse('success', 'Message sent successfully', $new_msg);
            } catch (PDOException $e) {
                generateResponse('error', 'Database error: ' . $e->getMessage());
            }
        } else {
            generateResponse('error', 'Receiver ID and Message are required');
        }
    }
}

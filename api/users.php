<?php
// api/users.php
require_once '../includes/session.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    generateResponse('error', 'Unauthorized', null, 401);
}

// Fetch users for contact list
$stmt = $pdo->prepare("SELECT id, username, profile_pic, status_msg, is_online FROM users WHERE id != ?");
$stmt->execute([$_SESSION['user_id']]);
$users = $stmt->fetchAll();

generateResponse('success', 'Users fetched', $users);

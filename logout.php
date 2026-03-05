<?php
// logout.php
require_once 'includes/session.php';
require_once 'includes/database.php';

if (isset($_SESSION['user_id'])) {
    // Update online status to offline
    $update = $pdo->prepare("UPDATE users SET is_online = 0, last_seen = NOW() WHERE id = ?");
    $update->execute([$_SESSION['user_id']]);
    
    session_destroy();
}

header("Location: login.php");
exit;

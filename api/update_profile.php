<?php
require_once '../includes/session.php';
require_once '../includes/database.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_POST['username'] ?? '';
$bio = $_POST['bio'] ?? '';

if (empty($username)) {
    echo json_encode(['status' => 'error', 'message' => 'Username cannot be empty']);
    exit;
}

$uploaded_pic = null;

if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../assets/images/';
    $file_tmp = $_FILES['profile_pic']['tmp_name'];
    $file_name = $_FILES['profile_pic']['name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($file_ext, $allowed_exts)) {
        $new_file_name = 'user_' . $user_id . '_' . time() . '.' . $file_ext;
        if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
            $uploaded_pic = $new_file_name;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to upload image.']);
            exit;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid file type. Only JPG, PNG, and GIF allowed.']);
        exit;
    }
}

try {
    if ($uploaded_pic) {
        $stmt = $pdo->prepare("UPDATE users SET username = ?, bio = ?, status_msg = ?, profile_pic = ? WHERE id = ?");
        $stmt->execute([$username, $bio, $bio, $uploaded_pic, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username = ?, bio = ?, status_msg = ? WHERE id = ?");
        $stmt->execute([$username, $bio, $bio, $user_id]);
    }
    
    $stmt = $pdo->prepare("SELECT username, profile_pic FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    echo json_encode([
        'status' => 'success', 
        'message' => 'Profile updated successfully!',
        'data' => [
            'username' => $user['username'],
            'profile_pic' => $user['profile_pic'] ?? 'default.png'
        ]
    ]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error.']);
}
?>
<?php
// groups.php
require_once 'includes/session.php';
require_once 'includes/database.php';
requireLogin();

$current_user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle Group Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_group'])) {
    $group_name = trim($_POST['group_name'] ?? '');
    
    if (!empty($group_name)) {
        // Handle group picture upload
        $uploaded_pic = 'group_default.png';
        if (isset($_FILES['group_pic']) && $_FILES['group_pic']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'assets/images/';
            $file_tmp = $_FILES['group_pic']['tmp_name'];
            $file_name = $_FILES['group_pic']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($file_ext, $allowed_exts)) {
                $new_file_name = 'group_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                    $uploaded_pic = $new_file_name;
                } else {
                    $error = "Failed to upload group image.";
                }
            } else {
                $error = "Invalid file type. Only JPG, PNG, and GIF allowed.";
            }
        }
        
        if (empty($error)) {
            try {
                $pdo->beginTransaction();
                
                // Insert group
                $stmt = $pdo->prepare("INSERT INTO groups (name, group_pic, created_by) VALUES (?, ?, ?)");
                $stmt->execute([$group_name, $uploaded_pic, $current_user_id]);
                $group_id = $pdo->lastInsertId();
                
                // Add creator as member & admin
                $stmtMember = $pdo->prepare("INSERT INTO group_members (group_id, user_id, role) VALUES (?, ?, 'admin')");
                $stmtMember->execute([$group_id, $current_user_id]);
                
                $pdo->commit();
                $success = "Group created successfully!";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Failed to create group.";
            }
        }
    } else {
        $error = "Group name cannot be empty.";
    }
}

// Fetch user's groups
$stmt = $pdo->prepare("SELECT g.id, g.name, g.group_pic FROM groups g JOIN group_members gm ON g.id = gm.group_id WHERE gm.user_id = ? ORDER BY g.created_at DESC");
$stmt->execute([$current_user_id]);
$my_groups = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Groups - WhatsApp Clone</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <header class="sidebar-header">
                <h3>My Groups</h3>
                <a href="chat.php">Back</a>
            </header>
            <div class="search-bar">
                <input type="text" placeholder="Search groups...">
            </div>
            <div class="chat-list">
                <?php if ($my_groups): ?>
                    <?php foreach ($my_groups as $group): ?>
                        <div class="chat-item" style="display:flex; align-items:center; padding:10px; border-bottom:1px solid #ddd;">
                            <img src="assets/images/<?php echo htmlspecialchars($group['group_pic'] ?: 'group_default.png'); ?>" style="width:40px; height:40px; border-radius:50%; margin-right:15px; object-fit:cover;" onerror="this.src='assets/images/default.png';">
                            <strong><?php echo htmlspecialchars($group['name']); ?></strong>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="padding: 20px; text-align: center; color: #777;">No groups yet</p>
                <?php endif; ?>
            </div>
        </aside>
        <main class="chat-window">
            <header class="chat-header">
                <h3>Group Management</h3>
            </header>
            <div class="chat-messages" style="display:flex; flex-direction:column; align-items:center; justify-content:flex-start; padding: 20px; overflow-y:auto;">
                <div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 4px rgba(0,0,0,0.1); width:100%; max-width:600px;">
                    <h3>Create New Group</h3>
                    <?php if ($success): ?>
                        <div style="color:green; margin-bottom:10px;"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div style="color:red; margin-bottom:10px;"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <form method="post" action="groups.php" enctype="multipart/form-data">
                        <input type="hidden" name="create_group" value="1">
                        <div class="form-group" style="margin-bottom:15px;">
                            <label>Group Name</label>
                            <input type="text" name="group_name" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;" required>
                        </div>
                        <div class="form-group" style="margin-bottom:15px;">
                            <label>Group Picture (Optional)</label>
                            <input type="file" name="group_pic" accept="image/*" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
                        </div>
                        <button type="submit" class="btn" style="width:100%; padding:10px; background:#00a884; color:#fff; border:none; border-radius:5px; cursor:pointer;">Create Group</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

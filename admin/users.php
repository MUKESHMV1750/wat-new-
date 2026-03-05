<?php
// admin/users.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}
require_once '../includes/database.php';

// Handle Role Change Query
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    
    if (isset($_POST['change_role'], $_POST['new_role'])) {
        $new_role = $_POST['new_role'];
        if (in_array($new_role, ['user', 'admin'])) {
            $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$new_role, $user_id]);
        }
    }
    
    if (isset($_POST['toggle_approval'])) {
        $stmt = $pdo->prepare("UPDATE users SET is_approved = NOT is_approved WHERE id = ?");
        $stmt->execute([$user_id]);
    }
    
    header("Location: users.php");
    exit;
}

// Fetch users
$stmt = $pdo->query("SELECT id, username, email, is_online, role, is_approved FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #075e54, #128c7e, #25d366);
            color: #fff;
        }
        .admin-sidebar {
            width: 250px;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(12px);
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
        }
        .sidebar-brand {
            font-size: 24px;
            font-weight: 600;
            color: #25d366;
            text-align: center;
            margin-bottom: 30px;
            padding: 0 20px;
        }
        .admin-sidebar a {
            color: #ccc;
            text-decoration: none;
            padding: 15px 25px;
            font-size: 16px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .admin-sidebar a:hover, .admin-sidebar a.active {
            background: rgba(37, 211, 102, 0.2);
            color: #25d366;
            border-left: 4px solid #25d366;
        }
        .admin-main {
            flex: 1;
            padding: 30px;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        .admin-content {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            animation: fadeIn 0.8s ease-in-out;
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow-x: auto;
        }
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 15px;
        }
        .content-header h2 { font-weight: 600; color: #25d366; }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .admin-table th, .admin-table td {
            text-align: left;
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .admin-table th {
            color: #25d366;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 12px;
        }
        .recent-activity {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }
        .btn-small {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 5px 10px;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
            transition: 0.3s;
            font-size: 12px;
        }
        .btn-small:hover { background: rgba(255,255,255,0.2); }
        .btn-admin { background: rgba(37,211,102,0.2); color: #25d366; border-color: rgba(37,211,102,0.5); }
        .btn-admin:hover { background: rgba(37,211,102,0.4); }
        .btn-user { background: rgba(255,255,255,0.1); color: #ccc; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .admin-sidebar { width: 100%; flex-direction: row; flex-wrap: wrap; padding: 10px; }
            .sidebar-brand { width: 100%; margin-bottom: 10px; }
            .admin-main { padding: 15px; }
        }
    </style>
</head>
<body>
    <aside class="admin-sidebar">
        <div class="sidebar-brand">Admin Panel</div>
        <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="users.php" class="active"><i class="fas fa-users"></i> Manage Users</a>
        <a href="../chat.php"><i class="fas fa-comments"></i> Back to App</a>
        <a href="../logout.php" style="margin-top:auto; background: rgba(220,53,69,0.2); color: #ff4d4d; border-left: none;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>
    <div class="admin-main">
        <div class="admin-content">
            <div class="content-header">
                <h2><i class="fas fa-users-cog"></i> User Management</h2>
            </div>
            
            <div class="recent-activity">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Approval</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($users): ?>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($user['id']); ?></td>
                                <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span style="padding: 4px 8px; border-radius: 12px; font-size: 12px; background: <?php echo ($user['role'] === 'admin') ? 'rgba(37,211,102,0.2)' : 'rgba(255,255,255,0.1)'; ?>; color: <?php echo ($user['role'] === 'admin') ? '#25d366' : '#ccc'; ?>;">
                                        <?php echo htmlspecialchars(ucfirst($user['role'] ?? 'user')); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($user['is_online']): ?>
                                        <span style="color: #25d366;"><i class="fas fa-circle" style="font-size: 8px;"></i> Online</span>
                                    <?php else: ?>
                                        <span style="color: #aaa;"><i class="far fa-circle" style="font-size: 8px;"></i> Offline</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if((int)$user['is_approved']): ?>
                                        <span style="color: #25d366; font-weight: 500;"><i class="fas fa-check-circle"></i> Approved</span>
                                    <?php else: ?>
                                        <span style="color: #ff4d4d; font-weight: 500;"><i class="fas fa-hourglass-half"></i> Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" style="margin: 0; display: inline-flex; gap: 5px;">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        
                                        <?php if (($user['role'] ?? 'user') === 'user'): ?>
                                            <input type="hidden" name="new_role" value="admin">
                                            <button type="submit" name="change_role" class="btn-small btn-admin"><i class="fas fa-shield-alt"></i> admin</button>
                                        <?php else: ?>
                                            <input type="hidden" name="new_role" value="user">
                                            <button type="submit" name="change_role" class="btn-small btn-user"><i class="fas fa-user-minus"></i> user</button>
                                        <?php endif; ?>
                                        
                                        <button type="submit" name="toggle_approval" class="btn-small" style="background: <?php echo (int)$user['is_approved'] ? 'rgba(255,255,255,0.1)' : 'rgba(37,211,102,0.2)'; ?>; color: <?php echo (int)$user['is_approved'] ? '#ccc' : '#25d366'; ?>;">
                                            <?php echo (int)$user['is_approved'] ? '<i class="fas fa-ban"></i> Revoke' : '<i class="fas fa-check"></i> Approve'; ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align: center; color: #ccc; padding: 20px;">No users found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

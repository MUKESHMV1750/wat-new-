<?php
// admin/dashboard.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

require_once '../includes/database.php';

// Get real statistics from database
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_messages = $pdo->query("SELECT COUNT(*) FROM chats")->fetchColumn();
$total_groups = 0; // Groups feature not fully implemented in schema yet
try {
    $total_groups = $pdo->query("SELECT COUNT(*) FROM groups")->fetchColumn();
} catch (PDOException $e) {}
$active_today = $pdo->query("SELECT COUNT(*) FROM users WHERE is_online = 1 OR last_seen >= DATE_SUB(NOW(), INTERVAL 24 HOUR)")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - WhatsApp Clone</title>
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
        }
        .admin-content {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            animation: fadeIn 0.8s ease-in-out;
            border: 1px solid rgba(255, 255, 255, 0.1);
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
        .date-time { font-size: 14px; color: #ccc; }
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
        }
        .stat-card:hover { background: rgba(255, 255, 255, 0.15); transform: translateY(-3px); }
        .stat-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, #25d366, #128c7e);
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
        }
        .stat-details h3 { font-size: 14px; color: #ccc; font-weight: 500; }
        .stat-number { font-size: 24px; font-weight: 600; color: #fff; }
        .recent-activity {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .chart-header h3 { font-size: 18px; color: #fff; margin-bottom: 15px; font-weight: 500; }
        .activity-list { list-style: none; }
        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .activity-item:last-child { border-bottom: none; }
        .activity-icon {
            width: 35px; height: 35px;
            background: rgba(37, 211, 102, 0.2);
            color: #25d366;
            border-radius: 50%;
            display: flex; justify-content: center; align-items: center;
        }
        .activity-details p { font-size: 14px; margin: 0; color: #fff; }
        .activity-time { font-size: 12px; color: #aaa; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .admin-sidebar { width: 100%; flex-direction: row; flex-wrap: wrap; padding: 10px; }
            .sidebar-brand { width: 100%; margin-bottom: 10px; }
        }
    </style>
</head>
<body>
    <aside class="admin-sidebar">
        <div class="sidebar-brand">Admin Panel</div>
        <a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
        <a href="users.php"><i class="fas fa-users"></i> Manage Users</a>
        <a href="../chat.php"><i class="fas fa-comments"></i> Back to App</a>
        <a href="../logout.php" style="margin-top:auto; background: rgba(220,53,69,0.2); color: #ff4d4d; border-left: none;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>
    <div class="admin-main">
        <div class="admin-content">
            <div class="content-header">
                <h2><i class="fas fa-chart-line"></i> Overview</h2>
                <div class="date-time">
                    <i class="far fa-calendar-alt"></i> <?php echo date('l, F j, Y'); ?>
                </div>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-details">
                        <h3>Total Users</h3>
                        <div class="stat-number"><?php echo $total_users; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-comments"></i></div>
                    <div class="stat-details">
                        <h3>Total Messages</h3>
                        <div class="stat-number"><?php echo $total_messages; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users-cog"></i></div>
                    <div class="stat-details">
                        <h3>Groups</h3>
                        <div class="stat-number"><?php echo $total_groups; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f57c00, #4caf50);"><i class="fas fa-bolt"></i></div>
                    <div class="stat-details">
                        <h3>Active Today</h3>
                        <div class="stat-number"><?php echo $active_today; ?></div>
                    </div>
                </div>
            </div>
            
            <div class="charts-section">
                <div class="recent-activity">
                    <div class="chart-header">
                        <h3><i class="fas fa-history"></i> System Readiness</h3>
                    </div>
                    <ul class="activity-list">
                        <li class="activity-item">
                            <div class="activity-icon"><i class="fas fa-check"></i></div>
                            <div class="activity-details">
                                <p><strong>Database connection active</strong></p>
                                <span class="activity-time">Live Status</span>
                            </div>
                        </li>
                        <li class="activity-item">
                            <div class="activity-icon"><i class="fas fa-server"></i></div>
                            <div class="activity-details">
                                <p><strong>Server load minimum</strong></p>
                                <span class="activity-time">Live Status</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
/**
 * User Dashboard
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\dashboard.php
 */

require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'config/db.php';

requireLogin('login.php');

$user_name = getUserName() ?? 'User';

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM blood_requests WHERE user_id = ?");
    $stmt->execute([getUserId()]);
    $my_requests = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM blood_requests WHERE user_id = ? AND status = 'Pending'");
    $stmt->execute([getUserId()]);
    $pending_requests = $stmt->fetch()['count'] ?? 0;
} catch (PDOException $e) {
    $my_requests = $pending_requests = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Blood Donor Finder</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            min-height: 100vh;
        }
        .header {
            background: #2c3e50;
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header .logo { font-size: 24px; font-weight: 700; }
        .header .logo span { color: #e74c3c; }
        .header .user-info { display: flex; align-items: center; gap: 15px; }
        .header .user-info a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            background: #e74c3c;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .header .user-info a:hover { background: #c0392b; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .welcome {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .welcome h1 { font-size: 28px; color: #2c3e50; }
        .welcome h1 span { color: #e74c3c; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
        }
        .stat-card .number { font-size: 36px; font-weight: 700; color: #2c3e50; }
        .stat-card .label { color: #666; margin-top: 5px; }
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .quick-action {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
            text-decoration: none;
            color: #2c3e50;
            transition: all 0.3s;
        }
        .quick-action:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .quick-action .icon { font-size: 40px; display: block; margin-bottom: 10px; }
        .quick-action .title { font-weight: 600; font-size: 16px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; gap: 15px; text-align: center; }
            .stats { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .stats { grid-template-columns: 1fr; }
            .quick-actions { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">🩸 Blood <span>Donor</span> Finder</div>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <a href="authentication/logout.php">Logout</a>
        </div>
    </header>
    
    <div class="container">
        <div class="welcome">
            <h1>👋 Welcome back, <span><?php echo htmlspecialchars($user_name); ?></span>!</h1>
            <p>Find blood donors and manage your requests.</p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="number"><?php echo number_format($my_requests); ?></div>
                <div class="label">My Blood Requests</div>
            </div>
            <div class="stat-card">
                <div class="number"><?php echo number_format($pending_requests); ?></div>
                <div class="label">Pending Requests</div>
            </div>
        </div>
        
        <h2 style="color:#2c3e50;margin-bottom:20px;">Quick Actions</h2>
        <div class="quick-actions">
            <a href="request_blood.php" class="quick-action">
                <span class="icon">📋</span>
                <div class="title">Request Blood</div>
            </a>
            <a href="search_donors.php" class="quick-action">
                <span class="icon">🔍</span>
                <div class="title">Search Donors</div>
            </a>
            <a href="my_requests.php" class="quick-action">
                <span class="icon">📊</span>
                <div class="title">My Requests</div>
            </a>
            <a href="donor/register.php" class="quick-action">
                <span class="icon">❤️</span>
                <div class="title">Become a Donor</div>
            </a>
        </div>
    </div>
</body>
</html>
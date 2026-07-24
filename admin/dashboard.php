<?php
/**
 * Admin Dashboard
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\admin\dashboard.php
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

requireAdmin('../login.php');

$page_title = 'Dashboard';
$user_name = getUserName() ?? 'Admin';

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE status = 'Active'");
    $total_users = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM donors WHERE status = 'Active'");
    $total_donors = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM donors WHERE status = 'Active' AND availability = 'Available'");
    $available_donors = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM blood_requests WHERE status = 'Pending'");
    $pending_requests = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $pdo->query("SELECT SUM(quantity) as total FROM blood_inventory");
    $total_inventory = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $pdo->query("SELECT bg.group_name, bi.quantity FROM blood_inventory bi JOIN blood_groups bg ON bi.blood_group_id = bg.group_id");
    $inventory_data = $stmt->fetchAll();
    
    $stmt = $pdo->query("SELECT br.*, u.first_name, u.last_name, bg.group_name, c.city_name 
                         FROM blood_requests br 
                         JOIN users u ON br.user_id = u.user_id 
                         JOIN blood_groups bg ON br.blood_group_id = bg.group_id 
                         JOIN cities c ON br.city_id = c.city_id 
                         ORDER BY br.request_date DESC LIMIT 5");
    $recent_requests = $stmt->fetchAll();
} catch (PDOException $e) {
    $total_users = $total_donors = $available_donors = 0;
    $pending_requests = $total_inventory = 0;
    $inventory_data = [];
    $recent_requests = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Blood Donor Finder</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            display: flex;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #2c3e50;
            color: white;
            min-height: 100vh;
            padding: 0;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            overflow-y: auto;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 20px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand .brand-icon { font-size: 30px; }
        .sidebar-brand .brand-text { font-size: 18px; font-weight: 700; color: white; }
        .sidebar-menu { padding: 20px 0; }
        .menu-label {
            padding: 10px 25px;
            font-size: 12px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.4);
            letter-spacing: 1px;
            font-weight: 600;
        }
        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 25px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .menu-item:hover {
            background: rgba(255,255,255,0.05);
            color: white;
            border-left-color: #e74c3c;
        }
        .menu-item.active {
            background: rgba(231, 76, 60, 0.15);
            color: white;
            border-left-color: #e74c3c;
        }
        .menu-item .menu-icon { font-size: 20px; width: 24px; text-align: center; }
        .menu-item .menu-text { font-size: 14px; }
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px 25px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .user-info .user-avatar { font-size: 30px; }
        .user-info .user-name { font-size: 14px; font-weight: 600; }
        .user-info .user-role { font-size: 12px; color: rgba(255,255,255,0.5); }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            width: calc(100% - 260px);
        }
        .top-header {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .top-header .page-title { font-size: 20px; font-weight: 600; color: #2c3e50; }
        .top-header .header-right { display: flex; align-items: center; gap: 20px; }
        .top-header .header-right .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e74c3c;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
        }
        .top-header .header-right .name { font-weight: 600; color: #2c3e50; }
        .page-content { padding: 30px; }
        
        /* Stats */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }
        .stat-card .stat-icon.blue { background: #e8f4fd; color: #3498db; }
        .stat-card .stat-icon.green { background: #e8f8f0; color: #27ae60; }
        .stat-card .stat-icon.red { background: #fde8e8; color: #e74c3c; }
        .stat-card .stat-icon.orange { background: #fef3e8; color: #f39c12; }
        .stat-card .stat-icon.purple { background: #f0e8fd; color: #8e44ad; }
        .stat-card .stat-info .stat-number { font-size: 28px; font-weight: 700; color: #2c3e50; }
        .stat-card .stat-info .stat-label { font-size: 14px; color: #666; margin-top: 2px; }
        
        /* Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .dashboard-card .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .dashboard-card .card-title a { font-size: 13px; color: #3498db; text-decoration: none; }
        .dashboard-card .card-title a:hover { text-decoration: underline; }
        
        /* Inventory Chart */
        .inventory-chart { display: flex; flex-direction: column; gap: 8px; }
        .inventory-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .inventory-row .label { width: 50px; font-weight: 600; font-size: 14px; color: #2c3e50; flex-shrink: 0; }
        .inventory-row .bar {
            flex: 1;
            height: 20px;
            background: #ecf0f1;
            border-radius: 10px;
            overflow: hidden;
        }
        .inventory-row .bar .fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s ease;
        }
        .inventory-row .bar .fill.red { background: #e74c3c; }
        .inventory-row .bar .fill.green { background: #27ae60; }
        .inventory-row .bar .fill.blue { background: #3498db; }
        .inventory-row .bar .fill.orange { background: #f39c12; }
        .inventory-row .bar .fill.purple { background: #8e44ad; }
        .inventory-row .bar .fill.teal { background: #1abc9c; }
        .inventory-row .value { width: 50px; text-align: right; font-size: 14px; color: #2c3e50; font-weight: 500; flex-shrink: 0; }
        
        /* Recent Items */
        .recent-list { display: flex; flex-direction: column; gap: 12px; }
        .recent-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .recent-item:last-child { border-bottom: none; }
        .recent-item .item-info { display: flex; flex-direction: column; gap: 2px; }
        .recent-item .item-info .item-title { font-size: 14px; font-weight: 500; color: #2c3e50; }
        .recent-item .item-info .item-sub { font-size: 12px; color: #999; }
        .recent-item .item-status {
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        .recent-item .item-status.pending { background: #fff3cd; color: #856404; }
        .recent-item .item-status.accepted { background: #d4edda; color: #155724; }
        .recent-item .item-status.rejected { background: #f8d7da; color: #721c24; }
        .recent-item .item-status.completed { background: #d1ecf1; color: #0c5460; }
        
        @media (max-width: 992px) {
            .dashboard-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .main-content { margin-left: 0; width: 100%; }
            .page-content { padding: 20px; }
        }
        @media (max-width: 600px) {
            .dashboard-stats { grid-template-columns: 1fr 1fr; }
            .stat-card .stat-info .stat-number { font-size: 22px; }
        }
        @media (max-width: 400px) {
            .dashboard-stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">🩸</span>
            <span class="brand-text">Blood Donor Admin</span>
        </div>
        <div class="sidebar-menu">
            <div class="menu-label">Main</div>
            <a href="dashboard.php" class="menu-item active">
                <span class="menu-icon">📊</span>
                <span class="menu-text">Dashboard</span>
            </a>
            <div class="menu-label">Management</div>
            <a href="donors.php" class="menu-item">
                <span class="menu-icon">❤️</span>
                <span class="menu-text">Donors</span>
            </a>
            <a href="requests.php" class="menu-item">
                <span class="menu-icon">📋</span>
                <span class="menu-text">Blood Requests</span>
            </a>
            <a href="inventory.php" class="menu-item">
                <span class="menu-icon">🏥</span>
                <span class="menu-text">Blood Inventory</span>
            </a>
            <a href="camps.php" class="menu-item">
                <span class="menu-icon">🏕️</span>
                <span class="menu-text">Camps</span>
            </a>
            <div class="menu-label">Account</div>
            <a href="../authentication/logout.php" class="menu-item">
                <span class="menu-icon">🚪</span>
                <span class="menu-text">Logout</span>
            </a>
        </div>
        <div class="sidebar-footer">
            <div class="user-info">
                <span class="user-avatar">👤</span>
                <div>
                    <div class="user-name"><?php echo htmlspecialchars($user_name); ?></div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <header class="top-header">
            <span class="page-title">Dashboard</span>
            <div class="header-right">
                <div class="avatar"><?php echo strtoupper(substr($user_name, 0, 1)); ?></div>
                <span class="name"><?php echo htmlspecialchars($user_name); ?></span>
            </div>
        </header>
        
        <div class="page-content">
            <!-- Stats -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon blue">👤</div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo number_format($total_users); ?></div>
                        <div class="stat-label">Total Users</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">❤️</div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo number_format($total_donors); ?></div>
                        <div class="stat-label">Total Donors</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">✅</div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo number_format($available_donors); ?></div>
                        <div class="stat-label">Available Donors</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">⏳</div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo number_format($pending_requests); ?></div>
                        <div class="stat-label">Pending Requests</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">🏥</div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo number_format($total_inventory); ?></div>
                        <div class="stat-label">Blood Units</div>
                    </div>
                </div>
            </div>
            
            <!-- Grid -->
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="card-title">
                        Blood Inventory by Group
                        <a href="inventory.php">View All →</a>
                    </div>
                    <div class="inventory-chart">
                        <?php if (empty($inventory_data)): ?>
                            <p style="color:#999;text-align:center;padding:20px;">No inventory data</p>
                        <?php else: ?>
                            <?php 
                            $max = max(array_column($inventory_data, 'quantity')) ?: 1;
                            $colors = ['red','green','blue','orange','purple','teal','pink','gray'];
                            $i=0;
                            foreach ($inventory_data as $item): 
                            ?>
                                <div class="inventory-row">
                                    <span class="label"><?php echo htmlspecialchars($item['group_name']); ?></span>
                                    <div class="bar">
                                        <div class="fill <?php echo $colors[$i % count($colors)]; ?>" 
                                             style="width: <?php echo ($item['quantity']/$max)*100; ?>%"></div>
                                    </div>
                                    <span class="value"><?php echo $item['quantity']; ?></span>
                                </div>
                            <?php $i++; endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-title">Quick Stats</div>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) as count FROM blood_requests");
                    $total_req = $stmt->fetch()['count'] ?? 0;
                    $stmt = $pdo->query("SELECT COUNT(*) as count FROM blood_requests WHERE status='Accepted'");
                    $accepted = $stmt->fetch()['count'] ?? 0;
                    $stmt = $pdo->query("SELECT COUNT(*) as count FROM blood_requests WHERE status='Rejected'");
                    $rejected = $stmt->fetch()['count'] ?? 0;
                    $stmt = $pdo->query("SELECT COUNT(*) as count FROM blood_requests WHERE status='Completed'");
                    $completed = $stmt->fetch()['count'] ?? 0;
                    ?>
                    <div style="display:flex;flex-direction:column;gap:12px;">
                        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0f0f0;">
                            <span>Blood Requests</span>
                            <span><strong><?php echo number_format($total_req); ?></strong></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0f0f0;">
                            <span>✓ Accepted</span>
                            <span><strong style="color:#27ae60;"><?php echo number_format($accepted); ?></strong></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0f0f0;">
                            <span>✗ Rejected</span>
                            <span><strong style="color:#e74c3c;"><?php echo number_format($rejected); ?></strong></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:8px 0;">
                            <span>✅ Completed</span>
                            <span><strong style="color:#3498db;"><?php echo number_format($completed); ?></strong></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Requests -->
            <div class="dashboard-card">
                <div class="card-title">
                    Recent Blood Requests
                    <a href="requests.php">View All →</a>
                </div>
                <div class="recent-list">
                    <?php if (empty($recent_requests)): ?>
                        <p style="color:#999;text-align:center;padding:20px;">No recent requests</p>
                    <?php else: ?>
                        <?php foreach ($recent_requests as $request): ?>
                            <div class="recent-item">
                                <div class="item-info">
                                    <span class="item-title">
                                        <?php echo htmlspecialchars($request['patient_name']); ?>
                                        <span style="color:#999;font-weight:normal;">
                                            (<?php echo htmlspecialchars($request['group_name']); ?>)
                                        </span>
                                    </span>
                                    <span class="item-sub">
                                        <?php echo htmlspecialchars($request['city_name']); ?> • 
                                        <?php echo date('M d, Y', strtotime($request['request_date'])); ?> • 
                                        By <?php echo htmlspecialchars($request['first_name'] . ' ' . $request['last_name']); ?>
                                    </span>
                                </div>
                                <span class="item-status <?php echo strtolower($request['status']); ?>">
                                    <?php echo ucfirst($request['status']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
/**
 * ============================================
 * ADMIN SIDEBAR
 * ============================================
 * 
 * This is the navigation sidebar for the admin panel.
 * It appears on the left side of every admin page.
 * 
 * File: sidebar.php
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\admin\includes\
 */

// Get current page for active link highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">🩸</span>
        <span class="brand-text">Blood Donor Admin</span>
    </div>
    
    <div class="sidebar-menu">
        <div class="menu-label">Main</div>
        <a href="dashboard.php" class="menu-item <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
            <span class="menu-icon">📊</span>
            <span class="menu-text">Dashboard</span>
        </a>
        
        <div class="menu-label">Management</div>
        <a href="donors.php" class="menu-item <?php echo $current_page === 'donors.php' ? 'active' : ''; ?>">
            <span class="menu-icon">❤️</span>
            <span class="menu-text">Donors</span>
        </a>
        <a href="users.php" class="menu-item <?php echo $current_page === 'users.php' ? 'active' : ''; ?>">
            <span class="menu-icon">👤</span>
            <span class="menu-text">Users</span>
        </a>
        <a href="requests.php" class="menu-item <?php echo $current_page === 'requests.php' ? 'active' : ''; ?>">
            <span class="menu-icon">📋</span>
            <span class="menu-text">Blood Requests</span>
        </a>
        <a href="inventory.php" class="menu-item <?php echo $current_page === 'inventory.php' ? 'active' : ''; ?>">
            <span class="menu-icon">🏥</span>
            <span class="menu-text">Blood Inventory</span>
        </a>
        <a href="camps.php" class="menu-item <?php echo $current_page === 'camps.php' ? 'active' : ''; ?>">
            <span class="menu-icon">🏕️</span>
            <span class="menu-text">Camps</span>
        </a>
        
        <div class="menu-label">Reports</div>
        <a href="reports.php" class="menu-item <?php echo $current_page === 'reports.php' ? 'active' : ''; ?>">
            <span class="menu-icon">📈</span>
            <span class="menu-text">Reports</span>
        </a>
        <a href="logs.php" class="menu-item <?php echo $current_page === 'logs.php' ? 'active' : ''; ?>">
            <span class="menu-icon">📝</span>
            <span class="menu-text">Activity Logs</span>
        </a>
        
        <div class="menu-label">Account</div>
        <a href="profile.php" class="menu-item <?php echo $current_page === 'profile.php' ? 'active' : ''; ?>">
            <span class="menu-icon">⚙️</span>
            <span class="menu-text">Settings</span>
        </a>
        <a href="../authentication/logout.php" class="menu-item">
            <span class="menu-icon">🚪</span>
            <span class="menu-text">Logout</span>
        </a>
    </div>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <span class="user-avatar">👤</span>
            <div>
                <div class="user-name"><?php echo htmlspecialchars(getUserName() ?? 'Admin'); ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
    </div>
</div>

<style>
.sidebar {
    width: 260px;
    background: #2c3e50;
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    overflow-y: auto;
    z-index: 100;
    transition: transform 0.3s ease;
}

.sidebar-brand {
    padding: 20px 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.sidebar-brand .brand-icon {
    font-size: 30px;
}

.sidebar-brand .brand-text {
    font-size: 18px;
    font-weight: 700;
    color: white;
}

.sidebar-menu {
    padding: 20px 0;
}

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

.menu-item .menu-icon {
    font-size: 20px;
    width: 24px;
    text-align: center;
}

.menu-item .menu-text {
    font-size: 14px;
}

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

.user-info .user-avatar {
    font-size: 30px;
}

.user-info .user-name {
    font-size: 14px;
    font-weight: 600;
}

.user-info .user-role {
    font-size: 12px;
    color: rgba(255,255,255,0.5);
}

/* Mobile responsive */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        width: 280px;
    }
    
    .sidebar.open {
        transform: translateX(0);
    }
}
</style>
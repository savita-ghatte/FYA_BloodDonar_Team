<?php
/**
 * ============================================
 * ADMIN HEADER
 * ============================================
 * 
 * This is the header for the admin panel.
 * It appears at the top of every admin page.
 * 
 * File: header.php
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\admin\includes\
 */

// Get current page name
$page_title = $page_title ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
        }
        
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            padding: 0;
        }
        
        /* Top Header */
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
        
        .top-header .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .top-header .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #333;
            padding: 5px;
        }
        
        .top-header .page-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .top-header .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .top-header .header-right .notification {
            position: relative;
            cursor: pointer;
            font-size: 20px;
            color: #666;
        }
        
        .top-header .header-right .notification .badge {
            position: absolute;
            top: -5px;
            right: -8px;
            background: #e74c3c;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 50%;
            font-weight: 600;
        }
        
        .top-header .header-right .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .top-header .header-right .admin-info .avatar {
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
        
        .top-header .header-right .admin-info .name {
            font-weight: 600;
            color: #2c3e50;
        }
        
        /* Page Content */
        .page-content {
            padding: 30px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
            
            .top-header .menu-toggle {
                display: block;
            }
            
            .top-header .page-title {
                font-size: 18px;
            }
            
            .top-header .header-right .admin-info .name {
                display: none;
            }
            
            .page-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="main-content">
        <!-- Top Header -->
        <header class="top-header">
            <div class="header-left">
                <button class="menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="page-title"><?php echo htmlspecialchars($page_title); ?></span>
            </div>
            
            <div class="header-right">
                <div class="notification">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </div>
                <div class="admin-info">
                    <div class="avatar">
                        <?php 
                        $name = getUserName() ?? 'Admin';
                        echo strtoupper(substr($name, 0, 1));
                        ?>
                    </div>
                    <span class="name"><?php echo htmlspecialchars($name); ?></span>
                </div>
            </div>
        </header>
        
        <!-- Page Content -->
        <div class="page-content">
<?php
/**
 * Advanced User Dashboard
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\dashboard.php
 */

require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'config/db.php';

requireLogin('login.php');

$user_id = getUserId();
$user_name = getUserName() ?? 'User';

// Fetch statistics and recent data safely
try {
    // User request stats
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM blood_requests WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $my_requests = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM blood_requests WHERE user_id = ? AND status = 'Pending'");
    $stmt->execute([$user_id]);
    $pending_requests = $stmt->fetch()['count'] ?? 0;

    // Platform-wide metrics
    $avail_donors = $pdo->query("SELECT COUNT(*) as count FROM donors WHERE availability = 'Available' AND status = 'Active'")->fetch()['count'] ?? 0;
    $active_camps = $pdo->query("SELECT COUNT(*) as count FROM camps WHERE status IN ('Ongoing', 'Upcoming')")->fetch()['count'] ?? 0;

    // Recent Urgent Blood Requests
    $recent_requests_query = "SELECT br.*, bg.group_name, c.city_name 
                              FROM blood_requests br
                              JOIN blood_groups bg ON br.blood_group_id = bg.group_id
                              JOIN cities c ON br.city_id = c.city_id
                              WHERE br.status = 'Pending'
                              ORDER BY br.request_date DESC LIMIT 4";
    $recent_requests = $pdo->query($recent_requests_query)->fetchAll();

    // Upcoming Blood Camps
    $camps_query = "SELECT camp.*, c.city_name 
                    FROM camps camp
                    JOIN cities c ON camp.city_id = c.city_id
                    WHERE camp.status IN ('Ongoing', 'Upcoming')
                    ORDER BY camp.start_date ASC LIMIT 3";
    $upcoming_camps = $pdo->query($camps_query)->fetchAll();

} catch (PDOException $e) {
    $my_requests = $pending_requests = $avail_donors = $active_camps = 0;
    $recent_requests = [];
    $upcoming_camps = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Blood Donor Finder</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .grid-two-column {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-top: 30px;
        }
        .widget-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 24px;
        }
        .widget-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .widget-card-header h3 {
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .request-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: var(--radius-md);
            margin-bottom: 12px;
            transition: all 0.25s ease;
        }
        .request-item-row:hover {
            border-color: rgba(225, 29, 72, 0.3);
            background: #ffffff;
            box-shadow: var(--shadow-sm);
        }
        .camp-badge {
            background: #e0e7ff;
            color: #4338ca;
            padding: 4px 10px;
            border-radius: var(--radius-full);
            font-size: 12px;
            font-weight: 700;
        }
        @media (max-width: 992px) {
            .grid-two-column { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="header-container">
            <a href="dashboard.php" class="brand-logo">
                <div class="logo-icon">
                    <i class="fa-solid fa-droplet"></i>
                </div>
                Blood <span>Donor</span> Finder
            </a>
            
            <nav class="nav-links-list">
                <a href="dashboard.php" class="nav-link-item active"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="request_blood.php" class="nav-link-item"><i class="fa-solid fa-hand-holding-medical"></i> Request Blood</a>
                <a href="search_donors.php" class="nav-link-item"><i class="fa-solid fa-magnifying-glass"></i> Search Donors</a>
                <a href="my_requests.php" class="nav-link-item"><i class="fa-solid fa-chart-pie"></i> My Requests</a>
                <a href="donor/register.php" class="nav-link-item"><i class="fa-solid fa-heart"></i> Become a Donor</a>
            </nav>

            <div class="user-nav-profile">
                <div class="user-badge-pill">
                    <i class="fa-solid fa-user-circle" style="color:#fb7185;font-size:16px;"></i>
                    <?php echo htmlspecialchars($user_name); ?>
                </div>
                <a href="authentication/logout.php" class="btn-nav-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <main class="main-container">
        <!-- WELCOME HERO BANNER -->
        <div class="welcome-hero-card">
            <div class="welcome-hero-content">
                <h1>👋 Welcome back, <span><?php echo htmlspecialchars($user_name); ?></span>!</h1>
                <p>Manage your blood requests, locate verified donors in real-time, and make a life-saving impact today.</p>
                <div style="margin-top: 20px; display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="request_blood.php" class="btn-primary-gradient" style="width: auto; padding: 12px 24px; font-size: 15px;">
                        <i class="fa-solid fa-plus-circle"></i> Post Urgent Blood Request
                    </a>
                    <a href="search_donors.php" class="btn-nav-logout" style="background: rgba(255,255,255,0.1); color: #fff; border-color: rgba(255,255,255,0.2); padding: 12px 24px; font-size: 15px; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-magnifying-glass"></i> Find Donors Nearby
                    </a>
                </div>
            </div>
        </div>

        <!-- STATS CARDS GRID -->
        <div class="stats-container-grid">
            <div class="modern-stat-card">
                <div class="stat-icon-wrapper stat-icon-red">
                    <i class="fa-solid fa-notes-medical"></i>
                </div>
                <div class="stat-info-details">
                    <div class="stat-number"><?php echo number_format($my_requests); ?></div>
                    <div class="stat-label">My Blood Requests</div>
                </div>
            </div>

            <div class="modern-stat-card">
                <div class="stat-icon-wrapper stat-icon-amber">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-info-details">
                    <div class="stat-number"><?php echo number_format($pending_requests); ?></div>
                    <div class="stat-label">Pending Requests</div>
                </div>
            </div>

            <div class="modern-stat-card">
                <div class="stat-icon-wrapper stat-icon-green">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div class="stat-info-details">
                    <div class="stat-number"><?php echo number_format($avail_donors); ?></div>
                    <div class="stat-label">Available Donors</div>
                </div>
            </div>

            <div class="modern-stat-card">
                <div class="stat-icon-wrapper stat-icon-blue">
                    <i class="fa-solid fa-tent"></i>
                </div>
                <div class="stat-info-details">
                    <div class="stat-number"><?php echo number_format($active_camps); ?></div>
                    <div class="stat-label">Donation Camps</div>
                </div>
            </div>
        </div>

        <!-- QUICK ACTIONS SECTION -->
        <div class="section-heading-wrapper">
            <h2><i class="fa-solid fa-bolt-lightning" style="color:#e11d48;"></i> Quick Actions</h2>
        </div>

        <div class="quick-actions-modern-grid">
            <a href="request_blood.php" class="action-card-item">
                <div class="action-icon-box action-icon-request">
                    <i class="fa-solid fa-hand-holding-medical"></i>
                </div>
                <div class="action-title">Request Blood</div>
                <div class="action-desc">Post an urgent requirement for blood and notify donors instantly</div>
            </a>

            <a href="search_donors.php" class="action-card-item">
                <div class="action-icon-box action-icon-search">
                    <i class="fa-solid fa-users-viewfinder"></i>
                </div>
                <div class="action-title">Search Donors</div>
                <div class="action-desc">Filter verified donors by blood group, city location, & availability</div>
            </a>

            <a href="my_requests.php" class="action-card-item">
                <div class="action-icon-box action-icon-myreq">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <div class="action-title">My Requests</div>
                <div class="action-desc">Track real-time status and manage all your submitted requests</div>
            </a>

            <a href="donor/register.php" class="action-card-item">
                <div class="action-icon-box action-icon-donor">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <div class="action-title">Become a Donor</div>
                <div class="action-desc">Register as a donor or toggle your active availability status</div>
            </a>
        </div>

        <!-- MAIN DASHBOARD CONTENT GRID -->
        <div class="grid-two-column">
            <!-- RECENT URGENT REQUESTS -->
            <div class="widget-card">
                <div class="widget-card-header">
                    <h3><i class="fa-solid fa-triangle-exclamation" style="color:#e11d48;"></i> Live Urgent Blood Requests</h3>
                    <a href="search_donors.php" style="color:var(--primary);font-size:13px;font-weight:700;text-decoration:none;">View All Donors →</a>
                </div>

                <?php if (empty($recent_requests)): ?>
                    <p style="color:var(--text-muted);text-align:center;padding:30px 0;">No active pending requests at the moment.</p>
                <?php else: ?>
                    <?php foreach ($recent_requests as $req): ?>
                        <div class="request-item-row">
                            <div style="display:flex;align-items:center;gap:15px;">
                                <span class="blood-badge"><?php echo htmlspecialchars($req['group_name']); ?></span>
                                <div>
                                    <h4 style="font-size:15px;color:var(--text-primary);"><?php echo htmlspecialchars($req['patient_name']); ?></h4>
                                    <p style="font-size:13px;color:var(--text-secondary);">📍 <?php echo htmlspecialchars($req['city_name']); ?> • Hospital: <?php echo htmlspecialchars($req['hospital_name']); ?></p>
                                </div>
                            </div>
                            <div style="text-align:right;">
                                <span class="status-indicator-badge available" style="background:#fee2e2;color:#991b1b;">
                                    ⚡ <?php echo htmlspecialchars($req['urgency']); ?> Urgency
                                </span>
                                <p style="font-size:12px;color:var(--text-muted);margin-top:4px;">Needed by <?php echo date('d M Y', strtotime($req['required_by'])); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- UPCOMING BLOOD CAMPS -->
            <div class="widget-card">
                <div class="widget-card-header">
                    <h3><i class="fa-solid fa-hospital-user" style="color:#6366f1;"></i> Donation Camps</h3>
                </div>

                <?php if (empty($upcoming_camps)): ?>
                    <p style="color:var(--text-muted);text-align:center;padding:30px 0;">No upcoming camps listed.</p>
                <?php else: ?>
                    <?php foreach ($upcoming_camps as $camp): ?>
                        <div style="padding:14px;background:#f8fafc;border-radius:var(--radius-md);margin-bottom:12px;border:1px solid #e2e8f0;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                                <h4 style="font-size:14px;color:var(--text-primary);"><?php echo htmlspecialchars($camp['camp_name']); ?></h4>
                                <span class="camp-badge"><?php echo htmlspecialchars($camp['status']); ?></span>
                            </div>
                            <p style="font-size:13px;color:var(--text-secondary);">📍 <?php echo htmlspecialchars($camp['location'] . ', ' . $camp['city_name']); ?></p>
                            <p style="font-size:12px;color:var(--text-muted);margin-top:4px;">📅 <?php echo date('d M Y', strtotime($camp['start_date'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
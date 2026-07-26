<?php
/**
 * Search Donors Page - Advanced Design
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\search_donors.php
 */

require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'config/db.php';

requireLogin('login.php');

$user_name = getUserName() ?? 'User';
$bg_filter   = isset($_GET['blood_group']) ? (int)$_GET['blood_group'] : '';
$city_filter = isset($_GET['city']) ? (int)$_GET['city'] : '';
$avail_filter = isset($_GET['availability']) ? sanitize($_GET['availability']) : 'Available';

// Fetch Blood Groups and Cities for dropdowns
try {
    $blood_groups = $pdo->query("SELECT * FROM blood_groups ORDER BY group_name ASC")->fetchAll();
    $cities = $pdo->query("SELECT * FROM cities ORDER BY city_name ASC")->fetchAll();
} catch (PDOException $e) {
    $blood_groups = [];
    $cities = [];
}

// Build query
$where_clauses = ["d.status = 'Active'"];
$params = [];

if (!empty($bg_filter)) {
    $where_clauses[] = "d.blood_group_id = ?";
    $params[] = $bg_filter;
}

if (!empty($city_filter)) {
    $where_clauses[] = "d.city_id = ?";
    $params[] = $city_filter;
}

if (!empty($avail_filter) && $avail_filter !== 'All') {
    $where_clauses[] = "d.availability = ?";
    $params[] = $avail_filter;
}

$where_sql = implode(' AND ', $where_clauses);

$query = "SELECT d.*, bg.group_name, c.city_name, c.state 
          FROM donors d
          JOIN blood_groups bg ON d.blood_group_id = bg.group_id
          JOIN cities c ON d.city_id = c.city_id
          WHERE {$where_sql}
          ORDER BY d.availability ASC, d.total_donations DESC, d.first_name ASC";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $donors = $stmt->fetchAll();
} catch (PDOException $e) {
    $donors = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Donors - Blood Donor Finder</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .filter-glass-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 32px;
        }
        .filter-row-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 140px 100px;
            gap: 16px;
            align-items: end;
        }
        .donor-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }
        .donor-card-modern {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .donor-card-modern:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(225, 29, 72, 0.25);
        }
        .donor-avatar-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #ffe4e6;
            color: #e11d48;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
        }
        @media (max-width: 768px) {
            .filter-row-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="header-container">
            <a href="dashboard.php" class="brand-logo">
                <div class="logo-icon"><i class="fa-solid fa-droplet"></i></div>
                Blood <span>Donor</span> Finder
            </a>
            
            <nav class="nav-links-list">
                <a href="dashboard.php" class="nav-link-item"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="request_blood.php" class="nav-link-item"><i class="fa-solid fa-hand-holding-medical"></i> Request Blood</a>
                <a href="search_donors.php" class="nav-link-item active"><i class="fa-solid fa-magnifying-glass"></i> Search Donors</a>
                <a href="my_requests.php" class="nav-link-item"><i class="fa-solid fa-chart-pie"></i> My Requests</a>
                <a href="donor/register.php" class="nav-link-item"><i class="fa-solid fa-heart"></i> Become a Donor</a>
            </nav>

            <div class="user-nav-profile">
                <div class="user-badge-pill">
                    <i class="fa-solid fa-user-circle" style="color:#fb7185;"></i>
                    <?php echo htmlspecialchars($user_name); ?>
                </div>
                <a href="authentication/logout.php" class="btn-nav-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </div>
        </div>
    </header>

    <main class="main-container">
        <!-- FILTER BAR -->
        <div class="filter-glass-card">
            <h2 style="font-size:20px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                <i class="fa-solid fa-sliders" style="color:var(--primary);"></i> Search & Filter Donors
            </h2>
            <form action="search_donors.php" method="GET" class="filter-row-grid">
                <div class="form-group-custom" style="margin-bottom:0;">
                    <label class="form-label-custom">Blood Group</label>
                    <select name="blood_group" class="form-control-custom">
                        <option value="">All Blood Groups</option>
                        <?php foreach ($blood_groups as $bg): ?>
                            <option value="<?php echo $bg['group_id']; ?>" <?php echo $bg_filter == $bg['group_id'] ? 'selected' : ''; ?>>
                                🩸 <?php echo htmlspecialchars($bg['group_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group-custom" style="margin-bottom:0;">
                    <label class="form-label-custom">City / Location</label>
                    <select name="city" class="form-control-custom">
                        <option value="">All Cities</option>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?php echo $c['city_id']; ?>" <?php echo $city_filter == $c['city_id'] ? 'selected' : ''; ?>>
                                📍 <?php echo htmlspecialchars($c['city_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group-custom" style="margin-bottom:0;">
                    <label class="form-label-custom">Availability</label>
                    <select name="availability" class="form-control-custom">
                        <option value="Available" <?php echo $avail_filter === 'Available' ? 'selected' : ''; ?>>Available Donors Only</option>
                        <option value="All" <?php echo $avail_filter === 'All' ? 'selected' : ''; ?>>Show All Donors</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary-gradient" style="padding:12px;font-size:14px;height:46px;">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>
                <a href="search_donors.php" class="btn-nav-logout" style="background:#e2e8f0;color:#475569;border:none;height:46px;display:flex;align-items:center;justify-content:center;text-decoration:none;">
                    Reset
                </a>
            </form>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
            <h3 style="font-size:20px;color:var(--text-primary);">Matched Donors (<?php echo count($donors); ?>)</h3>
        </div>

        <?php if (empty($donors)): ?>
            <div style="background:#fff;padding:60px 20px;text-align:center;border-radius:var(--radius-lg);border:1px solid var(--card-border);">
                <i class="fa-solid fa-user-slash" style="font-size:48px;color:var(--text-muted);margin-bottom:16px;"></i>
                <h3 style="color:var(--text-primary);font-size:20px;">No Matching Donors Found</h3>
                <p style="color:var(--text-muted);margin-top:6px;">Try adjusting your city or blood group filter.</p>
            </div>
        <?php else: ?>
            <div class="donor-cards-grid">
                <?php foreach ($donors as $donor): ?>
                    <div class="donor-card-modern">
                        <div>
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;">
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <div class="donor-avatar-circle">
                                        <?php echo strtoupper(substr($donor['first_name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <h4 style="font-size:17px;color:var(--text-primary);"><?php echo htmlspecialchars($donor['first_name'] . ' ' . $donor['last_name']); ?></h4>
                                        <p style="font-size:13px;color:var(--text-muted);margin-top:2px;">📍 <?php echo htmlspecialchars($donor['city_name'] . ', ' . $donor['state']); ?></p>
                                    </div>
                                </div>
                                <span class="blood-badge"><?php echo htmlspecialchars($donor['group_name']); ?></span>
                            </div>

                            <div style="font-size:14px;color:var(--text-secondary);line-height:2;margin-bottom:20px;">
                                <div><i class="fa-solid fa-phone" style="color:var(--primary);width:20px;"></i> <strong>Phone:</strong> <?php echo htmlspecialchars($donor['phone']); ?></div>
                                <div><i class="fa-solid fa-envelope" style="color:#6366f1;width:20px;"></i> <strong>Email:</strong> <?php echo htmlspecialchars($donor['email']); ?></div>
                                <div><i class="fa-solid fa-award" style="color:#f59e0b;width:20px;"></i> <strong>Donations:</strong> <?php echo (int)$donor['total_donations']; ?> time(s)</div>
                                <div style="margin-top:6px;">
                                    <span class="status-indicator-badge <?php echo $donor['availability'] === 'Available' ? 'available' : 'unavailable'; ?>">
                                        <span class="status-indicator-dot"></span>
                                        <?php echo htmlspecialchars($donor['availability']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <a href="request_blood.php?blood_group=<?php echo $donor['blood_group_id']; ?>&city=<?php echo $donor['city_id']; ?>" 
                           class="btn-primary-gradient" 
                           style="padding:10px;font-size:14px;text-decoration:none;box-shadow:none;">
                            <i class="fa-solid fa-paper-plane"></i> Request Blood
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>

<?php
/**
 * My Requests Page - Advanced Design
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\my_requests.php
 */

require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'config/db.php';

requireLogin('login.php');

$user_id = getUserId();
$user_name = getUserName() ?? 'User';
$flash_message = getFlashMessage();

// Handle Cancel Action
if (isset($_GET['action']) && $_GET['action'] === 'cancel' && isset($_GET['id'])) {
    $request_id = (int)$_GET['id'];
    try {
        $stmt = $pdo->prepare("UPDATE blood_requests SET status = 'Rejected' WHERE request_id = ? AND user_id = ? AND status = 'Pending'");
        $stmt->execute([$request_id, $user_id]);
        if ($stmt->rowCount() > 0) {
            setFlashMessage('success', 'Blood request cancelled successfully.');
        } else {
            setFlashMessage('error', 'Unable to cancel request or request already processed.');
        }
    } catch (PDOException $e) {
        setFlashMessage('error', 'Database error while cancelling request.');
    }
    redirect('my_requests.php');
}

// Fetch stats
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM blood_requests WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_req = $stmt->fetch()['total'] ?? 0;

    $stmt = $pdo->prepare("SELECT COUNT(*) as pending FROM blood_requests WHERE user_id = ? AND status = 'Pending'");
    $stmt->execute([$user_id]);
    $pending_req = $stmt->fetch()['pending'] ?? 0;

    $stmt = $pdo->prepare("SELECT COUNT(*) as accepted FROM blood_requests WHERE user_id = ? AND status = 'Accepted'");
    $stmt->execute([$user_id]);
    $accepted_req = $stmt->fetch()['accepted'] ?? 0;

    $stmt = $pdo->prepare("SELECT COUNT(*) as completed FROM blood_requests WHERE user_id = ? AND status = 'Completed'");
    $stmt->execute([$user_id]);
    $completed_req = $stmt->fetch()['completed'] ?? 0;

} catch (PDOException $e) {
    $total_req = $pending_req = $accepted_req = $completed_req = 0;
}

// Fetch requests
try {
    $sql = "SELECT br.*, bg.group_name, c.city_name, c.state
            FROM blood_requests br
            JOIN blood_groups bg ON br.blood_group_id = bg.group_id
            JOIN cities c ON br.city_id = c.city_id
            WHERE br.user_id = ?
            ORDER BY br.request_date DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $requests = $stmt->fetchAll();
} catch (PDOException $e) {
    $requests = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests - Blood Donor Finder</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .table-responsive-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow-x: auto;
        }
        .modern-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        .modern-table th, .modern-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
        }
        .modern-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .modern-table tr:hover { background: #f8fafc; }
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
                <a href="search_donors.php" class="nav-link-item"><i class="fa-solid fa-magnifying-glass"></i> Search Donors</a>
                <a href="my_requests.php" class="nav-link-item active"><i class="fa-solid fa-chart-pie"></i> My Requests</a>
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
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:16px;">
            <div>
                <h2 style="font-size:26px;color:var(--text-primary);">📊 My Blood Requests</h2>
                <p style="color:var(--text-muted);font-size:14px;margin-top:4px;">Monitor status updates and manage your active requests</p>
            </div>
            <a href="request_blood.php" class="btn-primary-gradient" style="width:auto;padding:12px 24px;font-size:14px;text-decoration:none;">
                <i class="fa-solid fa-plus"></i> Post New Request
            </a>
        </div>

        <?php if ($flash_message): ?>
            <div style="padding:14px 18px;border-radius:var(--radius-md);margin-bottom:24px;font-weight:600;<?php echo $flash_message['type'] === 'error' ? 'background:#fee2e2;color:#991b1b;' : 'background:#dcfce7;color:#15803d;'; ?>">
                <?php echo htmlspecialchars($flash_message['message']); ?>
            </div>
        <?php endif; ?>

        <!-- STATS GRID -->
        <div class="stats-container-grid">
            <div class="modern-stat-card">
                <div class="stat-icon-wrapper stat-icon-blue"><i class="fa-solid fa-list-check"></i></div>
                <div class="stat-info-details">
                    <div class="stat-number"><?php echo $total_req; ?></div>
                    <div class="stat-label">Total Submitted</div>
                </div>
            </div>
            <div class="modern-stat-card">
                <div class="stat-icon-wrapper stat-icon-amber"><i class="fa-solid fa-hourglass-half"></i></div>
                <div class="stat-info-details">
                    <div class="stat-number"><?php echo $pending_req; ?></div>
                    <div class="stat-label">Pending Approval</div>
                </div>
            </div>
            <div class="modern-stat-card">
                <div class="stat-icon-wrapper stat-icon-green"><i class="fa-solid fa-handshake"></i></div>
                <div class="stat-info-details">
                    <div class="stat-number"><?php echo $accepted_req; ?></div>
                    <div class="stat-label">Accepted / Matched</div>
                </div>
            </div>
            <div class="modern-stat-card">
                <div class="stat-icon-wrapper stat-icon-red"><i class="fa-solid fa-circle-check"></i></div>
                <div class="stat-info-details">
                    <div class="stat-number"><?php echo $completed_req; ?></div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
        </div>

        <!-- REQUESTS TABLE CARD -->
        <div class="table-responsive-card">
            <?php if (empty($requests)): ?>
                <div style="text-align:center;padding:50px 20px;color:var(--text-muted);">
                    <i class="fa-solid fa-folder-open" style="font-size:40px;margin-bottom:12px;"></i>
                    <p style="font-size:16px;">You haven't submitted any blood requests yet.</p>
                    <a href="request_blood.php" style="color:var(--primary);font-weight:700;margin-top:8px;display:inline-block;">Create your first request →</a>
                </div>
            <?php else: ?>
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient Name</th>
                            <th>Group</th>
                            <th>Location / Hospital</th>
                            <th>Units</th>
                            <th>Urgency</th>
                            <th>Required By</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $req): ?>
                            <tr>
                                <td><strong style="color:var(--text-muted);">#<?php echo $req['request_id']; ?></strong></td>
                                <td>
                                    <strong style="color:var(--text-primary);font-size:15px;"><?php echo htmlspecialchars($req['patient_name']); ?></strong><br>
                                    <small style="color:var(--text-muted);">📞 <?php echo htmlspecialchars($req['contact_person']); ?> (<?php echo htmlspecialchars($req['phone']); ?>)</small>
                                </td>
                                <td><span class="blood-badge"><?php echo htmlspecialchars($req['group_name']); ?></span></td>
                                <td>
                                    <strong>📍 <?php echo htmlspecialchars($req['city_name']); ?></strong><br>
                                    <small style="color:var(--text-muted);"><?php echo htmlspecialchars($req['hospital_name']); ?></small>
                                </td>
                                <td><strong><?php echo (int)$req['quantity_needed']; ?></strong> unit(s)</td>
                                <td>
                                    <span class="status-indicator-badge" style="<?php echo $req['urgency'] === 'High' ? 'background:#fee2e2;color:#991b1b;' : 'background:#fef3c7;color:#92400e;'; ?>">
                                        ⚡ <?php echo htmlspecialchars($req['urgency']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($req['required_by'])); ?></td>
                                <td>
                                    <span class="status-indicator-badge <?php echo $req['status'] === 'Accepted' || $req['status'] === 'Completed' ? 'available' : 'unavailable'; ?>">
                                        <?php echo htmlspecialchars($req['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($req['status'] === 'Pending'): ?>
                                        <a href="my_requests.php?action=cancel&id=<?php echo $req['request_id']; ?>" 
                                           class="btn-nav-logout" 
                                           style="padding:4px 10px;font-size:12px;"
                                           onclick="return confirm('Cancel this request?');">
                                            Cancel
                                        </a>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted);font-size:12px;">--</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>

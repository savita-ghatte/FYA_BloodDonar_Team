<?php
/**
 * Become a Donor / Donor Portal - Advanced Design
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\donor\register.php
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

$flash_message = getFlashMessage();
$errors = [];

$user_id = getUserId();
$user_name = getUserName() ?? 'User';
$user_email = getUserEmail();
$is_logged_in = isLoggedIn();

$donor_profile = null;
$user_info = null;

// Fetch Blood Groups & Cities
try {
    $blood_groups = $pdo->query("SELECT * FROM blood_groups ORDER BY group_name ASC")->fetchAll();
    $cities = $pdo->query("SELECT * FROM cities ORDER BY city_name ASC")->fetchAll();
} catch (PDOException $e) {
    $blood_groups = [];
    $cities = [];
}

if ($is_logged_in) {
    // Check if current user is registered as a donor
    try {
        $stmt = $pdo->prepare("SELECT d.*, bg.group_name, c.city_name 
                               FROM donors d
                               JOIN blood_groups bg ON d.blood_group_id = bg.group_id
                               JOIN cities c ON d.city_id = c.city_id
                               WHERE d.user_id = ? OR d.email = ?");
        $stmt->execute([$user_id, $user_email]);
        $donor_profile = $stmt->fetch();

        // Get user info
        $stmt_u = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt_u->execute([$user_id]);
        $user_info = $stmt_u->fetch() ?: [];

    } catch (PDOException $e) {
        $donor_profile = null;
    }
}

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Action 1: Toggle Donor Availability
    if ($action === 'toggle_availability' && $donor_profile) {
        $new_status = ($donor_profile['availability'] === 'Available') ? 'Unavailable' : 'Available';
        try {
            $stmt = $pdo->prepare("UPDATE donors SET availability = ? WHERE donor_id = ?");
            $stmt->execute([$new_status, $donor_profile['donor_id']]);
            setFlashMessage('success', "Your donor availability status is now '$new_status'.");
            redirect('register.php');
        } catch (PDOException $e) {
            setFlashMessage('error', 'Failed to update availability status.');
        }
    }

    // Action 2: Update Donor Profile
    if ($action === 'update_profile' && $donor_profile) {
        $weight = sanitize($_POST['weight'] ?? null);
        $last_donation_date = sanitize($_POST['last_donation_date'] ?? null);
        
        try {
            $stmt = $pdo->prepare("UPDATE donors SET weight = ?, last_donation_date = ? WHERE donor_id = ?");
            $stmt->execute([$weight ?: null, $last_donation_date ?: null, $donor_profile['donor_id']]);
            setFlashMessage('success', "Donor profile details updated successfully!");
            redirect('register.php');
        } catch (PDOException $e) {
            setFlashMessage('error', 'Failed to update donor details.');
        }
    }

    // Action 3: Logged-in User Registers as Donor
    if ($action === 'register_existing_user' && $is_logged_in && !$donor_profile) {
        $blood_group_id = sanitize($_POST['blood_group_id'] ?? '');
        $city_id        = sanitize($_POST['city_id'] ?? '');
        $date_of_birth  = sanitize($_POST['date_of_birth'] ?? null);
        $gender         = sanitize($_POST['gender'] ?? null);
        $weight         = sanitize($_POST['weight'] ?? null);
        $phone          = sanitize($_POST['phone'] ?? '');

        if (empty($blood_group_id)) $errors['blood_group_id'] = 'Blood group is required';
        if (empty($city_id)) $errors['city_id'] = 'City is required';
        if (isEmpty($phone)) $errors['phone'] = 'Phone number is required';

        if (empty($errors)) {
            try {
                $sql = "INSERT INTO donors (user_id, first_name, last_name, email, phone, password, blood_group_id, city_id, date_of_birth, gender, weight, availability, verified, status)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Available', 'Yes', 'Active')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $user_id,
                    $user_info['first_name'],
                    $user_info['last_name'],
                    $user_info['email'],
                    $phone,
                    $user_info['password'],
                    $blood_group_id,
                    $city_id,
                    $date_of_birth ?: null,
                    $gender ?: null,
                    $weight ?: null
                ]);

                // Link user record
                $stmt_u = $pdo->prepare("UPDATE users SET blood_group_id = ?, city_id = ? WHERE user_id = ?");
                $stmt_u->execute([$blood_group_id, $city_id, $user_id]);

                setFlashMessage('success', '🎉 Congratulations! You are now registered as an active Blood Donor!');
                redirect('register.php');
            } catch (PDOException $e) {
                $errors['database'] = 'Failed to register as donor: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Donor - Blood Donor Finder</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        .profile-hero-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 768px) {
            .profile-hero-grid, .form-grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="header-container">
            <a href="../dashboard.php" class="brand-logo">
                <div class="logo-icon"><i class="fa-solid fa-droplet"></i></div>
                Blood <span>Donor</span> Finder
            </a>
            
            <nav class="nav-links-list">
                <?php if ($is_logged_in): ?>
                    <a href="../dashboard.php" class="nav-link-item"><i class="fa-solid fa-house"></i> Dashboard</a>
                    <a href="../request_blood.php" class="nav-link-item"><i class="fa-solid fa-hand-holding-medical"></i> Request Blood</a>
                    <a href="../search_donors.php" class="nav-link-item"><i class="fa-solid fa-magnifying-glass"></i> Search Donors</a>
                    <a href="../my_requests.php" class="nav-link-item"><i class="fa-solid fa-chart-pie"></i> My Requests</a>
                    <a href="register.php" class="nav-link-item active"><i class="fa-solid fa-heart"></i> Become a Donor</a>
                <?php else: ?>
                    <a href="../index.php" class="nav-link-item">Home</a>
                    <a href="../login.php" class="nav-link-item">Login</a>
                    <a href="../register.php" class="nav-link-item">Register</a>
                <?php endif; ?>
            </nav>

            <div class="user-nav-profile">
                <?php if ($is_logged_in): ?>
                    <div class="user-badge-pill">
                        <i class="fa-solid fa-user-circle" style="color:#fb7185;"></i>
                        <?php echo htmlspecialchars($user_name); ?>
                    </div>
                    <a href="../authentication/logout.php" class="btn-nav-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="main-container" style="max-width: 900px;">
        <?php if ($flash_message): ?>
            <div style="padding:14px 18px;border-radius:var(--radius-md);margin-bottom:24px;font-weight:600;<?php echo $flash_message['type'] === 'error' ? 'background:#fee2e2;color:#991b1b;' : 'background:#dcfce7;color:#15803d;'; ?>">
                <?php echo htmlspecialchars($flash_message['message']); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors['database'])): ?>
            <div style="background:#fee2e2;color:#991b1b;padding:14px;border-radius:var(--radius-md);margin-bottom:20px;">
                <?php echo htmlspecialchars($errors['database']); ?>
            </div>
        <?php endif; ?>

        <?php if ($is_logged_in && $donor_profile): ?>
            <!-- REGISTERED DONOR DASHBOARD VIEW -->
            <div class="glass-form-card">
                <div class="form-header-title">
                    <div class="form-header-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                    <div>
                        <h2>Donor Profile & Status</h2>
                        <p style="color:var(--text-muted);font-size:14px;">You are registered as a verified lifesaver</p>
                    </div>
                </div>

                <div class="profile-hero-grid">
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;padding:24px;border-radius:var(--radius-md);line-height:2.2;font-size:15px;">
                        <div><i class="fa-solid fa-user" style="color:var(--primary);width:24px;"></i> <strong>Name:</strong> <?php echo htmlspecialchars($donor_profile['first_name'] . ' ' . $donor_profile['last_name']); ?></div>
                        <div><i class="fa-solid fa-droplet" style="color:#e11d48;width:24px;"></i> <strong>Blood Group:</strong> <span class="blood-badge" style="padding:2px 10px;font-size:14px;"><?php echo htmlspecialchars($donor_profile['group_name']); ?></span></div>
                        <div><i class="fa-solid fa-location-dot" style="color:#6366f1;width:24px;"></i> <strong>City:</strong> <?php echo htmlspecialchars($donor_profile['city_name']); ?></div>
                        <div><i class="fa-solid fa-phone" style="color:#22c55e;width:24px;"></i> <strong>Phone:</strong> <?php echo htmlspecialchars($donor_profile['phone']); ?></div>
                        <div><i class="fa-solid fa-award" style="color:#f59e0b;width:24px;"></i> <strong>Total Donations:</strong> <?php echo (int)$donor_profile['total_donations']; ?> time(s)</div>
                        <div><i class="fa-solid fa-calendar-check" style="color:#0284c7;width:24px;"></i> <strong>Last Donated:</strong> <?php echo $donor_profile['last_donation_date'] ? date('d M Y', strtotime($donor_profile['last_donation_date'])) : 'Not recorded'; ?></div>
                    </div>

                    <div style="display:flex;flex-direction:column;justify-content:center;align-items:center;background:#ffffff;border:1px solid #e2e8f0;padding:24px;border-radius:var(--radius-md);text-align:center;">
                        <p style="font-size:14px;color:var(--text-muted);margin-bottom:8px;">Current Status</p>
                        <span class="status-indicator-badge <?php echo $donor_profile['availability'] === 'Available' ? 'available' : 'unavailable'; ?>" style="font-size:16px;padding:8px 20px;">
                            <span class="status-indicator-dot" style="width:10px;height:10px;"></span>
                            <?php echo htmlspecialchars($donor_profile['availability']); ?>
                        </span>

                        <form action="register.php" method="POST" style="margin-top:20px;width:100%;">
                            <input type="hidden" name="action" value="toggle_availability">
                            <?php if ($donor_profile['availability'] === 'Available'): ?>
                                <button type="submit" class="btn-nav-logout" style="width:100%;padding:12px;background:#cbd5e1;color:#334155;border:none;border-radius:var(--radius-md);">
                                    Set to Unavailable
                                </button>
                            <?php else: ?>
                                <button type="submit" class="btn-primary-gradient" style="width:100%;padding:12px;font-size:14px;">
                                    Set to Available
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- UPDATE FORM -->
                <form action="register.php" method="POST" style="margin-top:30px;padding-top:24px;border-top:1px solid #f1f5f9;">
                    <input type="hidden" name="action" value="update_profile">
                    <h3 style="font-size:16px;margin-bottom:16px;color:var(--text-primary);">Update Donation Logs</h3>
                    <div class="form-grid-2">
                        <div class="form-group-custom">
                            <label class="form-label-custom">Weight (kg)</label>
                            <input type="number" step="0.1" name="weight" value="<?php echo htmlspecialchars($donor_profile['weight'] ?? ''); ?>" placeholder="e.g. 70" class="form-control-custom">
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label-custom">Last Donation Date</label>
                            <input type="date" name="last_donation_date" value="<?php echo htmlspecialchars($donor_profile['last_donation_date'] ?? ''); ?>" class="form-control-custom">
                        </div>
                    </div>
                    <button type="submit" class="btn-primary-gradient" style="width:auto;padding:10px 24px;font-size:14px;background:var(--accent-gradient);">
                        <i class="fa-solid fa-floppy-disk"></i> Update Info
                    </button>
                </form>
            </div>

        <?php elseif ($is_logged_in && !$donor_profile): ?>
            <!-- BECOME A DONOR FORM (LOGGED IN USER) -->
            <div class="glass-form-card">
                <div class="form-header-title">
                    <div class="form-header-icon"><i class="fa-solid fa-heart"></i></div>
                    <div>
                        <h2>Become a Blood Donor</h2>
                        <p style="color:var(--text-muted);font-size:14px;">Complete your donor details to join our active lifesavers list</p>
                    </div>
                </div>

                <form action="register.php" method="POST">
                    <input type="hidden" name="action" value="register_existing_user">

                    <div class="form-grid-2">
                        <div class="form-group-custom">
                            <label class="form-label-custom">Full Name</label>
                            <input type="text" value="<?php echo htmlspecialchars(($user_info['first_name'] ?? '') . ' ' . ($user_info['last_name'] ?? '')); ?>" class="form-control-custom" disabled>
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label-custom">Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($user_info['email'] ?? ''); ?>" class="form-control-custom" disabled>
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label for="phone" class="form-label-custom">Phone Number <span style="color:#e11d48;">*</span></label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user_info['phone'] ?? ''); ?>" class="form-control-custom" required>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group-custom">
                            <label for="blood_group_id" class="form-label-custom">Blood Group <span style="color:#e11d48;">*</span></label>
                            <select id="blood_group_id" name="blood_group_id" class="form-control-custom" required>
                                <option value="">-- Select Blood Group --</option>
                                <?php foreach ($blood_groups as $bg): ?>
                                    <option value="<?php echo $bg['group_id']; ?>" <?php echo ($user_info['blood_group_id'] ?? '') == $bg['group_id'] ? 'selected' : ''; ?>>
                                        🩸 <?php echo htmlspecialchars($bg['group_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group-custom">
                            <label for="city_id" class="form-label-custom">City <span style="color:#e11d48;">*</span></label>
                            <select id="city_id" name="city_id" class="form-control-custom" required>
                                <option value="">-- Select City --</option>
                                <?php foreach ($cities as $c): ?>
                                    <option value="<?php echo $c['city_id']; ?>" <?php echo ($user_info['city_id'] ?? '') == $c['city_id'] ? 'selected' : ''; ?>>
                                        📍 <?php echo htmlspecialchars($c['city_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group-custom">
                            <label for="date_of_birth" class="form-label-custom">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo htmlspecialchars($user_info['date_of_birth'] ?? ''); ?>" class="form-control-custom">
                        </div>
                        <div class="form-group-custom">
                            <label for="gender" class="form-label-custom">Gender</label>
                            <select id="gender" name="gender" class="form-control-custom">
                                <option value="">Select Gender</option>
                                <option value="Male" <?php echo ($user_info['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($user_info['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($user_info['gender'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label for="weight" class="form-label-custom">Weight (kg)</label>
                        <input type="number" step="0.1" id="weight" name="weight" placeholder="e.g. 65" class="form-control-custom">
                    </div>

                    <button type="submit" class="btn-primary-gradient">
                        <i class="fa-solid fa-heart-pulse"></i> Register as Active Blood Donor
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>

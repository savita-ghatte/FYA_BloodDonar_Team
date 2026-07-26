<?php
/**
 * Request Blood Form - Advanced Design
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\request_blood.php
 */

require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'config/db.php';

requireLogin('login.php');

$user_id = getUserId();
$user_name = getUserName() ?? 'User';
$errors = [];

// Pre-fill user data if available
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $current_user = $stmt->fetch() ?: [];
} catch (PDOException $e) {
    $current_user = [];
}

// Fetch Blood Groups and Cities for dropdowns
try {
    $blood_groups = $pdo->query("SELECT * FROM blood_groups ORDER BY group_name ASC")->fetchAll();
    $cities = $pdo->query("SELECT * FROM cities ORDER BY city_name ASC")->fetchAll();
} catch (PDOException $e) {
    $blood_groups = [];
    $cities = [];
}

// Pre-selected parameters from URL if any
$pre_blood_group = $_GET['blood_group'] ?? ($current_user['blood_group_id'] ?? '');
$pre_city = $_GET['city'] ?? ($current_user['city_id'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name    = sanitize($_POST['patient_name'] ?? '');
    $blood_group_id  = sanitize($_POST['blood_group_id'] ?? '');
    $city_id         = sanitize($_POST['city_id'] ?? '');
    $quantity_needed = (int)($_POST['quantity_needed'] ?? 1);
    $urgency         = sanitize($_POST['urgency'] ?? 'Medium');
    $hospital_name   = sanitize($_POST['hospital_name'] ?? '');
    $contact_person  = sanitize($_POST['contact_person'] ?? '');
    $phone           = sanitize($_POST['phone'] ?? '');
    $required_by     = sanitize($_POST['required_by'] ?? '');
    $notes           = sanitize($_POST['notes'] ?? '');

    // Validation
    if (isEmpty($patient_name)) {
        $errors['patient_name'] = 'Patient name is required';
    }
    if (empty($blood_group_id)) {
        $errors['blood_group_id'] = 'Blood group is required';
    }
    if (empty($city_id)) {
        $errors['city_id'] = 'City location is required';
    }
    if ($quantity_needed < 1) {
        $errors['quantity_needed'] = 'Quantity must be at least 1 unit';
    }
    if (isEmpty($hospital_name)) {
        $errors['hospital_name'] = 'Hospital name is required';
    }
    if (isEmpty($contact_person)) {
        $errors['contact_person'] = 'Contact person name is required';
    }
    if (isEmpty($phone)) {
        $errors['phone'] = 'Contact phone number is required';
    } elseif (!validatePhone($phone)) {
        $errors['phone'] = 'Please enter a valid 10-digit phone number';
    }
    if (isEmpty($required_by)) {
        $errors['required_by'] = 'Date required by is needed';
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO blood_requests 
                    (user_id, patient_name, blood_group_id, city_id, quantity_needed, urgency, hospital_name, contact_person, phone, required_by, status, notes) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $user_id, $patient_name, $blood_group_id, $city_id,
                $quantity_needed, $urgency, $hospital_name, $contact_person,
                $phone, $required_by, $notes
            ]);

            // Create notification
            $notif_sql = "INSERT INTO notifications (user_id, title, message, type, is_read) VALUES (?, ?, ?, 'Request', 'Unread')";
            $notif_stmt = $pdo->prepare($notif_sql);
            $notif_stmt->execute([
                $user_id,
                'Blood Request Submitted',
                "Your request for patient {$patient_name} has been submitted successfully."
            ]);

            setFlashMessage('success', 'Your blood request has been posted successfully!');
            redirect('my_requests.php');
        } catch (PDOException $e) {
            $errors['database'] = 'Failed to submit blood request: ' . $e->getMessage();
        }
    }
} else {
    $patient_name   = '';
    $blood_group_id = $pre_blood_group;
    $city_id        = $pre_city;
    $quantity_needed= 1;
    $urgency        = 'Medium';
    $hospital_name  = '';
    $contact_person = trim(($current_user['first_name'] ?? '') . ' ' . ($current_user['last_name'] ?? ''));
    $phone          = $current_user['phone'] ?? '';
    $required_by    = date('Y-m-d', strtotime('+3 days'));
    $notes          = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Blood - Blood Donor Finder</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 600px) {
            .form-grid-2 { grid-template-columns: 1fr; }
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
                <a href="request_blood.php" class="nav-link-item active"><i class="fa-solid fa-hand-holding-medical"></i> Request Blood</a>
                <a href="search_donors.php" class="nav-link-item"><i class="fa-solid fa-magnifying-glass"></i> Search Donors</a>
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

    <main class="main-container" style="max-width: 900px;">
        <div class="glass-form-card">
            <div class="form-header-title">
                <div class="form-header-icon"><i class="fa-solid fa-hand-holding-medical"></i></div>
                <div>
                    <h2>Create Blood Request</h2>
                    <p style="color:var(--text-muted);font-size:14px;">Fill in patient requirements to trigger emergency donor matching</p>
                </div>
            </div>

            <?php if (!empty($errors['database'])): ?>
                <div style="background:#fee2e2;color:#991b1b;padding:14px;border-radius:var(--radius-md);margin-bottom:20px;">
                    <?php echo htmlspecialchars($errors['database']); ?>
                </div>
            <?php endif; ?>

            <form action="request_blood.php" method="POST">
                <div class="form-grid-2">
                    <div class="form-group-custom">
                        <label for="patient_name" class="form-label-custom">Patient Name <span style="color:#e11d48;">*</span></label>
                        <input type="text" id="patient_name" name="patient_name" placeholder="Enter patient's full name"
                               value="<?php echo htmlspecialchars($patient_name); ?>" class="form-control-custom" required>
                        <?php if (isset($errors['patient_name'])): ?>
                            <span style="color:#e11d48;font-size:13px;"><?php echo $errors['patient_name']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group-custom">
                        <label for="blood_group_id" class="form-label-custom">Required Blood Group <span style="color:#e11d48;">*</span></label>
                        <select id="blood_group_id" name="blood_group_id" class="form-control-custom" required>
                            <option value="">-- Select Blood Group --</option>
                            <?php foreach ($blood_groups as $bg): ?>
                                <option value="<?php echo $bg['group_id']; ?>" <?php echo $blood_group_id == $bg['group_id'] ? 'selected' : ''; ?>>
                                    🩸 <?php echo htmlspecialchars($bg['group_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['blood_group_id'])): ?>
                            <span style="color:#e11d48;font-size:13px;"><?php echo $errors['blood_group_id']; ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group-custom">
                        <label for="city_id" class="form-label-custom">City / Location <span style="color:#e11d48;">*</span></label>
                        <select id="city_id" name="city_id" class="form-control-custom" required>
                            <option value="">-- Select City --</option>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?php echo $c['city_id']; ?>" <?php echo $city_id == $c['city_id'] ? 'selected' : ''; ?>>
                                    📍 <?php echo htmlspecialchars($c['city_name']); ?> (<?php echo htmlspecialchars($c['state']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-custom">
                        <label for="quantity_needed" class="form-label-custom">Units / Bags Needed <span style="color:#e11d48;">*</span></label>
                        <input type="number" id="quantity_needed" name="quantity_needed" min="1" max="10"
                               value="<?php echo htmlspecialchars($quantity_needed); ?>" class="form-control-custom" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group-custom">
                        <label for="urgency" class="form-label-custom">Urgency Level <span style="color:#e11d48;">*</span></label>
                        <select id="urgency" name="urgency" class="form-control-custom" required>
                            <option value="Low" <?php echo $urgency === 'Low' ? 'selected' : ''; ?>>🔵 Low (Routine requirement)</option>
                            <option value="Medium" <?php echo $urgency === 'Medium' ? 'selected' : ''; ?>>🟡 Medium (Within 2-3 days)</option>
                            <option value="High" <?php echo $urgency === 'High' ? 'selected' : ''; ?>>🔴 High (Emergency / Critical)</option>
                        </select>
                    </div>

                    <div class="form-group-custom">
                        <label for="required_by" class="form-label-custom">Date Required By <span style="color:#e11d48;">*</span></label>
                        <input type="date" id="required_by" name="required_by" value="<?php echo htmlspecialchars($required_by); ?>" class="form-control-custom" required>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label for="hospital_name" class="form-label-custom">Hospital Name & Address <span style="color:#e11d48;">*</span></label>
                    <input type="text" id="hospital_name" name="hospital_name" placeholder="e.g. City Hospital, ICU Ward 3, Mumbai"
                           value="<?php echo htmlspecialchars($hospital_name); ?>" class="form-control-custom" required>
                </div>

                <div class="form-grid-2">
                    <div class="form-group-custom">
                        <label for="contact_person" class="form-label-custom">Contact Person <span style="color:#e11d48;">*</span></label>
                        <input type="text" id="contact_person" name="contact_person" placeholder="Name of person at hospital"
                               value="<?php echo htmlspecialchars($contact_person); ?>" class="form-control-custom" required>
                    </div>

                    <div class="form-group-custom">
                        <label for="phone" class="form-label-custom">Contact Phone <span style="color:#e11d48;">*</span></label>
                        <input type="tel" id="phone" name="phone" placeholder="10-digit phone number"
                               value="<?php echo htmlspecialchars($phone); ?>" class="form-control-custom" required>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label for="notes" class="form-label-custom">Additional Medical Details / Instructions (Optional)</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control-custom" placeholder="Any specific requirements..."><?php echo htmlspecialchars($notes); ?></textarea>
                </div>

                <button type="submit" class="btn-primary-gradient">
                    <i class="fa-solid fa-paper-plane"></i> Submit Blood Request
                </button>
            </form>
        </div>
    </main>
</body>
</html>

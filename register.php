<?php
/**
 * Register Page - Modern Design
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\register.php
 */

require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'config/db.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$errors = $_SESSION['registration_errors'] ?? [];
$data = $_SESSION['registration_data'] ?? [];
$flash_message = getFlashMessage();
unset($_SESSION['registration_errors']);
unset($_SESSION['registration_data']);

// Fetch Blood Groups and Cities
try {
    $blood_groups = $pdo->query("SELECT * FROM blood_groups ORDER BY group_name ASC")->fetchAll();
    $cities = $pdo->query("SELECT * FROM cities ORDER BY city_name ASC")->fetchAll();
} catch (PDOException $e) {
    $blood_groups = [];
    $cities = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Blood Donor Finder</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .register-glass-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border-radius: var(--radius-lg);
            padding: 40px;
            width: 100%;
            max-width: 700px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .tab-switcher {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 28px;
            background: #f1f5f9;
            padding: 6px;
            border-radius: var(--radius-md);
        }
        .tab-item-btn {
            padding: 12px;
            text-align: center;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.25s ease;
            color: #64748b;
        }
        .tab-item-btn.active {
            background: #ffffff;
            color: var(--primary);
            box-shadow: var(--shadow-sm);
        }
        .form-sec { display: none; }
        .form-sec.active { display: block; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 600px) { .form-grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="register-glass-card">
        <div style="text-align:center;margin-bottom:24px;">
            <div class="logo-icon" style="margin:0 auto 12px auto;width:54px;height:54px;font-size:26px;">
                <i class="fa-solid fa-droplet"></i>
            </div>
            <h1 style="font-size:26px;color:var(--text-primary);">Create Account</h1>
            <p style="color:var(--text-muted);font-size:14px;margin-top:4px;">Join Blood Donor Finder to request blood or save lives</p>
        </div>

        <?php if ($flash_message): ?>
            <div style="padding:12px;border-radius:var(--radius-md);margin-bottom:20px;font-size:14px;<?php echo $flash_message['type'] === 'error' ? 'background:#fee2e2;color:#991b1b;' : 'background:#dcfce7;color:#15803d;'; ?>">
                <?php echo htmlspecialchars($flash_message['message']); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors['database'])): ?>
            <div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:var(--radius-md);margin-bottom:20px;font-size:14px;">
                <?php echo htmlspecialchars($errors['database']); ?>
            </div>
        <?php endif; ?>

        <div class="tab-switcher">
            <div class="tab-item-btn active" id="tab-btn-user" onclick="switchTab('user')">
                👤 Regular User Registration
            </div>
            <div class="tab-item-btn" id="tab-btn-donor" onclick="switchTab('donor')">
                ❤️ Donor Registration
            </div>
        </div>

        <!-- USER REGISTRATION FORM -->
        <div class="form-sec active" id="form-sec-user">
            <form action="authentication/register_process.php" method="POST">
                <input type="hidden" name="user_type" value="user">
                
                <div class="form-grid-2">
                    <div class="form-group-custom">
                        <label class="form-label-custom">First Name</label>
                        <input type="text" name="first_name" placeholder="First name" class="form-control-custom" required>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Last Name</label>
                        <input type="text" name="last_name" placeholder="Last name" class="form-control-custom" required>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Email Address</label>
                    <input type="email" name="email" placeholder="Enter email" class="form-control-custom" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Phone Number</label>
                    <input type="tel" name="phone" placeholder="10-digit phone" class="form-control-custom" required>
                </div>

                <div class="form-grid-2">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Password</label>
                        <input type="password" name="password" placeholder="Min 6 chars" class="form-control-custom" required>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Confirm Password</label>
                        <input type="password" name="confirm_password" placeholder="Confirm" class="form-control-custom" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary-gradient">Create User Account</button>
            </form>
        </div>

        <!-- DONOR REGISTRATION FORM -->
        <div class="form-sec" id="form-sec-donor">
            <form action="authentication/donor_register.php" method="POST">
                <input type="hidden" name="user_type" value="donor">

                <div class="form-grid-2">
                    <div class="form-group-custom">
                        <label class="form-label-custom">First Name</label>
                        <input type="text" name="first_name" placeholder="First name" class="form-control-custom" required>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Last Name</label>
                        <input type="text" name="last_name" placeholder="Last name" class="form-control-custom" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Email Address</label>
                        <input type="email" name="email" placeholder="Email" class="form-control-custom" required>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Phone Number</label>
                        <input type="tel" name="phone" placeholder="Phone" class="form-control-custom" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Blood Group</label>
                        <select name="blood_group_id" class="form-control-custom" required>
                            <option value="">Select Blood Group</option>
                            <?php foreach ($blood_groups as $bg): ?>
                                <option value="<?php echo $bg['group_id']; ?>"><?php echo htmlspecialchars($bg['group_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">City</label>
                        <select name="city_id" class="form-control-custom" required>
                            <option value="">Select City</option>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?php echo $c['city_id']; ?>"><?php echo htmlspecialchars($c['city_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Password</label>
                        <input type="password" name="password" placeholder="Min 6 chars" class="form-control-custom" required>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Confirm Password</label>
                        <input type="password" name="confirm_password" placeholder="Confirm" class="form-control-custom" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary-gradient">Register as Blood Donor</button>
            </form>
        </div>

        <div style="text-align:center;margin-top:24px;padding-top:20px;border-top:1px solid #f1f5f9;font-size:14px;">
            <p style="color:var(--text-secondary);">Already have an account? <a href="login.php" style="color:var(--primary);font-weight:700;text-decoration:none;">Login here</a></p>
            <p style="margin-top:8px;"><a href="index.php" style="color:var(--text-muted);text-decoration:none;font-size:13px;">← Back to Home</a></p>
        </div>
    </div>

    <script>
        function switchTab(type) {
            document.querySelectorAll('.tab-item-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById('tab-btn-' + type).classList.add('active');
            document.querySelectorAll('.form-sec').forEach(sec => sec.classList.remove('active'));
            document.getElementById('form-sec-' + type).classList.add('active');
        }
    </script>
</body>
</html>
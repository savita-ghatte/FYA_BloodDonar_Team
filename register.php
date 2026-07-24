<?php
/**
 * Registration Page
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\register.php
 */

require_once 'includes/session.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$errors = $_SESSION['registration_errors'] ?? [];
$data = $_SESSION['registration_data'] ?? [];
$flash_message = getFlashMessage();
unset($_SESSION['registration_errors']);
unset($_SESSION['registration_data']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Blood Donor Finder</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }
        .header .icon { font-size: 50px; display: block; margin-bottom: 10px; }
        .header h1 { font-size: 32px; margin-bottom: 5px; }
        .header p { opacity: 0.9; font-size: 16px; }
        .body { padding: 30px; }
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffc107; }
        .alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 30px;
        }
        .tab {
            padding: 15px;
            text-align: center;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        .tab:hover { border-color: #667eea; }
        .tab.active { border-color: #e74c3c; background: #fdf2f2; }
        .tab .tab-icon { font-size: 30px; display: block; margin-bottom: 5px; }
        .tab .tab-title { font-weight: 600; color: #333; }
        .tab .tab-desc { font-size: 13px; color: #666; }
        .form-section { display: none; }
        .form-section.active { display: block; }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        .form-group label .required { color: #e74c3c; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
            background: white;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: #667eea;
            outline: none;
        }
        .form-group .error-text { color: #e74c3c; font-size: 13px; margin-top: 5px; display: block; }
        .form-group .error-input { border-color: #e74c3c; }
        .btn-register {
            width: 100%;
            padding: 14px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-register:hover {
            background: #229954;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
        }
        .links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .links a { color: #667eea; text-decoration: none; }
        .links a:hover { text-decoration: underline; }
        .links p { color: #666; font-size: 14px; }
        .password-strength { margin-top: 5px; }
        .password-strength .bar {
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 5px;
        }
        .password-strength .bar .fill {
            height: 100%;
            width: 0%;
            border-radius: 2px;
            transition: width 0.3s, background 0.3s;
        }
        .password-strength .text { font-size: 12px; color: #666; }
        .back-home { text-align: center; margin-top: 15px; }
        .back-home a { color: #999; text-decoration: none; font-size: 13px; }
        .back-home a:hover { color: #666; }
        @media (max-width: 768px) {
            .form-row { grid-template-columns: 1fr; }
            .body { padding: 20px; }
            .header h1 { font-size: 24px; }
        }
        @media (max-width: 480px) {
            .tabs { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="icon">🩸</span>
            <h1>Blood Donor Finder</h1>
            <p>Create your account and start saving lives</p>
        </div>
        
        <div class="body">
            <?php if ($flash_message): ?>
                <div class="alert alert-<?php echo $flash_message['type']; ?>">
                    <?php echo $flash_message['message']; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors['database'])): ?>
                <div class="alert alert-danger"><?php echo $errors['database']; ?></div>
            <?php endif; ?>
            
            <div class="tabs">
                <div class="tab active" onclick="switchTab('user')" id="tab-user">
                    <span class="tab-icon">👤</span>
                    <span class="tab-title">User Registration</span>
                    <span class="tab-desc">I need blood</span>
                </div>
                <div class="tab" onclick="switchTab('donor')" id="tab-donor">
                    <span class="tab-icon">❤️</span>
                    <span class="tab-title">Donor Registration</span>
                    <span class="tab-desc">I want to donate blood</span>
                </div>
            </div>
            
            <!-- User Registration Form -->
            <div class="form-section active" id="form-user">
                <form action="authentication/register_process.php" method="POST">
                    <input type="hidden" name="user_type" value="user">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name <span class="required">*</span></label>
                            <input type="text" id="first_name" name="first_name" placeholder="Enter first name"
                                   value="<?php echo htmlspecialchars($data['first_name'] ?? ''); ?>"
                                   class="<?php echo isset($errors['first_name']) ? 'error-input' : ''; ?>" required>
                            <?php if (isset($errors['first_name'])): ?>
                                <span class="error-text"><?php echo $errors['first_name']; ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="last_name">Last Name <span class="required">*</span></label>
                            <input type="text" id="last_name" name="last_name" placeholder="Enter last name"
                                   value="<?php echo htmlspecialchars($data['last_name'] ?? ''); ?>"
                                   class="<?php echo isset($errors['last_name']) ? 'error-input' : ''; ?>" required>
                            <?php if (isset($errors['last_name'])): ?>
                                <span class="error-text"><?php echo $errors['last_name']; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="Enter your email"
                               value="<?php echo htmlspecialchars($data['email'] ?? ''); ?>"
                               class="<?php echo isset($errors['email']) ? 'error-input' : ''; ?>" required>
                        <?php if (isset($errors['email'])): ?>
                            <span class="error-text"><?php echo $errors['email']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" placeholder="10-digit phone number"
                               value="<?php echo htmlspecialchars($data['phone'] ?? ''); ?>"
                               class="<?php echo isset($errors['phone']) ? 'error-input' : ''; ?>" required>
                        <?php if (isset($errors['phone'])): ?>
                            <span class="error-text"><?php echo $errors['phone']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password <span class="required">*</span></label>
                        <input type="password" id="password" name="password" placeholder="Minimum 6 characters"
                               class="<?php echo isset($errors['password']) ? 'error-input' : ''; ?>"
                               onkeyup="checkPasswordStrength(this.value)" required>
                        <div class="password-strength">
                            <div class="text" id="passwordText">Enter a password</div>
                            <div class="bar"><div class="fill" id="passwordBar"></div></div>
                        </div>
                        <?php if (isset($errors['password'])): ?>
                            <span class="error-text"><?php echo $errors['password']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password <span class="required">*</span></label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password"
                               class="<?php echo isset($errors['confirm_password']) ? 'error-input' : ''; ?>" required>
                        <?php if (isset($errors['confirm_password'])): ?>
                            <span class="error-text"><?php echo $errors['confirm_password']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn-register">Create User Account</button>
                </form>
            </div>
            
            <!-- Donor Registration Form -->
            <div class="form-section" id="form-donor">
                <form action="authentication/donor_register.php" method="POST">
                    <input type="hidden" name="user_type" value="donor">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="d_first_name">First Name <span class="required">*</span></label>
                            <input type="text" id="d_first_name" name="first_name" placeholder="Enter first name" required>
                        </div>
                        <div class="form-group">
                            <label for="d_last_name">Last Name <span class="required">*</span></label>
                            <input type="text" id="d_last_name" name="last_name" placeholder="Enter last name" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="d_email">Email Address <span class="required">*</span></label>
                        <input type="email" id="d_email" name="email" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="d_phone">Phone Number <span class="required">*</span></label>
                        <input type="tel" id="d_phone" name="phone" placeholder="10-digit phone number" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="d_blood_group">Blood Group <span class="required">*</span></label>
                            <select id="d_blood_group" name="blood_group_id" required>
                                <option value="">Select Blood Group</option>
                                <option value="1">A+</option>
                                <option value="2">A-</option>
                                <option value="3">B+</option>
                                <option value="4">B-</option>
                                <option value="5">AB+</option>
                                <option value="6">AB-</option>
                                <option value="7">O+</option>
                                <option value="8">O-</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="d_city">City <span class="required">*</span></label>
                            <select id="d_city" name="city_id" required>
                                <option value="">Select City</option>
                                <option value="1">Mumbai</option>
                                <option value="2">Delhi</option>
                                <option value="3">Bangalore</option>
                                <option value="4">Chennai</option>
                                <option value="5">Hyderabad</option>
                                <option value="6">Pune</option>
                                <option value="7">Ahmedabad</option>
                                <option value="8">Kolkata</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="d_dob">Date of Birth</label>
                            <input type="date" id="d_dob" name="date_of_birth">
                        </div>
                        <div class="form-group">
                            <label for="d_gender">Gender</label>
                            <select id="d_gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="d_weight">Weight (kg)</label>
                            <input type="number" id="d_weight" name="weight" placeholder="e.g., 70" step="0.1">
                        </div>
                        <div class="form-group">
                            <label for="d_password">Password <span class="required">*</span></label>
                            <input type="password" id="d_password" name="password" placeholder="Minimum 6 characters" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="d_confirm_password">Confirm Password <span class="required">*</span></label>
                        <input type="password" id="d_confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                    </div>
                    
                    <button type="submit" class="btn-register">Register as Donor</button>
                </form>
            </div>
            
            <div class="links">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
            
            <div class="back-home">
                <a href="index.php">← Back to Home</a>
            </div>
        </div>
    </div>
    
    <script>
        function switchTab(type) {
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.getElementById('tab-' + type).classList.add('active');
            document.querySelectorAll('.form-section').forEach(form => form.classList.remove('active'));
            document.getElementById('form-' + type).classList.add('active');
        }
        
        function checkPasswordStrength(password) {
            const bar = document.getElementById('passwordBar');
            const text = document.getElementById('passwordText');
            
            if (password.length === 0) {
                bar.style.width = '0%';
                bar.style.background = '#e0e0e0';
                text.textContent = 'Enter a password';
                text.style.color = '#666';
                return;
            }
            
            let strength = 0;
            if (password.length >= 6) strength += 1;
            if (password.length >= 10) strength += 1;
            if (/\d/.test(password)) strength += 1;
            if (/[A-Z]/.test(password)) strength += 1;
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 1;
            
            const percentage = (strength / 5) * 100;
            bar.style.width = percentage + '%';
            
            if (percentage < 20) {
                bar.style.background = '#e74c3c';
                text.textContent = 'Weak password';
                text.style.color = '#e74c3c';
            } else if (percentage < 40) {
                bar.style.background = '#f39c12';
                text.textContent = 'Fair password';
                text.style.color = '#f39c12';
            } else if (percentage < 60) {
                bar.style.background = '#f1c40f';
                text.textContent = 'Good password';
                text.style.color = '#f1c40f';
            } else if (percentage < 80) {
                bar.style.background = '#2ecc71';
                text.textContent = 'Strong password';
                text.style.color = '#2ecc71';
            } else {
                bar.style.background = '#27ae60';
                text.textContent = 'Very strong password! 💪';
                text.style.color = '#27ae60';
            }
        }
    </script>
</body>
</html>
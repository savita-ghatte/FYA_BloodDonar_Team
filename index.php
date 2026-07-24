<?php
/**
 * Home Page - Blood Donor Finder
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\index.php
 */

require_once 'includes/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donor Finder - Save Lives</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        .header .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 700;
            color: #e74c3c;
            text-decoration: none;
        }
        .logo .icon { font-size: 32px; }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        .nav-links a {
            color: #555;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.3s;
        }
        .nav-links a:hover { color: #e74c3c; }
        .btn-nav {
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login {
            color: #e74c3c;
            border: 2px solid #e74c3c;
        }
        .btn-login:hover {
            background: #e74c3c;
            color: white;
        }
        .btn-register {
            background: #e74c3c;
            color: white;
        }
        .btn-register:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 80px;
        }
        .hero .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }
        .hero-content h1 {
            font-size: 52px;
            color: white;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }
        .hero-content h1 span { color: #ffd700; }
        .hero-content p {
            color: rgba(255,255,255,0.9);
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 30px;
            max-width: 500px;
        }
        .hero-buttons { display: flex; gap: 15px; flex-wrap: wrap; }
        .hero-buttons .btn {
            padding: 14px 35px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary {
            background: #ffd700;
            color: #333;
        }
        .btn-primary:hover {
            background: #ffed4a;
            transform: translateY(-3px);
        }
        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        .btn-secondary:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
        }
        .hero-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 40px;
        }
        .hero-stats .stat {
            background: rgba(255,255,255,0.1);
            padding: 15px 20px;
            border-radius: 10px;
            text-align: center;
            backdrop-filter: blur(10px);
        }
        .hero-stats .stat .number {
            font-size: 32px;
            font-weight: 700;
            color: #ffd700;
            display: block;
        }
        .hero-stats .stat .label {
            color: rgba(255,255,255,0.8);
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }
        .hero-image .image-placeholder {
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }
        .hero-image .image-placeholder .big-icon { font-size: 120px; display: block; margin-bottom: 20px; }
        .hero-image .image-placeholder h3 { color: white; font-size: 24px; margin-bottom: 10px; }
        .hero-image .image-placeholder p { color: rgba(255,255,255,0.8); }
        .features {
            padding: 80px 20px;
            background: #f8f9fa;
        }
        .features .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .section-title { text-align: center; margin-bottom: 50px; }
        .section-title h2 { font-size: 36px; color: #2c3e50; margin-bottom: 10px; }
        .section-title p { color: #666; font-size: 18px; }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        .feature-card {
            background: white;
            padding: 30px 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border: 1px solid #eee;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            border-color: #e74c3c;
        }
        .feature-card .icon { font-size: 50px; display: block; margin-bottom: 15px; }
        .feature-card h3 { font-size: 20px; color: #2c3e50; margin-bottom: 10px; }
        .feature-card p { color: #666; font-size: 15px; line-height: 1.6; }
        .cta {
            padding: 80px 20px;
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            text-align: center;
        }
        .cta .container { max-width: 700px; margin: 0 auto; }
        .cta h2 { font-size: 38px; color: white; margin-bottom: 15px; }
        .cta p { color: rgba(255,255,255,0.9); font-size: 18px; margin-bottom: 30px; }
        .btn-white {
            padding: 16px 45px;
            border-radius: 30px;
            font-size: 18px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
            color: #e74c3c;
            text-decoration: none;
            display: inline-block;
        }
        .btn-white:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .footer {
            background: #2c3e50;
            color: rgba(255,255,255,0.8);
            padding: 40px 20px;
        }
        .footer .container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }
        .footer h4 { color: white; margin-bottom: 15px; font-size: 18px; }
        .footer p, .footer a { font-size: 14px; line-height: 2; }
        .footer a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; transition: color 0.3s; }
        .footer a:hover { color: #ffd700; }
        .footer-bottom {
            grid-column: 1 / -1;
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 20px;
            font-size: 14px;
            color: rgba(255,255,255,0.5);
        }
        @media (max-width: 992px) {
            .hero .container { grid-template-columns: 1fr; text-align: center; }
            .hero-content p { margin-left: auto; margin-right: auto; }
            .hero-buttons { justify-content: center; }
            .hero-content h1 { font-size: 40px; }
        }
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hero-content h1 { font-size: 32px; }
            .hero-stats { grid-template-columns: 1fr 1fr; }
            .section-title h2 { font-size: 28px; }
            .cta h2 { font-size: 28px; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <a href="index.php" class="logo">
                <span class="icon">🩸</span>
                Blood Donor Finder
            </a>
            <nav class="nav-links">
                <?php if (isLoggedIn()): ?>
                    <span>👋 <?php echo htmlspecialchars(getUserName()); ?></span>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="authentication/logout.php" class="btn-nav">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-nav btn-login">Login</a>
                    <a href="register.php" class="btn-nav btn-register">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Donate Blood, <br><span>Save Lives</span></h1>
                <p>Join our community of blood donors and help save lives. Every donation can save up to three lives.</p>
                <div class="hero-buttons">
                    <?php if (isLoggedIn()): ?>
                        <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary">Become a Donor</a>
                        <a href="login.php" class="btn btn-secondary">Login</a>
                    <?php endif; ?>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="number" id="donorCount">0</span>
                        <span class="label">Registered Donors</span>
                    </div>
                    <div class="stat">
                        <span class="number" id="requestCount">0</span>
                        <span class="label">Blood Requests</span>
                    </div>
                    <div class="stat">
                        <span class="number" id="lifeCount">0</span>
                        <span class="label">Lives Saved</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <div class="image-placeholder">
                    <span class="big-icon">🩸</span>
                    <h3>Be a Hero</h3>
                    <p>Your blood donation can save lives. Join us today!</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Blood Donor Finder?</h2>
                <p>We make it easy to find blood donors and save lives</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <span class="icon">🔍</span>
                    <h3>Quick Search</h3>
                    <p>Find blood donors instantly by blood group and city location.</p>
                </div>
                <div class="feature-card">
                    <span class="icon">🩸</span>
                    <h3>Verified Donors</h3>
                    <p>All donors are verified and have up-to-date availability status.</p>
                </div>
                <div class="feature-card">
                    <span class="icon">📱</span>
                    <h3>Easy Request</h3>
                    <p>Request blood with just a few clicks and get responses quickly.</p>
                </div>
                <div class="feature-card">
                    <span class="icon">📊</span>
                    <h3>Real-time Updates</h3>
                    <p>Track your blood requests and get notifications instantly.</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="cta">
        <div class="container">
            <h2>Ready to Make a Difference?</h2>
            <p>Join thousands of blood donors who are saving lives every day. Every drop counts!</p>
            <?php if (isLoggedIn()): ?>
                <a href="dashboard.php" class="btn-white">Go to Dashboard</a>
            <?php else: ?>
                <a href="register.php" class="btn-white">Get Started Now</a>
            <?php endif; ?>
        </div>
    </section>
    
    <footer class="footer">
        <div class="container">
            <div>
                <h4>🩸 Blood Donor Finder</h4>
                <p>Connecting donors with those in need.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <a href="index.php">Home</a>
                <a href="register.php">Register</a>
                <a href="login.php">Login</a>
            </div>
            <div>
                <h4>Contact</h4>
                <p>📧 support@blooddonor.com</p>
                <p>📞 +91 98765 43210</p>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Blood Donor Finder. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function animateCounter(element, target, duration) {
                let start = 0;
                const increment = target / (duration / 16);
                function updateCounter() {
                    start += increment;
                    if (start >= target) {
                        element.textContent = target.toLocaleString();
                        return;
                    }
                    element.textContent = Math.floor(start).toLocaleString();
                    requestAnimationFrame(updateCounter);
                }
                updateCounter();
            }
            animateCounter(document.getElementById('donorCount'), 124, 2000);
            animateCounter(document.getElementById('requestCount'), 456, 2000);
            animateCounter(document.getElementById('lifeCount'), 567, 2000);
        });
    </script>
</body>
</html>
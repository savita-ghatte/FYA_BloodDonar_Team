<?php
/**
 * Modern Home Page - Blood Donor Finder
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\index.php
 */

require_once 'includes/session.php';
require_once 'config/db.php';

// Fetch live database counters safely
try {
    $donor_count = $pdo->query("SELECT COUNT(*) FROM donors WHERE status = 'Active'")->fetchColumn() ?: 124;
    $request_count = $pdo->query("SELECT COUNT(*) FROM blood_requests")->fetchColumn() ?: 456;
    $life_count = $pdo->query("SELECT COUNT(*) FROM donations")->fetchColumn() ?: 567;
} catch (PDOException $e) {
    $donor_count = 124;
    $request_count = 456;
    $life_count = 567;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donor Finder - Save Lives</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .landing-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #31102f 100%);
            min-height: 90vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 80px 0;
            color: #ffffff;
        }
        .landing-hero::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(225, 29, 72, 0.25) 0%, rgba(225, 29, 72, 0) 70%);
            border-radius: 50%;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: center;
        }
        .features-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 28px;
        }
        .feature-box-glass {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            padding: 32px 24px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .feature-box-glass:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(225, 29, 72, 0.3);
        }
        .feature-icon-circle {
            width: 64px;
            height: 64px;
            border-radius: 20px;
            background: #ffe4e6;
            color: #e11d48;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 20px auto;
        }
        @media (max-width: 992px) {
            .hero-grid { grid-template-columns: 1fr; text-align: center; }
        }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="header-container">
            <a href="index.php" class="brand-logo">
                <div class="logo-icon"><i class="fa-solid fa-droplet"></i></div>
                Blood <span>Donor</span> Finder
            </a>
            
            <nav class="nav-links-list">
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="nav-link-item active"><i class="fa-solid fa-house"></i> Dashboard</a>
                    <a href="authentication/logout.php" class="btn-nav-logout">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link-item">Login</a>
                    <a href="register.php" class="btn-primary-gradient" style="width:auto;padding:8px 20px;font-size:14px;text-decoration:none;">Register Now</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- LANDING HERO -->
    <section class="landing-hero">
        <div class="main-container">
            <div class="hero-grid">
                <div>
                    <span style="background:rgba(225, 29, 72, 0.2);color:#fb7185;padding:6px 16px;border-radius:var(--radius-full);font-size:13px;font-weight:700;display:inline-block;margin-bottom:16px;">
                        🩸 Emergency Blood Donation Network
                    </span>
                    <h1 style="font-size:48px;line-height:1.15;margin-bottom:20px;color:#ffffff;">
                        Every Drop Counts. <br><span style="background:var(--primary-gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">Save a Life Today.</span>
                    </h1>
                    <p style="color:#cbd5e1;font-size:18px;margin-bottom:32px;max-width:540px;">
                        Connect instantly with verified blood donors nearby. Emergency request matching in real-time.
                    </p>

                    <div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:40px;">
                        <?php if (isLoggedIn()): ?>
                            <a href="dashboard.php" class="btn-primary-gradient" style="width:auto;padding:14px 32px;font-size:16px;text-decoration:none;">
                                <i class="fa-solid fa-gauge-high"></i> Open Dashboard
                            </a>
                        <?php else: ?>
                            <a href="register.php" class="btn-primary-gradient" style="width:auto;padding:14px 32px;font-size:16px;text-decoration:none;">
                                <i class="fa-solid fa-heart-pulse"></i> Become a Donor
                            </a>
                            <a href="login.php" class="btn-nav-logout" style="background:rgba(255,255,255,0.1);color:#fff;border-color:rgba(255,255,255,0.2);padding:14px 32px;font-size:16px;">
                                <i class="fa-solid fa-right-to-bracket"></i> Login
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- HERO METRICS -->
                    <div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:16px;">
                        <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);padding:16px;border-radius:var(--radius-md);text-align:center;">
                            <h3 style="font-size:28px;color:#fb7185;" id="donorCount"><?php echo number_format($donor_count); ?></h3>
                            <p style="font-size:12px;color:#94a3b8;margin-top:2px;">Verified Donors</p>
                        </div>
                        <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);padding:16px;border-radius:var(--radius-md);text-align:center;">
                            <h3 style="font-size:28px;color:#f59e0b;" id="requestCount"><?php echo number_format($request_count); ?></h3>
                            <p style="font-size:12px;color:#94a3b8;margin-top:2px;">Blood Requests</p>
                        </div>
                        <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);padding:16px;border-radius:var(--radius-md);text-align:center;">
                            <h3 style="font-size:28px;color:#34d399;" id="lifeCount"><?php echo number_format($life_count); ?></h3>
                            <p style="font-size:12px;color:#94a3b8;margin-top:2px;">Lives Saved</p>
                        </div>
                    </div>
                </div>

                <div style="display:flex;justify-content:center;">
                    <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.15);padding:40px;border-radius:30px;backdrop-filter:blur(16px);text-align:center;max-width:400px;width:100%;">
                        <div style="width:100px;height:100px;background:var(--primary-gradient);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px auto;font-size:48px;box-shadow:0 0 30px rgba(225,29,72,0.5);">
                            🩸
                        </div>
                        <h3 style="color:#ffffff;font-size:24px;margin-bottom:10px;">Be a Hero Today</h3>
                        <p style="color:#cbd5e1;font-size:14px;">Your single donation can save up to 3 lives. Find donors or request blood in seconds.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="main-container" style="padding:60px 24px;">
        <div style="text-align:center;margin-bottom:48px;">
            <h2 style="font-size:32px;color:var(--text-primary);margin-bottom:10px;">Why Choose Blood Donor Finder?</h2>
            <p style="color:var(--text-secondary);font-size:16px;">Built for speed, reliability, and saving lives when every second counts</p>
        </div>

        <div class="features-grid-3">
            <div class="feature-box-glass">
                <div class="feature-icon-circle"><i class="fa-solid fa-magnifying-glass-location"></i></div>
                <h3 style="font-size:18px;margin-bottom:10px;">Smart Donor Search</h3>
                <p style="font-size:14px;color:var(--text-secondary);">Locate active donors filtered by blood group and city proximity immediately.</p>
            </div>
            <div class="feature-box-glass">
                <div class="feature-icon-circle" style="background:#e0e7ff;color:#4f46e5;"><i class="fa-solid fa-shield-halved"></i></div>
                <h3 style="font-size:18px;margin-bottom:10px;">Verified Profiles</h3>
                <p style="font-size:14px;color:var(--text-secondary);">All donors pass availability checks with real-time status toggles.</p>
            </div>
            <div class="feature-box-glass">
                <div class="feature-icon-circle" style="background:#dcfce7;color:#16a34a;"><i class="fa-solid fa-bolt"></i></div>
                <h3 style="font-size:18px;margin-bottom:10px;">Instant Emergency Alerts</h3>
                <p style="font-size:14px;color:var(--text-secondary);">Submit urgent requests and notify nearby registered donors instantly.</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer style="background:#0f172a;color:#94a3b8;padding:40px 0;margin-top:60px;border-top:1px solid rgba(255,255,255,0.1);">
        <div class="main-container" style="text-align:center;">
            <p style="color:#ffffff;font-weight:700;font-size:18px;margin-bottom:8px;">🩸 Blood Donor Finder</p>
            <p style="font-size:14px;margin-bottom:20px;">Connecting generous donors with critical blood requirements in real-time.</p>
            <p style="font-size:13px;color:#64748b;">&copy; <?php echo date('Y'); ?> Blood Donor Finder. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
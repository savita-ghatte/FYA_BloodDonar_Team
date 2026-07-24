<?php
/**
 * Footer Template
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\includes\footer.php
 */
?>
    <footer style="background:#2c3e50;color:rgba(255,255,255,0.8);padding:30px 20px;margin-top:40px;">
        <div class="container" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:30px;">
            <div>
                <h4 style="color:white;margin-bottom:15px;">🩸 Blood Donor Finder</h4>
                <p style="font-size:14px;line-height:2;">Connecting donors with those in need.</p>
            </div>
            <div>
                <h4 style="color:white;margin-bottom:15px;">Quick Links</h4>
                <a href="index.php" style="color:rgba(255,255,255,0.7);text-decoration:none;display:block;font-size:14px;line-height:2;">Home</a>
                <a href="register.php" style="color:rgba(255,255,255,0.7);text-decoration:none;display:block;font-size:14px;line-height:2;">Register</a>
                <a href="login.php" style="color:rgba(255,255,255,0.7);text-decoration:none;display:block;font-size:14px;line-height:2;">Login</a>
            </div>
            <div>
                <h4 style="color:white;margin-bottom:15px;">Contact</h4>
                <p style="font-size:14px;line-height:2;">📧 support@blooddonor.com</p>
                <p style="font-size:14px;line-height:2;">📞 +91 98765 43210</p>
            </div>
            <div style="grid-column:1/-1;text-align:center;padding-top:20px;border-top:1px solid rgba(255,255,255,0.1);margin-top:20px;font-size:14px;color:rgba(255,255,255,0.5);">
                <p>&copy; <?php echo date('Y'); ?> Blood Donor Finder. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
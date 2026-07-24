<?php
/**
 * ============================================
 * ADMIN FOOTER
 * ============================================
 * 
 * This is the footer for the admin panel.
 * 
 * File: footer.php
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\admin\includes\
 */
?>
        </div>
    </div>
    
    <script>
        // ============================================
        // TOGGLE SIDEBAR (Mobile)
        // ============================================
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('open');
        }
        
        // ============================================
        // CLOSE SIDEBAR WHEN CLICKING OUTSIDE (Mobile)
        // ============================================
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const menuToggle = document.querySelector('.menu-toggle');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                    sidebar.classList.remove('open');
                }
            }
        });
        
        // ============================================
        // AUTO-CLOSE SIDEBAR ON RESIZE
        // ============================================
        window.addEventListener('resize', function() {
            const sidebar = document.querySelector('.sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('open');
            }
        });
    </script>
</body>
</html>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-brand">
            <img src="images/logo.png" alt="Movie Mania">
            <p>Your premier destination for movie tickets at UMSKAL</p>
        </div>
        <div class="footer-links">
            <h4>Quick Links</h4>
            <a href="userdashboard.php">Home</a>
            <a href="booking.php">Book Tickets</a>
            <a href="upcomingmovies.php">Upcoming Movies</a>
        </div>
        <div class="footer-contact">
            <h4>Contact</h4>
            <p><i class="fas fa-envelope"></i> support@moviemania.com</p>
            <p><i class="fas fa-phone"></i> +60 12-345-6789</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy;
            <?php echo date('Y'); ?> Movie Mania UMSKAL. All rights reserved.
        </p>
    </div>
</footer>

<script>
    // Toggle user dropdown menu
    function toggleUserMenu() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('show');
    }

    // Toggle mobile menu
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('show');
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.user-menu')) {
            const dropdown = document.getElementById('userDropdown');
            if (dropdown) dropdown.classList.remove('show');
        }
        if (!e.target.closest('.mobile-menu-btn') && !e.target.closest('.mobile-menu')) {
            const menu = document.getElementById('mobileMenu');
            if (menu) menu.classList.remove('show');
        }
    });

    // Toast notification system
    function showToast(message, type = 'info') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            `;
        container.appendChild(toast);

        setTimeout(() => toast.classList.add('show'), 10);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }

        // Show any PHP-generated messages
        <?php if (isset($message) && $message): ?>
            showToast('<?php echo addslashes($message); ?>', '<?php echo $messageType ?? "info"; ?>');
        <?php endif; ?>
</script>

<?php if (isset($extraJS)): ?>
    <?php foreach ($extraJS as $js): ?>
        <script src="<?php echo e($js); ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>

</html>
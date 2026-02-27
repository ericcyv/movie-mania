<?php
/**
 * Shared Header Component
 * Include at the top of every page after session_start()
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo isset($pageTitle) ? e($pageTitle) . ' | ' : ''; ?>Movie Mania
    </title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/main.css">
    <?php if (isset($extraCSS)): ?>
        <?php foreach ($extraCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo e($css); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>

<body>
    <!-- Toast Container -->
    <div id="toast-container"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <?php if (isset($showBackButton) && $showBackButton): ?>
                    <a href="userdashboard.php" class="nav-back">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                <?php endif; ?>
                <a href="userdashboard.php" class="nav-logo">
                    <img src="images/logo.png" alt="Movie Mania">
                </a>
            </div>

            <div class="nav-center">
                <a href="userdashboard.php"
                    class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'userdashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="booking.php"
                    class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'booking.php' ? 'active' : ''; ?>">
                    <i class="fas fa-ticket"></i> Book
                </a>
                <a href="upcomingmovies.php"
                    class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'upcomingmovies.php' ? 'active' : ''; ?>">
                    <i class="fas fa-film"></i> Coming Soon
                </a>
            </div>

            <div class="nav-right">
                <?php if (isset($showSearch) && $showSearch): ?>
                    <form class="search-form" action="userdashboard.php" method="post">
                        <input type="text" name="search" placeholder="Search movies..." required>
                        <button type="submit" name="search1"><i class="fas fa-search"></i></button>
                    </form>
                <?php endif; ?>

                <?php if (isLoggedIn()): ?>
                    <div class="user-menu">
                        <button class="user-btn" onclick="toggleUserMenu()">
                            <i class="fas fa-user-circle"></i>
                            <span>
                                <?php echo e($_SESSION['name']); ?>
                            </span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="user-dropdown" id="userDropdown">
                            <div class="user-info">
                                <i class="fas fa-envelope"></i>
                                <span>
                                    <?php echo e($_SESSION['email'] ?? ''); ?>
                                </span>
                            </div>
                            <hr>
                            <a href="my_bookings.php" class="dropdown-link">
                                <i class="fas fa-ticket-alt"></i> My Bookings
                            </a>
                            <a href="userlogout.php" class="logout-btn">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </a>
                <?php endif; ?>

                <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <a href="userdashboard.php" class="nav-link">Home</a>
            <a href="booking.php" class="nav-link">Book Tickets</a>
            <a href="upcomingmovies.php" class="nav-link">Coming Soon</a>
            <?php if (isLoggedIn()): ?>
                <a href="my_bookings.php" class="nav-link">My Bookings</a>
                <a href="userlogout.php" class="nav-link">Logout</a>
            <?php else: ?>
                <a href="login.php" class="nav-link">Sign In</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="main-content">
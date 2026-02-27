<?php
/**
 * Admin Header Component - Movie Mania
 * Shared header with sidebar navigation
 */

// Check admin auth
if (!isset($_SESSION['user']) || !$_SESSION['user']) {
    header('Location: admin.php');
    exit();
}

// Get current page for active state
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo isset($pageTitle) ? $pageTitle . ' - Admin' : 'Admin Dashboard'; ?> | Movie Mania
    </title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="images/admin.png" alt="Admin Logo">
                    <h2>Movie Mania</h2>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-label">Main Menu</div>
                    <a href="dash.php" class="nav-item <?php echo $currentPage === 'dash' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-label">Management</div>
                    <a href="users.php" class="nav-item <?php echo $currentPage === 'users' ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                    </a>
                    <a href="movie.php"
                        class="nav-item <?php echo $currentPage === 'movie' || $currentPage === 'edit' ? 'active' : ''; ?>">
                        <i class="fas fa-film"></i>
                        <span>Movies</span>
                    </a>
                    <a href="theatres.php"
                        class="nav-item <?php echo $currentPage === 'theatres' || $currentPage === 'theatre_edit' ? 'active' : ''; ?>">
                        <i class="fas fa-building"></i>
                        <span>Theatres</span>
                    </a>
                    <a href="timings.php"
                        class="nav-item <?php echo $currentPage === 'timings' || $currentPage === 'edit_timings' ? 'active' : ''; ?>">
                        <i class="fas fa-clock"></i>
                        <span>Timings</span>
                    </a>
                    <a href="bookings.php" class="nav-item <?php echo $currentPage === 'bookings' ? 'active' : ''; ?>">
                        <i class="fas fa-ticket-alt"></i>
                        <span>Bookings</span>
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-label">Quick Links</div>
                    <a href="userdashboard.php" class="nav-item" target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        <span>View Site</span>
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <div class="admin-profile">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?>
                    </div>
                    <div class="profile-info">
                        <div class="profile-name">
                            <?php echo htmlspecialchars($_SESSION['user']); ?>
                        </div>
                        <div class="profile-role">Administrator</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <button class="btn-icon" id="sidebarToggle" style="display: none;">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="page-title">
                        <?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard'; ?>
                    </h1>
                </div>
                <div class="header-actions">
                    <a href="logout.php" class="btn btn-secondary">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </header>

            <div class="admin-content">
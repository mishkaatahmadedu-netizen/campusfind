<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle ?? "Dashboard"); ?> — CampusFind</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="dashboard-container">

        <!-- ==================== LEFT SIDEBAR ==================== -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <a href="home.php" class="brand-left">
                    <span class="brand-logo" aria-hidden="true">🔍</span>
                    <div class="brand-text">
                        <h2>CampusFind</h2>
                        <p>Lost &amp; Found</p>
                    </div>
                </a>
                <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Toggle Menu">&#9776;</button>
            </div>

            <div id="sidebarMenu" class="sidebar-menu-wrap">
                <nav class="sidebar-nav" aria-label="Dashboard Navigation">
                    <ul>
                        <?php if (isAdmin()): ?>
                            <li>
                                <a href="admin_dashboard.php" class="nav-link <?php echo ($activePage ?? "") === "admin_dashboard" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">📊</span>
                                    <span>Admin Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="admin_reports.php" class="nav-link <?php echo ($activePage ?? "") === "admin_reports" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">📋</span>
                                    <span>Manage Reports</span>
                                </a>
                            </li>
                            <li>
                                <a href="admin_claims.php" class="nav-link <?php echo ($activePage ?? "") === "admin_claims" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">✅</span>
                                    <span>Manage Claims</span>
                                </a>
                            </li>
                            <li>
                                <a href="admin_users.php" class="nav-link <?php echo ($activePage ?? "") === "admin_users" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">👥</span>
                                    <span>Manage Users</span>
                                </a>
                            </li>
                            <li>
                                <a href="admin_reviews.php" class="nav-link <?php echo ($activePage ?? "") === "admin_reviews" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">🚩</span>
                                    <span>Flagged Content</span>
                                </a>
                            </li>
                            <li>
                                <a href="lost_items.php" class="nav-link <?php echo ($activePage ?? "") === "lost_items" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">🔎</span>
                                    <span>Browse Lost Items</span>
                                </a>
                            </li>
                            <li>
                                <a href="found_items.php" class="nav-link <?php echo ($activePage ?? "") === "found_items" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">📦</span>
                                    <span>Browse Found Items</span>
                                </a>
                            </li>
                        <?php else: ?>
                            <li>
                                <a href="dashboard.php" class="nav-link <?php echo ($activePage ?? "") === "dashboard" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">🏠</span>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="report_lost.php" class="nav-link <?php echo ($activePage ?? "") === "report_lost" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">📢</span>
                                    <span>Report Lost Item</span>
                                </a>
                            </li>
                            <li>
                                <a href="report_found.php" class="nav-link <?php echo ($activePage ?? "") === "report_found" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">📦</span>
                                    <span>Report Found Item</span>
                                </a>
                            </li>
                            <li>
                                <a href="lost_items.php" class="nav-link <?php echo ($activePage ?? "") === "lost_items" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">🔎</span>
                                    <span>Browse Lost Items</span>
                                </a>
                            </li>
                            <li>
                                <a href="found_items.php" class="nav-link <?php echo ($activePage ?? "") === "found_items" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">🧭</span>
                                    <span>Browse Found Items</span>
                                </a>
                            </li>
                            <li>
                                <a href="my_reports.php" class="nav-link <?php echo ($activePage ?? "") === "my_reports" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">📋</span>
                                    <span>My Reports</span>
                                </a>
                            </li>
                            <li>
                                <a href="my_claims.php" class="nav-link <?php echo ($activePage ?? "") === "my_claims" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">✅</span>
                                    <span>My Claims</span>
                                </a>
                            </li>
                            <li>
                                <a href="profile.php" class="nav-link <?php echo ($activePage ?? "") === "profile" ? "active" : ""; ?>">
                                    <span class="nav-icon" aria-hidden="true">👤</span>
                                    <span>My Profile</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>

                <div class="sidebar-footer">
                    <a href="logout.php" class="nav-link logout-link">
                        <span class="nav-icon" aria-hidden="true">🚪</span>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- ==================== MAIN CONTENT AREA ==================== -->
        <div class="main-content">
            <!-- Top Navigation Bar -->
            <header class="topbar">
                <div class="topbar-left">
                    <h1><?php echo e($pageTitle ?? "Dashboard"); ?></h1>
                    <p class="breadcrumb"><?php echo e($breadcrumb ?? "Home / Dashboard"); ?></p>
                </div>

                <div class="topbar-right">
                    <form class="search-box" method="get" action="found_items.php">
                        <span class="search-icon" aria-hidden="true">🔍</span>
                        <input type="search" name="keyword" placeholder="Search found items..." aria-label="Search found items">
                    </form>

                    <a href="<?php echo isAdmin() ? "admin_reviews.php" : "my_claims.php"; ?>" class="notification-btn" title="Notifications" aria-label="Notifications">
                        <span aria-hidden="true">🔔</span>
                    </a>

                    <div class="user-profile">
                        <div class="user-avatar" aria-hidden="true"><?php echo e(getInitials($_SESSION["full_name"] ?? "User")); ?></div>
                        <div class="user-info">
                            <strong><?php echo e($_SESSION["full_name"] ?? "User"); ?></strong>
                            <span><?php echo isAdmin() ? "Administrator" : "Student"; ?></span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="dashboard-main">
                <?php if (!empty($flash)): ?>
                    <div class="alert <?php echo $flash["type"] === "success" ? "alert-success" : "alert-error"; ?>">
                        <?php echo e($flash["message"]); ?>
                    </div>
                <?php endif; ?>

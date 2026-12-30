<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle ?? "CampusFind"); ?> — CampusFind</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Public Navigation Header -->
    <header class="public-header">
        <div class="public-nav-wrap">
            <a href="home.php" class="public-brand">
                <span class="public-brand-icon" aria-hidden="true">🔍</span>
                <span>CampusFind</span>
            </a>

            <nav class="public-nav" aria-label="Public Navigation">
                <a href="home.php" class="<?php echo ($activePage ?? "") === "home" ? "active" : ""; ?>">Home</a>
                <a href="lost_items.php" class="<?php echo ($activePage ?? "") === "lost_items" ? "active" : ""; ?>">Browse Lost Items</a>
                <a href="found_items.php" class="<?php echo ($activePage ?? "") === "found_items" ? "active" : ""; ?>">Browse Found Items</a>

                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="admin_dashboard.php">Admin Dashboard</a>
                    <?php else: ?>
                        <a href="dashboard.php">Dashboard</a>
                    <?php endif; ?>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="<?php echo ($activePage ?? "") === "login" ? "active" : ""; ?>">Login</a>
                    <a href="register.php" class="btn btn-sm btn-primary">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="public-container">
        <?php if (!empty($flash)): ?>
            <div class="alert <?php echo $flash["type"] === "success" ? "alert-success" : "alert-error"; ?>">
                <?php echo e($flash["message"]); ?>
            </div>
        <?php endif; ?>

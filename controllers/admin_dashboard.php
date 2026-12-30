<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/Item.php";
require_once __DIR__ . "/../models/Claim.php";

requireAdmin();

$userModel = new User($conn);
$itemModel = new Item($conn);
$claimModel = new Claim($conn);

$totalStudents = $userModel->countStudents();
$totalLost = $itemModel->countAll("lost");
$totalFound = $itemModel->countAll("found");
$pendingClaims = $claimModel->countPending();
$resolvedItems = $itemModel->countAll("", "resolved");

$pendingReports = $itemModel->getAllForAdmin("pending");

$pageTitle = "Admin Dashboard";
$breadcrumb = "Home / Admin / Dashboard";
$activePage = "admin_dashboard";
$flash = getFlash();

require __DIR__ . "/../views/admin_dashboard.php";
?>

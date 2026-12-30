<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";
require_once __DIR__ . "/../models/Claim.php";

requireLogin();
if (isAdmin()) {
    header("Location: admin_dashboard.php");
    exit();
}

$userId = (int)$_SESSION["user_id"];
$itemModel = new Item($conn);
$claimModel = new Claim($conn);

$lostCount = $itemModel->countUserItems($userId, "lost");
$foundCount = $itemModel->countUserItems($userId, "found");
$activeClaimsCount = $claimModel->countActiveForClaimant($userId);
$recoveredCount = $itemModel->countUserItems($userId, "", "resolved");

$recentActivity = $itemModel->getByUser($userId);
$recentClaims = $claimModel->getByClaimant($userId);
$recentCampusItems = $itemModel->getRecentActive("", 3);

$pageTitle = "Dashboard";
$breadcrumb = "Home / Dashboard";
$activePage = "dashboard";
$flash = getFlash();

require __DIR__ . "/../views/dashboard.php";
?>

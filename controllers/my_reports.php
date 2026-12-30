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

$myItems = $itemModel->getByUser($userId);
$finderClaims = $claimModel->getForFinder($userId);

$pageTitle = "My Reports";
$breadcrumb = "Home / My Reports";
$activePage = "my_reports";
$flash = getFlash();

require __DIR__ . "/../views/my_reports.php";
?>

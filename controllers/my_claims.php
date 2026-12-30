<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Claim.php";

requireLogin();
if (isAdmin()) {
    header("Location: admin_dashboard.php");
    exit();
}

$claimModel = new Claim($conn);
$myClaims = $claimModel->getByClaimant((int)$_SESSION["user_id"]);

$pageTitle = "My Claims";
$breadcrumb = "Home / My Claims";
$activePage = "my_claims";
$flash = getFlash();

require __DIR__ . "/../views/my_claims.php";
?>

<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Claim.php";

requireAdmin();

$claimModel = new Claim($conn);
$allClaims = $claimModel->getAllForAdmin();

$pageTitle = "Manage Claims";
$breadcrumb = "Home / Admin / Manage Claims";
$activePage = "admin_claims";
$flash = getFlash();

require __DIR__ . "/../views/admin_claims.php";
?>

<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";
require_once __DIR__ . "/../models/Claim.php";
require_once __DIR__ . "/../models/Report.php";

$id = (int)($_GET["id"] ?? 0);
$itemModel = new Item($conn);
$item = $itemModel->findById($id);

if (!$item) {
    setFlash("error", "Item not found.");
    header("Location: home.php");
    exit();
}

$viewerId = (int)($_SESSION["user_id"] ?? 0);
$isOwner = isLoggedIn() && (int)$item["user_id"] === $viewerId;

// Pending or rejected reports are only visible to the owner or an admin
if (($item["status"] === "pending" || $item["status"] === "rejected") && !$isOwner && !isAdmin()) {
    setFlash("error", "This report is not publicly available.");
    header("Location: home.php");
    exit();
}

$claimModel = new Claim($conn);
$canViewContact = $isOwner || isAdmin() || (isLoggedIn() && $claimModel->hasApprovedClaim($id, $viewerId));

// Handle content flag/report submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "flag_item") {
    requireLogin();
    if (!verifyCsrf()) {
        setFlash("error", "Invalid request token.");
    } elseif ($isOwner) {
        setFlash("error", "You cannot flag your own report.");
    } else {
        $reason = trim($_POST["reason"] ?? "");
        if ($reason === "") {
            setFlash("error", "Please enter a reason for reporting this listing.");
        } else {
            $reportModel = new Report($conn);
            if ($reportModel->create($viewerId, $id, $reason)) {
                setFlash("success", "Listing has been reported to the administrator for review.");
            } else {
                setFlash("error", "Could not submit report.");
            }
        }
    }
    header("Location: item_details.php?id=" . $id);
    exit();
}

$pageTitle = "Item Details";
$breadcrumb = "Home / Item Details";
$activePage = $item["report_type"] === "lost" ? "lost_items" : "found_items";
$flash = getFlash();

require __DIR__ . "/../views/item_details.php";
?>

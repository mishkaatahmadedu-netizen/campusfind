<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";
require_once __DIR__ . "/../models/Claim.php";

requireLogin();
if (isAdmin()) {
    header("Location: admin_dashboard.php");
    exit();
}

$itemId = (int)($_GET["item_id"] ?? 0);
$claimantId = (int)$_SESSION["user_id"];

$itemModel = new Item($conn);
$claimModel = new Claim($conn);
$item = $itemModel->findById($itemId);

if (!$item || $item["report_type"] !== "found" || $item["status"] !== "active") {
    setFlash("error", "This item is not available for claims.");
    header("Location: found_items.php");
    exit();
}

if ((int)$item["user_id"] === $claimantId) {
    setFlash("error", "You cannot submit a claim for your own found item.");
    header("Location: item_details.php?id=" . $itemId);
    exit();
}

if ($claimModel->hasPendingClaim($itemId, $claimantId)) {
    setFlash("error", "You already have a pending claim for this item.");
    header("Location: my_claims.php");
    exit();
}

$message = "";
$identifyingDetail = "";
$contactInfo = $_SESSION["email"] ?? "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = trim($_POST["message"] ?? "");
    $identifyingDetail = trim($_POST["identifying_detail"] ?? "");
    $contactInfo = trim($_POST["contact_info"] ?? "");

    if (!verifyCsrf()) {
        $error = "Invalid request token.";
    } elseif ($message === "" || $identifyingDetail === "" || $contactInfo === "") {
        $error = "All fields are required to verify your claim.";
    } else {
        if ($claimModel->create($itemId, $claimantId, $message, $identifyingDetail, $contactInfo)) {
            setFlash("success", "Claim submitted! The finder will review your request.");
            header("Location: my_claims.php");
            exit();
        } else {
            $error = "Could not submit your claim. Please try again.";
        }
    }
}

$pageTitle = "Submit Claim";
$breadcrumb = "Home / Submit Claim";
$activePage = "found_items";
$flash = getFlash();

require __DIR__ . "/../views/submit_claim.php";
?>

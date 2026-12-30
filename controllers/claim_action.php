<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";
require_once __DIR__ . "/../models/Claim.php";

requireLogin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrf()) {
        setFlash("error", "Invalid request token.");
        header("Location: my_reports.php");
        exit();
    }

    $claimId = (int)($_POST["claim_id"] ?? 0);
    $action = $_POST["action"] ?? "";
    $finderId = (int)$_SESSION["user_id"];

    $claimModel = new Claim($conn);
    $itemModel = new Item($conn);
    $claim = $claimModel->findByIdWithItem($claimId);

    // Only the finder who posted the found item can accept/reject/complete claims for it
    if (!$claim || (int)$claim["finder_id"] !== $finderId) {
        setFlash("error", "You are not authorized to manage this claim.");
        header("Location: my_reports.php");
        exit();
    }

    if ($action === "accept" && $claim["status"] === "pending") {
        $claimModel->setStatus($claimId, "accepted");
        setFlash("success", "Claim accepted! The claimant can now see your contact preference for handover.");
    } elseif ($action === "reject" && $claim["status"] === "pending") {
        $claimModel->setStatus($claimId, "rejected");
        setFlash("success", "Claim rejected.");
    } elseif ($action === "returned" && $claim["status"] === "accepted") {
        $claimModel->setStatus($claimId, "completed");
        $itemModel->setStatus((int)$claim["item_id"], "resolved");
        setFlash("success", "Item marked as returned! Claim completed and item resolved.");
    } else {
        setFlash("error", "Invalid claim action.");
    }
}

header("Location: my_reports.php");
exit();
?>

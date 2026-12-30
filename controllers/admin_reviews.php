<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Report.php";
require_once __DIR__ . "/../models/Item.php";

requireAdmin();

$reportModel = new Report($conn);
$itemModel = new Item($conn);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrf()) {
        setFlash("error", "Invalid request token.");
    } else {
        $reportId = (int)($_POST["report_id"] ?? 0);
        $itemId = (int)($_POST["item_id"] ?? 0);
        $action = $_POST["action"] ?? "";

        if ($action === "remove_item") {
            $itemModel->setStatus($itemId, "rejected");
            $reportModel->setStatus($reportId, "reviewed");
            setFlash("success", "Flagged listing rejected and report marked reviewed.");
        } elseif ($action === "dismiss") {
            $reportModel->setStatus($reportId, "dismissed");
            setFlash("success", "Content report dismissed.");
        }
    }
    header("Location: admin_reviews.php");
    exit();
}

$allContentReports = $reportModel->getAll();

$pageTitle = "Flagged Content";
$breadcrumb = "Home / Admin / Flagged Content";
$activePage = "admin_reviews";
$flash = getFlash();

require __DIR__ . "/../views/admin_reviews.php";
?>

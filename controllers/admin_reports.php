<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";

requireAdmin();

$itemModel = new Item($conn);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrf()) {
        setFlash("error", "Invalid request token.");
    } else {
        $itemId = (int)($_POST["item_id"] ?? 0);
        $action = $_POST["action"] ?? "";

        if ($action === "approve") {
            $itemModel->setStatus($itemId, "active");
            setFlash("success", "Item report approved and published.");
        } elseif ($action === "reject") {
            $itemModel->setStatus($itemId, "rejected");
            setFlash("success", "Item report rejected.");
        } elseif ($action === "delete") {
            $itemModel->deleteByAdmin($itemId);
            setFlash("success", "Item report removed permanently.");
        }
    }
    header("Location: admin_reports.php");
    exit();
}

$statusFilter = trim($_GET["status"] ?? "");
$typeFilter = trim($_GET["type"] ?? "");
$allReports = $itemModel->getAllForAdmin($statusFilter, $typeFilter);

$pageTitle = "Manage Reports";
$breadcrumb = "Home / Admin / Manage Reports";
$activePage = "admin_reports";
$flash = getFlash();

require __DIR__ . "/../views/admin_reports.php";
?>

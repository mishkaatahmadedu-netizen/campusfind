<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";

requireLogin();

$id = (int)($_GET["id"] ?? 0);
$userId = (int)$_SESSION["user_id"];
$itemModel = new Item($conn);
$item = $itemModel->findById($id);

// Enforce ownership check
if (!$item || (int)$item["user_id"] !== $userId) {
    setFlash("error", "You are not authorized to edit this report.");
    header("Location: my_reports.php");
    exit();
}

$reportType = $item["report_type"];
$formTitle = "Edit Item Report";
$formAction = "edit_report.php?id=" . $id;
$submitLabel = "Update Report";

$itemName = $item["item_name"];
$category = $item["category"];
$location = $item["location"];
$itemDate = $item["item_date"];
$description = $item["description"];
$contactPreference = $item["contact_preference"];
$currentImage = $item["image"];
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $itemName = trim($_POST["item_name"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $itemDate = trim($_POST["item_date"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $contactPreference = trim($_POST["contact_preference"] ?? "");

    if (!verifyCsrf()) {
        $error = "Invalid request token.";
    } elseif ($itemName === "" || $category === "" || $location === "" || $itemDate === "" || $description === "" || $contactPreference === "") {
        $error = "All required fields must be filled in.";
    } elseif (!in_array($category, Item::categories(), true)) {
        $error = "Please select a valid category.";
    } else {
        $upload = handleImageUpload("item_image", $currentImage);
        if (!$upload["ok"]) {
            $error = $upload["error"];
        } else {
            if ($itemModel->update($id, $userId, $itemName, $category, $description, $location, $itemDate, $upload["path"], $contactPreference)) {
                setFlash("success", "Item report updated successfully.");
                header("Location: my_reports.php");
                exit();
            } else {
                $error = "Failed to update item report.";
            }
        }
    }
}

$pageTitle = "Edit Report";
$breadcrumb = "Home / My Reports / Edit";
$activePage = "my_reports";
$flash = getFlash();

require __DIR__ . "/../views/item_form.php";
?>

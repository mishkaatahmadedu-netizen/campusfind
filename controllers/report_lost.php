<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";

requireLogin();
if (isAdmin()) {
    header("Location: admin_dashboard.php");
    exit();
}

$reportType = "lost";
$formTitle = "Report Lost Item";
$formAction = "report_lost.php";
$submitLabel = "Submit Lost Item Report";

$itemName = "";
$category = "";
$location = "";
$itemDate = date("Y-m-d");
$description = "";
$contactPreference = $_SESSION["email"] ?? "";
$currentImage = "assets/images/placeholder.png";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $itemName = trim($_POST["item_name"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $itemDate = trim($_POST["item_date"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $contactPreference = trim($_POST["contact_preference"] ?? "");

    if (!verifyCsrf()) {
        $error = "Invalid request token. Please try again.";
    } elseif ($itemName === "" || $category === "" || $location === "" || $itemDate === "" || $description === "" || $contactPreference === "") {
        $error = "All required fields must be filled in.";
    } elseif (!in_array($category, Item::categories(), true)) {
        $error = "Please select a valid category.";
    } else {
        $upload = handleImageUpload("item_image");
        if (!$upload["ok"]) {
            $error = $upload["error"];
        } else {
            $itemModel = new Item($conn);
            if ($itemModel->create((int)$_SESSION["user_id"], $itemName, $category, $description, "lost", $location, $itemDate, $upload["path"], $contactPreference)) {
                setFlash("success", "Lost item report submitted! It is pending admin approval.");
                header("Location: my_reports.php");
                exit();
            } else {
                $error = "Could not save your lost item report.";
            }
        }
    }
}

$pageTitle = "Report Lost Item";
$breadcrumb = "Home / Report Lost Item";
$activePage = "report_lost";
$flash = getFlash();

require __DIR__ . "/../views/item_form.php";
?>

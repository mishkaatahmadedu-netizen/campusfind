<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";

$reportType = "lost";
$keyword = trim($_GET["keyword"] ?? "");
$category = trim($_GET["category"] ?? "");
$location = trim($_GET["location"] ?? "");
$itemDate = trim($_GET["item_date"] ?? "");
$status = trim($_GET["status"] ?? "active");

$itemModel = new Item($conn);
$itemsResult = $itemModel->searchItems($reportType, $keyword, $category, $location, $itemDate, $status);

$pageTitle = "Browse Lost Items";
$breadcrumb = "Home / Browse Lost Items";
$activePage = "lost_items";
$flash = getFlash();

require __DIR__ . "/../views/items_list.php";
?>

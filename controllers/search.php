<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";

// Live AJAX search endpoint (same style as faculty's controllers/search.php)
$reportType = ($_POST["type"] ?? "found") === "lost" ? "lost" : "found";
$keyword = trim($_POST["keyword"] ?? "");
$category = trim($_POST["category"] ?? "");
$location = trim($_POST["location"] ?? "");
$itemDate = trim($_POST["item_date"] ?? "");
$status = trim($_POST["status"] ?? "active");

$itemModel = new Item($conn);
$itemsResult = $itemModel->searchItems($reportType, $keyword, $category, $location, $itemDate, $status);

require __DIR__ . "/../views/search_rows.php";
?>

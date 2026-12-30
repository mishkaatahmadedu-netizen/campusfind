<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";

$itemModel = new Item($conn);
$recentLost = $itemModel->getRecentActive("lost", 3);
$recentFound = $itemModel->getRecentActive("found", 3);

$pageTitle = "Home";
$activePage = "home";
$flash = getFlash();

require __DIR__ . "/../views/home.php";
?>

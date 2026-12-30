<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/User.php";

requireAdmin();

$userModel = new User($conn);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrf()) {
        setFlash("error", "Invalid request token.");
    } else {
        $targetUserId = (int)($_POST["user_id"] ?? 0);
        $action = $_POST["action"] ?? "";

        if ($targetUserId === (int)$_SESSION["user_id"]) {
            setFlash("error", "You cannot deactivate your own admin account.");
        } elseif ($action === "deactivate") {
            $userModel->setStatus($targetUserId, "deactivated");
            setFlash("success", "User account deactivated.");
        } elseif ($action === "activate") {
            $userModel->setStatus($targetUserId, "active");
            setFlash("success", "User account activated.");
        }
    }
    header("Location: admin_users.php");
    exit();
}

$allUsers = $userModel->getAllUsers();

$pageTitle = "Manage Users";
$breadcrumb = "Home / Admin / Manage Users";
$activePage = "admin_users";
$flash = getFlash();

require __DIR__ . "/../views/admin_users.php";
?>

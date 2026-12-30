<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/User.php";

requireLogin();

$userId = (int)$_SESSION["user_id"];
$userModel = new User($conn);
$user = $userModel->findById($userId);
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $newPassword = $_POST["new_password"] ?? "";

    if (!verifyCsrf()) {
        $error = "Invalid request token.";
    } elseif ($fullName === "" || $email === "") {
        $error = "Full Name and Email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($userModel->emailExistsForOther($email, $userId)) {
        $error = "This email is already used by another account.";
    } elseif ($newPassword !== "" && strlen($newPassword) < 6) {
        $error = "New password must be at least 6 characters long.";
    } else {
        $userModel->updateProfile($userId, $fullName, $email);
        if ($newPassword !== "") {
            $userModel->updatePassword($userId, password_hash($newPassword, PASSWORD_DEFAULT));
        }

        $_SESSION["full_name"] = $fullName;
        $_SESSION["email"] = $email;

        setFlash("success", "Profile updated successfully.");
        header("Location: profile.php");
        exit();
    }

    $user["full_name"] = $fullName;
    $user["email"] = $email;
}

$pageTitle = "My Profile";
$breadcrumb = "Home / My Profile";
$activePage = "profile";
$flash = getFlash();

require __DIR__ . "/../views/profile.php";
?>

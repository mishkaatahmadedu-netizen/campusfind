<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/User.php";

if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? "admin_dashboard.php" : "dashboard.php"));
    exit();
}

$fullName = "";
$studentId = "";
$email = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $studentId = trim($_POST["student_id"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!verifyCsrf()) {
        $error = "Invalid request token. Please refresh and try again.";
    } elseif ($fullName === "" || $studentId === "" || $email === "" || $password === "") {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirmPassword) {
        $error = "Password and Confirm Password do not match.";
    } else {
        $userModel = new User($conn);
        if ($userModel->findByEmail($email)) {
            $error = "An account with this email already exists.";
        } elseif ($userModel->findByStudentId($studentId)) {
            $error = "An account with this Student ID already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            if ($userModel->register($fullName, $studentId, $email, $hashed)) {
                setFlash("success", "Registration successful! Please log in with your email and password.");
                header("Location: login.php");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

$pageTitle = "Register";
$activePage = "register";
$flash = getFlash();

require __DIR__ . "/../views/register.php";
?>

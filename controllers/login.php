<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/User.php";

if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? "admin_dashboard.php" : "dashboard.php"));
    exit();
}

$email = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!verifyCsrf()) {
        $error = "Invalid request token. Please try again.";
    } elseif ($email === "" || $password === "") {
        $error = "Please enter both email and password.";
    } else {
        $userModel = new User($conn);
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user["password"])) {
            if ($user["status"] !== "active") {
                $error = "Your account has been deactivated. Please contact the administrator.";
            } else {
                session_regenerate_id(true);
                $_SESSION["user_id"] = (int)$user["id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["student_id"] = $user["student_id"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];

                if ($user["role"] === "admin") {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit();
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}

$pageTitle = "Login";
$activePage = "login";
$flash = getFlash();

require __DIR__ . "/../views/login.php";
?>

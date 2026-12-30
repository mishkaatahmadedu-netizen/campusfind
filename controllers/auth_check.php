<?php
// Start session once across controllers
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape output safely to prevent XSS
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Check if user is logged in
function isLoggedIn()
{
    return isset($_SESSION["user_id"]);
}

// Check if logged-in user is an administrator
function isAdmin()
{
    return isset($_SESSION["role"]) && $_SESSION["role"] === "admin";
}

// Require student or admin login
function requireLogin()
{
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Require administrator role
function requireAdmin()
{
    requireLogin();
    if (!isAdmin()) {
        header("Location: dashboard.php");
        exit();
    }
}

// Generate and retrieve CSRF token
function csrfToken()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

// Verify CSRF token from POST request
function verifyCsrf()
{
    $token = $_POST["csrf_token"] ?? "";
    return !empty($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
}

// Simple flash message helpers for redirects
function setFlash($type, $message)
{
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

function getFlash()
{
    if (!empty($_SESSION["flash"])) {
        $flash = $_SESSION["flash"];
        unset($_SESSION["flash"]);
        return $flash;
    }
    return null;
}

// Validate and save optional uploaded item image
// Returns ["ok" => bool, "path" => string, "error" => string]
function handleImageUpload($fileInputName, $currentPath = "assets/images/placeholder.png")
{
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]["error"] === UPLOAD_ERR_NO_FILE) {
        return ["ok" => true, "path" => $currentPath, "error" => ""];
    }

    $file = $_FILES[$fileInputName];

    if ($file["error"] !== UPLOAD_ERR_OK) {
        return ["ok" => false, "path" => $currentPath, "error" => "File upload failed. Please try again."];
    }

    // Max size: 2 MB
    if ($file["size"] > 2 * 1024 * 1024) {
        return ["ok" => false, "path" => $currentPath, "error" => "Image size must be 2 MB or less."];
    }

    // Validate extension
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $allowedExts = ["jpg", "jpeg", "png", "webp"];
    if (!in_array($ext, $allowedExts, true)) {
        return ["ok" => false, "path" => $currentPath, "error" => "Only JPG, JPEG, PNG, and WebP images are allowed."];
    }

    // Validate real MIME type using finfo (blocks disguised PHP files)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file["tmp_name"]);
    finfo_close($finfo);

    $allowedMimes = ["image/jpeg", "image/png", "image/webp"];
    if (!in_array($mime, $allowedMimes, true)) {
        return ["ok" => false, "path" => $currentPath, "error" => "Invalid image file format."];
    }

    // Verify actual image dimensions
    if (@getimagesize($file["tmp_name"]) === false) {
        return ["ok" => false, "path" => $currentPath, "error" => "Uploaded file is not a valid image."];
    }

    $uploadDir = __DIR__ . "/../uploads/items/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $newName = uniqid("item_", true) . "." . $ext;
    $destPath = $uploadDir . $newName;

    if (!move_uploaded_file($file["tmp_name"], $destPath)) {
        return ["ok" => false, "path" => $currentPath, "error" => "Could not save uploaded image."];
    }

    return ["ok" => true, "path" => "uploads/items/" . $newName, "error" => ""];
}

// Helper to get user initials (e.g. "Rahim Ahmed" -> "RA")
function getInitials($name)
{
    $parts = preg_split("/\s+/", trim((string)$name));
    $initials = "";
    foreach ($parts as $p) {
        if ($p !== "") {
            $initials .= strtoupper(substr($p, 0, 1));
        }
        if (strlen($initials) >= 2) {
            break;
        }
    }
    return $initials !== "" ? $initials : "U";
}

// Helper to build relative image src from views/controllers inside /controllers/
function itemImageSrc($imagePath)
{
    $path = trim((string)$imagePath);
    if ($path === "") {
        $path = "assets/images/placeholder.png";
    }
    return "../" . ltrim($path, "/");
}
?>

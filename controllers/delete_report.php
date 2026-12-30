<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/Item.php";

requireLogin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrf()) {
        setFlash("error", "Invalid request token.");
    } else {
        $id = (int)($_POST["id"] ?? 0);
        $userId = (int)$_SESSION["user_id"];
        $itemModel = new Item($conn);
        $item = $itemModel->findById($id);

        if (!$item || (int)$item["user_id"] !== $userId) {
            setFlash("error", "You are not authorized to delete this report.");
        } elseif ($itemModel->deleteByOwner($id, $userId)) {
            setFlash("success", "Report deleted successfully.");
        } else {
            setFlash("error", "Could not delete report.");
        }
    }
}

header("Location: my_reports.php");
exit();
?>

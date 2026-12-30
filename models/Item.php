<?php
require_once __DIR__ . "/db.php";

class Item
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Official CampusFind categories
    public static function categories()
    {
        return [
            "Electronics",
            "Wallets and money",
            "ID cards and documents",
            "Books and stationery",
            "Bags",
            "Keys",
            "Clothing",
            "Other"
        ];
    }

    // Create a new lost or found report (starts as 'pending' for admin approval)
    public function create($userId, $itemName, $category, $description, $reportType, $location, $itemDate, $imagePath, $contactPreference)
    {
        $sql = "INSERT INTO items (user_id, item_name, category, description, report_type, location, item_date, image, contact_preference, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "issssssss",
            $userId,
            $itemName,
            $category,
            $description,
            $reportType,
            $location,
            $itemDate,
            $imagePath,
            $contactPreference
        );
        return mysqli_stmt_execute($stmt);
    }

    // Get single item with reporter name and student ID
    public function findById($id)
    {
        $sql = "SELECT items.*, users.full_name AS reporter_name, users.student_id AS reporter_student_id
                FROM items
                JOIN users ON items.user_id = users.id
                WHERE items.id = ?
                LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // Recent active items for Homepage & Dashboard
    public function getRecentActive($reportType = "", $limit = 6)
    {
        if ($reportType === "lost" || $reportType === "found") {
            $sql = "SELECT items.*, users.full_name AS reporter_name
                    FROM items
                    JOIN users ON items.user_id = users.id
                    WHERE items.status = 'active' AND items.report_type = ?
                    ORDER BY items.created_at DESC
                    LIMIT ?";
            $stmt = mysqli_prepare($this->conn, $sql);
            mysqli_stmt_bind_param($stmt, "si", $reportType, $limit);
        } else {
            $sql = "SELECT items.*, users.full_name AS reporter_name
                    FROM items
                    JOIN users ON items.user_id = users.id
                    WHERE items.status = 'active'
                    ORDER BY items.created_at DESC
                    LIMIT ?";
            $stmt = mysqli_prepare($this->conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $limit);
        }
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }

    // Search and filter items (used by lost_items.php, found_items.php, and AJAX search.php)
    public function searchItems($reportType, $keyword = "", $category = "", $location = "", $itemDate = "", $status = "active")
    {
        $sql = "SELECT items.*, users.full_name AS reporter_name
                FROM items
                JOIN users ON items.user_id = users.id
                WHERE items.report_type = ?";
        $types = "s";
        $params = [$reportType];

        // Public listings show active items by default; if user picks a specific status filter, allow active/resolved
        if ($status === "resolved") {
            $sql .= " AND items.status = 'resolved'";
        } else {
            $sql .= " AND items.status = 'active'";
        }

        if ($keyword !== "") {
            $sql .= " AND (items.item_name LIKE ? OR items.description LIKE ? OR items.location LIKE ?)";
            $like = "%" . $keyword . "%";
            $types .= "sss";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($category !== "") {
            $sql .= " AND items.category = ?";
            $types .= "s";
            $params[] = $category;
        }

        if ($location !== "") {
            $sql .= " AND items.location LIKE ?";
            $types .= "s";
            $params[] = "%" . $location . "%";
        }

        if ($itemDate !== "") {
            $sql .= " AND items.item_date = ?";
            $types .= "s";
            $params[] = $itemDate;
        }

        $sql .= " ORDER BY items.item_date DESC, items.id DESC";

        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }

    // Get all reports belonging to a specific student (lost, found, or all)
    public function getByUser($userId, $reportType = "")
    {
        if ($reportType === "lost" || $reportType === "found") {
            $sql = "SELECT * FROM items WHERE user_id = ? AND report_type = ? ORDER BY created_at DESC";
            $stmt = mysqli_prepare($this->conn, $sql);
            mysqli_stmt_bind_param($stmt, "is", $userId, $reportType);
        } else {
            $sql = "SELECT * FROM items WHERE user_id = ? ORDER BY created_at DESC";
            $stmt = mysqli_prepare($this->conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $userId);
        }
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }

    // Count items for student dashboard stats
    public function countUserItems($userId, $reportType = "", $status = "")
    {
        $sql = "SELECT COUNT(*) AS total FROM items WHERE user_id = ?";
        $types = "i";
        $params = [$userId];

        if ($reportType !== "") {
            $sql .= " AND report_type = ?";
            $types .= "s";
            $params[] = $reportType;
        }
        if ($status !== "") {
            $sql .= " AND status = ?";
            $types .= "s";
            $params[] = $status;
        }

        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        return (int)($row["total"] ?? 0);
    }

    // Update own item report (enforces ownership in WHERE clause too)
    public function update($id, $userId, $itemName, $category, $description, $location, $itemDate, $imagePath, $contactPreference)
    {
        $sql = "UPDATE items
                SET item_name = ?, category = ?, description = ?, location = ?, item_date = ?, image = ?, contact_preference = ?
                WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sssssssii",
            $itemName,
            $category,
            $description,
            $location,
            $itemDate,
            $imagePath,
            $contactPreference,
            $id,
            $userId
        );
        return mysqli_stmt_execute($stmt);
    }

    // Delete own item report
    public function deleteByOwner($id, $userId)
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM items WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $id, $userId);
        return mysqli_stmt_execute($stmt);
    }

    // Admin: delete any inappropriate item
    public function deleteByAdmin($id)
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM items WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    // Admin or recovery workflow: update item status
    public function setStatus($id, $status)
    {
        $stmt = mysqli_prepare($this->conn, "UPDATE items SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        return mysqli_stmt_execute($stmt);
    }

    // Admin: view all items with optional status/type filter
    public function getAllForAdmin($statusFilter = "", $typeFilter = "")
    {
        $sql = "SELECT items.*, users.full_name AS reporter_name, users.student_id AS reporter_student_id
                FROM items
                JOIN users ON items.user_id = users.id
                WHERE 1=1";
        $types = "";
        $params = [];

        if ($statusFilter !== "") {
            $sql .= " AND items.status = ?";
            $types .= "s";
            $params[] = $statusFilter;
        }
        if ($typeFilter !== "") {
            $sql .= " AND items.report_type = ?";
            $types .= "s";
            $params[] = $typeFilter;
        }
        $sql .= " ORDER BY items.created_at DESC";

        if ($types === "") {
            return mysqli_query($this->conn, $sql);
        }
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }

    // Admin stats helper
    public function countAll($reportType = "", $status = "")
    {
        $sql = "SELECT COUNT(*) AS total FROM items WHERE 1=1";
        $types = "";
        $params = [];

        if ($reportType !== "") {
            $sql .= " AND report_type = ?";
            $types .= "s";
            $params[] = $reportType;
        }
        if ($status !== "") {
            $sql .= " AND status = ?";
            $types .= "s";
            $params[] = $status;
        }
        if ($types === "") {
            $row = mysqli_fetch_assoc(mysqli_query($this->conn, $sql));
            return (int)($row["total"] ?? 0);
        }
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        return (int)($row["total"] ?? 0);
    }
}
?>

<?php
require_once __DIR__ . "/db.php";

class Report
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Student flags a suspicious or inappropriate listing
    public function create($reporterId, $itemId, $reason)
    {
        $sql = "INSERT INTO reports (reporter_id, item_id, reason, status) VALUES (?, ?, ?, 'pending')";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "iis", $reporterId, $itemId, $reason);
        return mysqli_stmt_execute($stmt);
    }

    // Admin: list all user-submitted content reports
    public function getAll()
    {
        $sql = "SELECT reports.*, items.item_name, items.report_type, items.status AS item_status,
                       users.full_name AS reporter_name, users.student_id AS reporter_student_id
                FROM reports
                JOIN items ON reports.item_id = items.id
                JOIN users ON reports.reporter_id = users.id
                ORDER BY reports.created_at DESC";
        return mysqli_query($this->conn, $sql);
    }

    // Admin: update review status ('reviewed' or 'dismissed')
    public function setStatus($reportId, $status)
    {
        $stmt = mysqli_prepare($this->conn, "UPDATE reports SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $reportId);
        return mysqli_stmt_execute($stmt);
    }
}
?>

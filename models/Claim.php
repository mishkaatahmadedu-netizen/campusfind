<?php
require_once __DIR__ . "/db.php";

class Claim
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Create a new claim for a found item
    public function create($itemId, $claimantId, $message, $identifyingDetail, $contactInfo)
    {
        $sql = "INSERT INTO claims (item_id, claimant_id, message, identifying_detail, contact_info, status)
                VALUES (?, ?, ?, ?, ?, 'pending')";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "iisss", $itemId, $claimantId, $message, $identifyingDetail, $contactInfo);
        return mysqli_stmt_execute($stmt);
    }

    // Prevent duplicate pending claims by the same student for the same item
    public function hasPendingClaim($itemId, $claimantId)
    {
        $sql = "SELECT id FROM claims WHERE item_id = ? AND claimant_id = ? AND status = 'pending' LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $itemId, $claimantId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_num_rows($result) > 0;
    }

    // Check if a user has an accepted or completed claim on an item (to allow viewing finder contact)
    public function hasApprovedClaim($itemId, $claimantId)
    {
        $sql = "SELECT id FROM claims
                WHERE item_id = ? AND claimant_id = ? AND status IN ('accepted', 'completed')
                LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $itemId, $claimantId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_num_rows($result) > 0;
    }

    // Get claim with item owner (finder) ID for authorization checks
    public function findByIdWithItem($claimId)
    {
        $sql = "SELECT claims.*, items.user_id AS finder_id, items.item_name
                FROM claims
                JOIN items ON claims.item_id = items.id
                WHERE claims.id = ?
                LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $claimId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // Get all claims submitted by a student (Claimant view)
    public function getByClaimant($claimantId)
    {
        $sql = "SELECT claims.*, items.item_name, items.location, items.contact_preference,
                       finder.full_name AS finder_name
                FROM claims
                JOIN items ON claims.item_id = items.id
                JOIN users AS finder ON items.user_id = finder.id
                WHERE claims.claimant_id = ?
                ORDER BY claims.created_at DESC";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $claimantId);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }

    // Get all claims received on a finder's found items
    public function getForFinder($finderId)
    {
        $sql = "SELECT claims.*, items.item_name, items.status AS item_status,
                       claimant.full_name AS claimant_name, claimant.student_id AS claimant_student_id
                FROM claims
                JOIN items ON claims.item_id = items.id
                JOIN users AS claimant ON claims.claimant_id = claimant.id
                WHERE items.user_id = ?
                ORDER BY claims.created_at DESC";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $finderId);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }

    // Count active (pending/accepted) claims for student dashboard card
    public function countActiveForClaimant($claimantId)
    {
        $sql = "SELECT COUNT(*) AS total FROM claims WHERE claimant_id = ? AND status IN ('pending', 'accepted')";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $claimantId);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        return (int)($row["total"] ?? 0);
    }

    // Update claim status ('accepted', 'rejected', 'completed')
    public function setStatus($claimId, $status)
    {
        $stmt = mysqli_prepare($this->conn, "UPDATE claims SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $claimId);
        return mysqli_stmt_execute($stmt);
    }

    // Admin: get all claims across the system
    public function getAllForAdmin()
    {
        $sql = "SELECT claims.*, items.item_name, items.report_type,
                       claimant.full_name AS claimant_name, claimant.student_id AS claimant_student_id,
                       finder.full_name AS finder_name
                FROM claims
                JOIN items ON claims.item_id = items.id
                JOIN users AS claimant ON claims.claimant_id = claimant.id
                JOIN users AS finder ON items.user_id = finder.id
                ORDER BY claims.created_at DESC";
        return mysqli_query($this->conn, $sql);
    }

    // Admin: count pending claims
    public function countPending()
    {
        $row = mysqli_fetch_assoc(mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM claims WHERE status = 'pending'"));
        return (int)($row["total"] ?? 0);
    }
}
?>

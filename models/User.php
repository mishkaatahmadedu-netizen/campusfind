<?php
require_once __DIR__ . "/db.php";

class User
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Find user by email (used for login and duplicate check)
    public function findByEmail($email)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // Find user by student ID (used for duplicate check during registration)
    public function findByStudentId($studentId)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM users WHERE student_id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $studentId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // Find user by primary key ID
    public function findById($id)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM users WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // Register a new student account (role is always 'student' for public signup)
    public function register($fullName, $studentId, $email, $hashedPassword)
    {
        $sql = "INSERT INTO users (full_name, student_id, email, password, role, status)
                VALUES (?, ?, ?, ?, 'student', 'active')";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $fullName, $studentId, $email, $hashedPassword);
        return mysqli_stmt_execute($stmt);
    }

    // Update student profile (name and email; role cannot be changed by user)
    public function updateProfile($id, $fullName, $email)
    {
        $sql = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $fullName, $email, $id);
        return mysqli_stmt_execute($stmt);
    }

    // Update user password hash
    public function updatePassword($id, $hashedPassword)
    {
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "si", $hashedPassword, $id);
        return mysqli_stmt_execute($stmt);
    }

    // Check if email belongs to another user
    public function emailExistsForOther($email, $excludeId)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "si", $email, $excludeId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_num_rows($result) > 0;
    }

    // Admin: get all users
    public function getAllUsers()
    {
        $sql = "SELECT id, full_name, student_id, email, role, status, created_at FROM users ORDER BY created_at DESC";
        return mysqli_query($this->conn, $sql);
    }

    // Admin: activate or deactivate a user account
    public function setStatus($id, $status)
    {
        $stmt = mysqli_prepare($this->conn, "UPDATE users SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        return mysqli_stmt_execute($stmt);
    }

    // Admin: count total students
    public function countStudents()
    {
        $result = mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'student'");
        $row = mysqli_fetch_assoc($result);
        return (int)($row["total"] ?? 0);
    }
}
?>

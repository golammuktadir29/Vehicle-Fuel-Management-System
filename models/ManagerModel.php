<?php
class ManagerModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function ensureTable()
    {
        mysqli_query(
            $this->conn,
            "CREATE TABLE IF NOT EXISTS managers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(100) NOT NULL UNIQUE,
                pass VARCHAR(255) NOT NULL
            )"
        );
    }

    public function existsByUsername($username)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT id FROM managers WHERE username = ? LIMIT 1");
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $exists = $result && mysqli_num_rows($result) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }

    public function create($username, $hashedPassword)
    {
        $stmt = mysqli_prepare($this->conn, "INSERT INTO managers (username, pass) VALUES (?, ?)");
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ss", $username, $hashedPassword);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function countAll()
    {
        $result = mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM managers");
        if (!$result) {
            return 0;
        }
        $row = mysqli_fetch_assoc($result);
        return (int)($row["total"] ?? 0);
    }
}

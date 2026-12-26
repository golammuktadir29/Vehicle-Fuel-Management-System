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

    public function ensureDefaultManager()
    {
        if ($this->countAll() === 0) {
            $hashedPassword = password_hash("manager123", PASSWORD_DEFAULT);
            $this->create("manager1", $hashedPassword);
        }
    }

    public function findByUsername($username)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM managers WHERE username = ? LIMIT 1");
        if (!$stmt) {
            return null;
        }
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
        return $row;
    }

    public function existsByUsername($username)
    {
        return $this->findByUsername($username) !== null;
    }

    public function updatePassword($username, $hashedPassword)
    {
        $stmt = mysqli_prepare($this->conn, "UPDATE managers SET pass = ? WHERE username = ?");
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ss", $hashedPassword, $username);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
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

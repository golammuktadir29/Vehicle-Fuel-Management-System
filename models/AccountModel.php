<?php
class AccountModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function ensureDefaultAdmin()
    {
        $adminEmail = "admin@vfms.com";
        if (!$this->existsByEmail($adminEmail)) {
            $hashedPassword = password_hash("admin123", PASSWORD_DEFAULT);
            $this->create("Admin", $adminEmail, "00000000000", "N/A", "ADMIN", $hashedPassword);
        }
    }

    public function findByEmail($email)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM account WHERE email = ? LIMIT 1");
        if (!$stmt) {
            return null;
        }
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
        return $row;
    }

    public function existsByEmail($email)
    {
        return $this->findByEmail($email) !== null;
    }

    public function create($username, $email, $phone, $vehicleType, $vehicleRegistrationNumber, $hashedPassword)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO account (username, email, phone, vehicletype, vehicleregistrationnumber, pass)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $username,
            $email,
            $phone,
            $vehicleType,
            $vehicleRegistrationNumber,
            $hashedPassword
        );
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function updatePassword($email, $hashedPassword)
    {
        $stmt = mysqli_prepare($this->conn, "UPDATE account SET pass = ? WHERE email = ?");
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ss", $hashedPassword, $email);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function countAll()
    {
        $result = mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM account");
        if (!$result) {
            return 0;
        }
        $row = mysqli_fetch_assoc($result);
        return (int)($row["total"] ?? 0);
    }
}

<?php
class EmergencyTicketModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function create($email, $emergencyType, $location, $description)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO emergency_ticket (email, emergencytype, elocation, edescription)
             VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ssss", $email, $emergencyType, $location, $description);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function getAll()
    {
        $result = mysqli_query($this->conn, "SELECT * FROM emergency_ticket ORDER BY id DESC");
        $rows = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function getByEmail($email)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM emergency_ticket WHERE email = ? ORDER BY id DESC");
        if (!$stmt) {
            return [];
        }
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $rows = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        mysqli_stmt_close($stmt);
        return $rows;
    }
}

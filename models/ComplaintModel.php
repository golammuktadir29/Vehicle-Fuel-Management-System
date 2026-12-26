<?php
class ComplaintModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function create($email, $complaintType, $complaintDescription)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO complaints (email, complainttype, complaintdescription)
             VALUES (?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "sss", $email, $complaintType, $complaintDescription);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function getAll()
    {
        $result = mysqli_query($this->conn, "SELECT * FROM complaints ORDER BY id DESC");
        $rows = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        return $rows;
    }
}

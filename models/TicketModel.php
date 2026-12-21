<?php
class TicketModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function create($email, $fuelType, $quantity, $station, $tdate, $ttime)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO ticket (email, fueltype, quantity, station, tdate, ttime)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ssisss", $email, $fuelType, $quantity, $station, $tdate, $ttime);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function getByEmail($email)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM ticket WHERE email = ? ORDER BY tdate DESC");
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

    public function getAll($orderBy = "id DESC")
    {
        $allowedOrders = [
            "id DESC" => "id DESC",
            "tdate DESC, id DESC" => "tdate DESC, id DESC",
        ];
        $orderSql = $allowedOrders[$orderBy] ?? "id DESC";

        $result = mysqli_query($this->conn, "SELECT * FROM ticket ORDER BY $orderSql");
        $rows = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function deleteByIdAndEmail($id, $email)
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM ticket WHERE id = ? AND email = ?");
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "is", $id, $email);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }
}

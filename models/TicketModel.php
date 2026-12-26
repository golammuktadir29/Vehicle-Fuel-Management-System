<?php
class TicketModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function ensurePaymentColumns()
    {
        $columns = [
            "unit_price" => "DECIMAL(10,2) NOT NULL DEFAULT 0",
            "total_amount" => "DECIMAL(10,2) NOT NULL DEFAULT 0",
            "payment_method" => "VARCHAR(30) NOT NULL DEFAULT 'Cash'",
            "cash_given" => "DECIMAL(10,2) DEFAULT NULL",
            "change_amount" => "DECIMAL(10,2) DEFAULT NULL",
            "payment_number" => "VARCHAR(30) DEFAULT NULL",
            "created_at" => "DATETIME DEFAULT NULL",
        ];

        foreach ($columns as $name => $definition) {
            $result = mysqli_query($this->conn, "SHOW COLUMNS FROM ticket LIKE '$name'");
            if ($result && mysqli_num_rows($result) === 0) {
                mysqli_query($this->conn, "ALTER TABLE ticket ADD COLUMN `$name` $definition");
            }
        }
    }

    public function create(
        $email,
        $fuelType,
        $quantity,
        $station,
        $tdate,
        $ttime,
        $unitPrice,
        $totalAmount,
        $paymentMethod,
        $cashGiven,
        $changeAmount,
        $paymentNumber
    ) {
        $createdAt = date("Y-m-d H:i:s");
        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO ticket (
                email, fueltype, quantity, station, tdate, ttime,
                unit_price, total_amount, payment_method, cash_given, change_amount, payment_number, created_at
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param(
            $stmt,
            "ssisssddsddss",
            $email,
            $fuelType,
            $quantity,
            $station,
            $tdate,
            $ttime,
            $unitPrice,
            $totalAmount,
            $paymentMethod,
            $cashGiven,
            $changeAmount,
            $paymentNumber,
            $createdAt
        );
        $ticketId = false;
        if (mysqli_stmt_execute($stmt)) {
            $ticketId = mysqli_insert_id($this->conn);
        }
        mysqli_stmt_close($stmt);
        return $ticketId;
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

    public function getAll()
    {
        $result = mysqli_query($this->conn, "SELECT * FROM ticket ORDER BY id DESC");
        $rows = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function getAllByDate()
    {
        $result = mysqli_query($this->conn, "SELECT * FROM ticket ORDER BY tdate DESC, id DESC");
        $rows = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function findByIdAndEmail($id, $email)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM ticket WHERE id = ? AND email = ? LIMIT 1");
        if (!$stmt) {
            return null;
        }
        mysqli_stmt_bind_param($stmt, "is", $id, $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
        return $row;
    }

    public function deleteByIdAndEmail($id, $email)
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM ticket WHERE id = ? AND email = ?");
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "is", $id, $email);
        $ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
        mysqli_stmt_close($stmt);
        return $ok;
    }
}

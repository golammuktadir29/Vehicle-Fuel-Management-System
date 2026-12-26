<?php
class FuelPurchaseModel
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
            "CREATE TABLE IF NOT EXISTS fuel_purchases (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(255) NOT NULL,
                fueltype VARCHAR(100) NOT NULL,
                quantity DECIMAL(10,2) NOT NULL,
                cost DECIMAL(10,2) NOT NULL,
                pdate DATE NOT NULL
            )"
        );
    }

    public function create($email, $fuelType, $quantity, $cost, $pdate)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO fuel_purchases (email, fueltype, quantity, cost, pdate)
             VALUES (?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ssdds", $email, $fuelType, $quantity, $cost, $pdate);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function getAll()
    {
        $result = mysqli_query($this->conn, "SELECT * FROM fuel_purchases ORDER BY id DESC");
        $rows = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        return $rows;
    }
}

<?php
class FuelStockModel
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
            "CREATE TABLE IF NOT EXISTS fuel_stock (
                id INT AUTO_INCREMENT PRIMARY KEY,
                fueltype VARCHAR(100) NOT NULL UNIQUE,
                quantity DECIMAL(10,2) NOT NULL DEFAULT 0,
                price DECIMAL(10,2) NOT NULL DEFAULT 0
            )"
        );
    }

    public function getAll()
    {
        $result = mysqli_query($this->conn, "SELECT * FROM fuel_stock ORDER BY fueltype ASC");
        $rows = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function existsByFuelType($fuelType)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT id FROM fuel_stock WHERE fueltype = ? LIMIT 1");
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "s", $fuelType);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $exists = $result && mysqli_num_rows($result) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }

    public function upsertQuantity($fuelType, $quantity)
    {
        if ($this->existsByFuelType($fuelType)) {
            $stmt = mysqli_prepare($this->conn, "UPDATE fuel_stock SET quantity = ? WHERE fueltype = ?");
            if (!$stmt) {
                return false;
            }
            mysqli_stmt_bind_param($stmt, "ds", $quantity, $fuelType);
        } else {
            $stmt = mysqli_prepare($this->conn, "INSERT INTO fuel_stock (fueltype, quantity, price) VALUES (?, ?, 0)");
            if (!$stmt) {
                return false;
            }
            mysqli_stmt_bind_param($stmt, "sd", $fuelType, $quantity);
        }
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function upsertPrice($fuelType, $price)
    {
        if ($this->existsByFuelType($fuelType)) {
            $stmt = mysqli_prepare($this->conn, "UPDATE fuel_stock SET price = ? WHERE fueltype = ?");
            if (!$stmt) {
                return false;
            }
            mysqli_stmt_bind_param($stmt, "ds", $price, $fuelType);
        } else {
            $stmt = mysqli_prepare($this->conn, "INSERT INTO fuel_stock (fueltype, quantity, price) VALUES (?, 0, ?)");
            if (!$stmt) {
                return false;
            }
            mysqli_stmt_bind_param($stmt, "sd", $fuelType, $price);
        }
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function addQuantity($fuelType, $quantity)
    {
        if ($this->existsByFuelType($fuelType)) {
            $stmt = mysqli_prepare($this->conn, "UPDATE fuel_stock SET quantity = quantity + ? WHERE fueltype = ?");
            if (!$stmt) {
                return false;
            }
            mysqli_stmt_bind_param($stmt, "ds", $quantity, $fuelType);
        } else {
            $stmt = mysqli_prepare($this->conn, "INSERT INTO fuel_stock (fueltype, quantity, price) VALUES (?, ?, 0)");
            if (!$stmt) {
                return false;
            }
            mysqli_stmt_bind_param($stmt, "sd", $fuelType, $quantity);
        }
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }
}

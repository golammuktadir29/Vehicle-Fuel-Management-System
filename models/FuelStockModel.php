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

    public function ensureDefaultFuelPrices()
    {
        $result = mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM fuel_stock");
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            if ((int)($row["total"] ?? 0) === 0) {
                $defaults = [
                    ["Petrol", 1000.00, 125.00],
                    ["Octane", 1000.00, 130.00],
                    ["Diesel", 1000.00, 109.00],
                    ["CNG", 1000.00, 43.00],
                ];
                $stmt = mysqli_prepare(
                    $this->conn,
                    "INSERT INTO fuel_stock (fueltype, quantity, price) VALUES (?, ?, ?)"
                );
                if ($stmt) {
                    foreach ($defaults as $fuel) {
                        mysqli_stmt_bind_param($stmt, "sdd", $fuel[0], $fuel[1], $fuel[2]);
                        mysqli_stmt_execute($stmt);
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        }
    }

    public function getByFuelType($fuelType)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM fuel_stock WHERE fueltype = ? LIMIT 1");
        if (!$stmt) {
            return null;
        }
        mysqli_stmt_bind_param($stmt, "s", $fuelType);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
        return $row;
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

    public function removeQuantity($fuelType, $quantity)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE fuel_stock SET quantity = quantity - ? WHERE fueltype = ? AND quantity >= ?"
        );
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "dsd", $quantity, $fuelType, $quantity);
        $ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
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

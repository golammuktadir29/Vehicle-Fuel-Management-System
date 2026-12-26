<?php
require_once __DIR__ . "/../models/ManagerModel.php";
require_once __DIR__ . "/../models/FuelStockModel.php";
require_once __DIR__ . "/../models/FuelPurchaseModel.php";
require_once __DIR__ . "/../models/TicketModel.php";
require_once __DIR__ . "/../models/EmergencyTicketModel.php";

class StationManagerController
{
    private $managerModel;
    private $fuelStockModel;
    private $fuelPurchaseModel;
    private $ticketModel;
    private $emergencyModel;

    public function __construct($conn)
    {
        $this->managerModel = new ManagerModel($conn);
        $this->fuelStockModel = new FuelStockModel($conn);
        $this->fuelPurchaseModel = new FuelPurchaseModel($conn);
        $this->ticketModel = new TicketModel($conn);
        $this->emergencyModel = new EmergencyTicketModel($conn);
    }

    public function index()
    {
        if (!isset($_SESSION["page"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["page"] !== "station-manager") {
            header("Location: index.php?page=" . $_SESSION["page"]);
            exit;
        }

        $email = $_SESSION["email"];

        if (isset($_COOKIE["username"])) {
            $cookieMessage = "Welcome " . $_COOKIE["username"];
        } else {
            $cookieMessage = "No cookie found.";
        }

        $this->fuelStockModel->ensureTable();
        $this->fuelStockModel->ensureDefaultFuelPrices();
        $this->fuelPurchaseModel->ensureTable();
        $this->ticketModel->ensurePaymentColumns();

        $stockFuelType = "";
        $stockQuantity = "";
        $stockFuelTypeError = "";
        $stockQuantityError = "";
        $stockMessage = "";

        $priceFuelType = "";
        $newPrice = "";
        $priceFuelTypeError = "";
        $newPriceError = "";
        $priceMessage = "";

        $purchaseFuelType = "";
        $purchaseQuantity = "";
        $purchaseCost = "";
        $purchaseFuelTypeError = "";
        $purchaseQuantityError = "";
        $purchaseCostError = "";
        $purchaseMessage = "";

        $currentPassword = "";
        $newPassword = "";
        $confirmPassword = "";
        $currentPasswordError = "";
        $newPasswordError = "";
        $confirmPasswordError = "";
        $passwordMessage = "";

        $activePage = "dashboard";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $formType = $_POST["formType"] ?? "";

            if ($formType === "stock") {
                $activePage = "fuel-stock";
                $stockFuelType = trim($_POST["stockFuelType"] ?? "");
                $stockQuantity = $_POST["stockQuantity"] ?? "";

                if (empty($stockFuelType)) {
                    $stockFuelTypeError = "Select fuel type";
                }
                if ($stockQuantity === "" || !is_numeric($stockQuantity) || floatval($stockQuantity) < 0) {
                    $stockQuantityError = "Enter valid quantity";
                }

                if ($stockFuelTypeError === "" && $stockQuantityError === "") {
                    if ($this->fuelStockModel->upsertQuantity($stockFuelType, floatval($stockQuantity))) {
                        $stockMessage = "Stock updated successfully!";
                    } else {
                        $stockMessage = "Internal Server Error";
                    }
                } else {
                    $stockMessage = "Fill fields and try again";
                }
            } elseif ($formType === "price") {
                $activePage = "update-prices";
                $priceFuelType = trim($_POST["priceFuelType"] ?? "");
                $newPrice = $_POST["newPrice"] ?? "";

                if (empty($priceFuelType)) {
                    $priceFuelTypeError = "Select fuel type";
                }
                if ($newPrice === "" || !is_numeric($newPrice) || floatval($newPrice) < 0) {
                    $newPriceError = "Enter valid price";
                }

                if ($priceFuelTypeError === "" && $newPriceError === "") {
                    if ($this->fuelStockModel->upsertPrice($priceFuelType, floatval($newPrice))) {
                        $priceMessage = "Fuel price updated successfully!";
                    } else {
                        $priceMessage = "Internal Server Error";
                    }
                } else {
                    $priceMessage = "Fill fields and try again";
                }
            } elseif ($formType === "purchase") {
                $activePage = "inventory";
                $purchaseFuelType = trim($_POST["purchaseFuelType"] ?? "");
                $purchaseQuantity = $_POST["purchaseQuantity"] ?? "";
                $purchaseCost = $_POST["purchaseCost"] ?? "";

                if (empty($purchaseFuelType)) {
                    $purchaseFuelTypeError = "Select fuel type";
                }
                if ($purchaseQuantity === "" || !is_numeric($purchaseQuantity) || floatval($purchaseQuantity) <= 0) {
                    $purchaseQuantityError = "Enter valid purchased quantity";
                }
                if ($purchaseCost === "" || !is_numeric($purchaseCost) || floatval($purchaseCost) < 0) {
                    $purchaseCostError = "Enter valid purchase cost";
                }

                if ($purchaseFuelTypeError === "" && $purchaseQuantityError === "" && $purchaseCostError === "") {
                    $safeQuantity = floatval($purchaseQuantity);
                    $safeCost = floatval($purchaseCost);
                    $today = date("Y-m-d");

                    if ($this->fuelPurchaseModel->create($email, $purchaseFuelType, $safeQuantity, $safeCost, $today)) {
                        $this->fuelStockModel->addQuantity($purchaseFuelType, $safeQuantity);
                        $purchaseMessage = "Purchase recorded and stock updated!";
                    } else {
                        $purchaseMessage = "Internal Server Error";
                    }
                } else {
                    $purchaseMessage = "Fill fields and try again";
                }
            } elseif ($formType === "settings") {
                $activePage = "settings";
                $currentPassword = $_POST["currentPassword"] ?? "";
                $newPassword = $_POST["newPassword"] ?? "";
                $confirmPassword = $_POST["confirmPassword"] ?? "";

                if (empty($currentPassword)) {
                    $currentPasswordError = "Enter current password";
                }
                if (empty($newPassword)) {
                    $newPasswordError = "Enter new password";
                } elseif (strlen($newPassword) < 8) {
                    $newPasswordError = "Password must be at least 8 characters";
                }
                if (empty($confirmPassword)) {
                    $confirmPasswordError = "Confirm your password";
                } elseif ($newPassword !== $confirmPassword) {
                    $confirmPasswordError = "Passwords do not match";
                }

                if ($currentPasswordError === "" && $newPasswordError === "" && $confirmPasswordError === "") {
                    $user = $this->managerModel->findByUsername($email);

                    if ($user) {
                        if (password_verify($currentPassword, $user["pass"])) {
                            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                            $updated = $this->managerModel->updatePassword($email, $hashedPassword);

                            if ($updated) {
                                $passwordMessage = "Password Updated Successfully";
                            } else {
                                $passwordMessage = "Internal Server Error";
                            }
                        } else {
                            $currentPasswordError = "Current password is incorrect";
                        }
                    } else {
                        $passwordMessage = "User not found";
                    }
                } else {
                    $passwordMessage = "Fill fields correctly and try again";
                }
            }
        }

        $stockRows = $this->fuelStockModel->getAll();
        $priceByFuel = [];
        $totalStock = 0;
        $totalStockValue = 0;

        foreach ($stockRows as $row) {
            $qty = floatval($row["quantity"]);
            $price = floatval($row["price"]);
            $totalStock += $qty;
            $totalStockValue += ($qty * $price);
            $priceByFuel[$row["fueltype"]] = $price;
        }
        $fuelTypesCount = count($stockRows);

        $allTickets = $this->ticketModel->getAllByDate();
        $salesRows = [];
        $todayDate = date("Y-m-d");
        $dailySalesCount = 0;
        $dailyRevenue = 0;
        $totalRevenue = 0;
        $soldByFuel = [];

        foreach ($allTickets as $row) {
            $qty = floatval($row["quantity"]);
            $storedTotal = floatval($row["total_amount"] ?? 0);
            $unitPrice = $priceByFuel[$row["fueltype"]] ?? 0;
            $saleAmount = $storedTotal > 0 ? $storedTotal : ($qty * $unitPrice);
            $row["amount"] = $saleAmount;
            $salesRows[] = $row;

            $totalRevenue += $saleAmount;
            $soldByFuel[$row["fueltype"]] = ($soldByFuel[$row["fueltype"]] ?? 0) + $qty;

            $saleDate = $row["created_at"] !== null ? substr($row["created_at"], 0, 10) : $row["tdate"];
            if ($saleDate === $todayDate) {
                $dailySalesCount++;
                $dailyRevenue += $saleAmount;
            }
        }

        $purchaseRows = $this->fuelPurchaseModel->getAll();

        $emergencyRows = $this->emergencyModel->getAll();

        require __DIR__ . "/../views/station-manager.php";
    }
}

<?php
require_once __DIR__ . "/../models/AccountModel.php";
require_once __DIR__ . "/../models/FuelStockModel.php";
require_once __DIR__ . "/../models/FuelPurchaseModel.php";
require_once __DIR__ . "/../models/TicketModel.php";

class StationManagerController
{
    private $accountModel;
    private $fuelStockModel;
    private $fuelPurchaseModel;
    private $ticketModel;

    public function __construct($conn)
    {
        $this->accountModel = new AccountModel($conn);
        $this->fuelStockModel = new FuelStockModel($conn);
        $this->fuelPurchaseModel = new FuelPurchaseModel($conn);
        $this->ticketModel = new TicketModel($conn);
    }

    public function index()
    {
        if (!isset($_SESSION["email"])) {
            header("Location: index.php?page=login");
            exit;
        }

        $email = $_SESSION["email"];

        setcookie("user_email", $email, time() + (86400 * 60), "/");
        $cookieEmail = $_COOKIE["user_email"] ?? $email;

        $this->fuelStockModel->ensureTable();
        $this->fuelPurchaseModel->ensureTable();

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

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $formType = $_POST["formType"] ?? "";

            if ($formType === "stock") {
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
                    $user = $this->accountModel->findByEmail($email);
                    if ($user) {
                        if (password_verify($currentPassword, $user["pass"])) {
                            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                            if ($this->accountModel->updatePassword($email, $hashedPassword)) {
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

        // Stock & Price data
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

        // Daily sales & revenue from tickets
        $allTickets = $this->ticketModel->getAll("tdate DESC, id DESC");
        $salesRows = [];
        $todayDate = date("Y-m-d");
        $dailySalesCount = 0;
        $dailyRevenue = 0;
        $totalRevenue = 0;

        foreach ($allTickets as $row) {
            $qty = floatval($row["quantity"]);
            $unitPrice = $priceByFuel[$row["fueltype"]] ?? 0;
            $saleAmount = $qty * $unitPrice;
            $row["amount"] = $saleAmount;
            $salesRows[] = $row;

            $totalRevenue += $saleAmount;
            if ($row["tdate"] === $todayDate) {
                $dailySalesCount++;
                $dailyRevenue += $saleAmount;
            }
        }

        // Purchase history
        $purchaseRows = $this->fuelPurchaseModel->getAll();

        require __DIR__ . "/../views/station-manager.php";
    }
}

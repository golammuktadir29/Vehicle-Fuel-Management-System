<?php
require_once __DIR__ . "/../models/AccountModel.php";
require_once __DIR__ . "/../models/ManagerModel.php";
require_once __DIR__ . "/../models/FuelStockModel.php";
require_once __DIR__ . "/../models/TicketModel.php";
require_once __DIR__ . "/../models/ComplaintModel.php";

class AdminController
{
    private $accountModel;
    private $managerModel;
    private $fuelStockModel;
    private $ticketModel;
    private $complaintModel;

    public function __construct($conn)
    {
        $this->accountModel = new AccountModel($conn);
        $this->managerModel = new ManagerModel($conn);
        $this->fuelStockModel = new FuelStockModel($conn);
        $this->ticketModel = new TicketModel($conn);
        $this->complaintModel = new ComplaintModel($conn);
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

        $this->managerModel->ensureTable();
        $this->fuelStockModel->ensureTable();

        $managerUsername = "";
        $managerPassword = "";
        $managerUsernameError = "";
        $managerPasswordError = "";
        $addManagerMessage = "";

        $fuelName = "";
        $fuelPrice = "";
        $fuelNameError = "";
        $fuelPriceError = "";
        $fuelTypeMessage = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $formType = $_POST["formType"] ?? "";

            if ($formType === "addManager") {
                $managerUsername = trim($_POST["managerUsername"] ?? "");
                $managerPassword = $_POST["managerPassword"] ?? "";

                if (empty($managerUsername)) {
                    $managerUsernameError = "Enter manager username";
                }
                if (empty($managerPassword)) {
                    $managerPasswordError = "Enter manager password";
                } elseif (strlen($managerPassword) < 6) {
                    $managerPasswordError = "Password must be at least 6 characters";
                }

                if ($managerUsernameError === "" && $managerPasswordError === "") {
                    if ($this->managerModel->existsByUsername($managerUsername)) {
                        $addManagerMessage = "Manager username already exists";
                    } else {
                        $hashedPassword = password_hash($managerPassword, PASSWORD_DEFAULT);
                        if ($this->managerModel->create($managerUsername, $hashedPassword)) {
                            $addManagerMessage = "Manager added successfully.";
                        } else {
                            $addManagerMessage = "Internal Server Error";
                        }
                    }
                } else {
                    $addManagerMessage = "Fill fields correctly and try again";
                }
            } elseif ($formType === "fuelType") {
                $fuelName = trim($_POST["fuelName"] ?? "");
                $fuelPrice = $_POST["fuelPrice"] ?? "";

                if (empty($fuelName)) {
                    $fuelNameError = "Enter fuel type";
                }
                if ($fuelPrice === "" || !is_numeric($fuelPrice) || floatval($fuelPrice) < 0) {
                    $fuelPriceError = "Enter valid price per liter";
                }

                if ($fuelNameError === "" && $fuelPriceError === "") {
                    if ($this->fuelStockModel->upsertPrice($fuelName, floatval($fuelPrice))) {
                        $fuelTypeMessage = "Fuel type saved successfully.";
                    } else {
                        $fuelTypeMessage = "Internal Server Error";
                    }
                } else {
                    $fuelTypeMessage = "Fill fields correctly and try again";
                }
            }
        }

        $accountCount = $this->accountModel->countAll();
        $managerCount = $this->managerModel->countAll();
        $totalUsersCount = $accountCount + $managerCount;

        $transactionsRows = $this->ticketModel->getAll("id DESC");
        $totalTransactionsCount = count($transactionsRows);

        $complaintsRows = $this->complaintModel->getAll();
        $totalComplaintsCount = count($complaintsRows);

        $fuelTypesRows = $this->fuelStockModel->getAll();

        require __DIR__ . "/../views/admin.php";
    }
}

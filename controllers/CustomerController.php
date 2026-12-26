<?php
require_once __DIR__ . "/../models/AccountModel.php";
require_once __DIR__ . "/../models/TicketModel.php";
require_once __DIR__ . "/../models/FuelStockModel.php";
require_once __DIR__ . "/../models/ComplaintModel.php";
require_once __DIR__ . "/../models/EmergencyTicketModel.php";

class CustomerController
{
    private $accountModel;
    private $ticketModel;
    private $fuelStockModel;
    private $complaintModel;
    private $emergencyModel;

    public function __construct($conn)
    {
        $this->accountModel = new AccountModel($conn);
        $this->ticketModel = new TicketModel($conn);
        $this->fuelStockModel = new FuelStockModel($conn);
        $this->complaintModel = new ComplaintModel($conn);
        $this->emergencyModel = new EmergencyTicketModel($conn);
    }

    public function index()
    {
        if (!isset($_SESSION["page"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["page"] !== "customer") {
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
        $this->ticketModel->ensurePaymentColumns();

        $activePage = "reserve";
        if (isset($_GET["tab"]) && $_GET["tab"] === "history") {
            $activePage = "history";
        }

        if (isset($_POST["cancelTicket"])) {
            $ticketId = (int)($_POST["ticketId"] ?? 0);
            if ($this->cancelReservation($ticketId, $email)) {
                header("Location: index.php?page=customer&tab=history");
                exit;
            }
            $activePage = "history";
        }

        $fueltype = "";
        $date = "";
        $time = "";
        $quantity = "";
        $station = "";
        $paymentMethod = "Cash";
        $cashGiven = "";
        $paymentNumber = "";

        $fueltypeError = "";
        $dateError = "";
        $timeError = "";
        $quantityError = "";
        $stationError = "";
        $paymentMethodError = "";
        $cashGivenError = "";
        $paymentNumberError = "";
        $ticketReservationmessage = "";

        $currentPassword = "";
        $newPassword = "";
        $confirmPassword = "";

        $currentPasswordError = "";
        $newPasswordError = "";
        $confirmPasswordError = "";
        $passwordMessage = "";

        $complaintType = "";
        $complaintDescription = "";

        $complaintTypeError = "";
        $complaintDescriptionError = "";
        $complaintMessage = "";

        $emergencyType = "";
        $emergencyLocation = "";
        $emergencyDescription = "";

        $emergencyTypeError = "";
        $emergencyLocationError = "";
        $emergencyDescriptionError = "";
        $emergencyMessage = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $formType = $_POST["formType"] ?? "";

            if ($formType === "reservation") {
                $activePage = "reserve";
                $fueltype = trim($_POST["fuelType"] ?? "");
                $date = trim($_POST["reservationDate"] ?? "");
                $time = trim($_POST["timeSlot"] ?? "");
                $quantity = trim($_POST["quantity"] ?? "");
                $station = trim($_POST["pumpStation"] ?? "");
                $paymentMethod = trim($_POST["paymentMethod"] ?? "");
                $cashGiven = trim($_POST["cashGiven"] ?? "");
                $paymentNumber = trim($_POST["paymentNumber"] ?? "");

                $fuelRow = $this->fuelStockModel->getByFuelType($fueltype);
                $unitPrice = 0;
                if ($fuelRow) {
                    $unitPrice = floatval($fuelRow["price"]);
                }
                $qtyInt = (int)$quantity;
                $totalAmount = round($unitPrice * $qtyInt, 2);
                $cashGivenValue = null;
                $changeAmountValue = null;
                $paymentNumberValue = null;

                if (empty($fueltype)) {
                    $fueltypeError = "Enter fuel type";
                } elseif (!$fuelRow) {
                    $fueltypeError = "Selected fuel type is unavailable";
                }
                if (empty($date)) {
                    $dateError = "Enter Date";
                }
                if (empty($time)) {
                    $timeError = "Enter Time";
                }
                if (empty($quantity) || !is_numeric($quantity) || $qtyInt < 1) {
                    $quantityError = "Enter Quantity";
                } elseif ($fuelRow && $qtyInt > floatval($fuelRow["quantity"])) {
                    $quantityError = "Only " . number_format(floatval($fuelRow["quantity"]), 2) . " liters available";
                }
                if (empty($station)) {
                    $stationError = "Enter Station";
                }
                if ($paymentMethod !== "Cash" && $paymentMethod !== "bKash" && $paymentMethod !== "Nagad") {
                    $paymentMethodError = "Select a valid payment method";
                } elseif ($paymentMethod === "Cash") {
                    if ($cashGiven === "" || !is_numeric($cashGiven) || floatval($cashGiven) < 0) {
                        $cashGivenError = "Enter cash amount given";
                    } elseif ($totalAmount > 0 && floatval($cashGiven) < $totalAmount) {
                        $cashGivenError = "Cash given must be at least " . number_format($totalAmount, 2) . " BDT";
                    } else {
                        $cashGivenValue = floatval($cashGiven);
                        $changeAmountValue = $cashGivenValue - $totalAmount;
                    }
                } else {
                    if (empty($paymentNumber)) {
                        $paymentNumberError = "Enter the " . $paymentMethod . " number payment was sent from";
                    } elseif (strlen($paymentNumber) !== 11 || !ctype_digit($paymentNumber) || substr($paymentNumber, 0, 3) < "013" || substr($paymentNumber, 0, 3) > "019") {
                        $paymentNumberError = "Enter a valid 11-digit mobile number (e.g. 017XXXXXXXX)";
                    } else {
                        $paymentNumberValue = $paymentNumber;
                    }
                }

                if (
                    $fueltypeError === "" &&
                    $dateError === "" &&
                    $quantityError === "" &&
                    $timeError === "" &&
                    $stationError === "" &&
                    $paymentMethodError === "" &&
                    $cashGivenError === "" &&
                    $paymentNumberError === ""
                ) {
                    if (
                        $this->createReservation(
                            $email,
                            $fueltype,
                            $qtyInt,
                            $station,
                            $date,
                            $time,
                            $unitPrice,
                            $totalAmount,
                            $paymentMethod,
                            $cashGivenValue,
                            $changeAmountValue,
                            $paymentNumberValue
                        )
                    ) {
                        if ($paymentMethod === "Cash") {
                            $ticketReservationmessage = "Ticket Created! Total: " . number_format($totalAmount, 2)
                                . " BDT | Cash Given: " . number_format($cashGivenValue, 2)
                                . " BDT | Change: " . number_format($changeAmountValue, 2) . " BDT";
                        } else {
                            $ticketReservationmessage = "Ticket Created! Total: " . number_format($totalAmount, 2)
                                . " BDT | Paid via " . $paymentMethod . " from " . $paymentNumberValue;
                        }
                        $fueltype = "";
                        $date = "";
                        $time = "";
                        $quantity = "";
                        $station = "";
                        $paymentMethod = "Cash";
                        $cashGiven = "";
                        $paymentNumber = "";
                    } else {
                        $ticketReservationmessage = "Internal Server Error";
                    }
                } else {
                    $ticketReservationmessage = "Fill fields correctly and try again";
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
            } elseif ($formType === "complaint") {
                $activePage = "complaints";
                $complaintType = trim($_POST["complaintType"] ?? "");
                $complaintDescription = trim($_POST["complaintDescription"] ?? "");

                if (empty($complaintType)) {
                    $complaintTypeError = "Select complaint type";
                }
                if (empty($complaintDescription)) {
                    $complaintDescriptionError = "Enter complaint description";
                }

                if ($complaintTypeError === "" && $complaintDescriptionError === "") {
                    if ($this->complaintModel->create($email, $complaintType, $complaintDescription)) {
                        $complaintMessage = "Complaint Submitted Successfully";
                    } else {
                        $complaintMessage = "Internal Server Error";
                    }
                } else {
                    $complaintMessage = "Fill fields and try again";
                }
            } elseif ($formType === "emergency") {
                $activePage = "emergency";
                $emergencyType = trim($_POST["emergencyType"] ?? "");
                $emergencyLocation = trim($_POST["emergencyLocation"] ?? "");
                $emergencyDescription = trim($_POST["emergencyDescription"] ?? "");

                if (empty($emergencyType)) {
                    $emergencyTypeError = "Select emergency type";
                }
                if (empty($emergencyLocation)) {
                    $emergencyLocationError = "Enter your location";
                }
                if (empty($emergencyDescription)) {
                    $emergencyDescriptionError = "Enter emergency description";
                }

                if ($emergencyTypeError === "" && $emergencyLocationError === "" && $emergencyDescriptionError === "") {
                    if ($this->emergencyModel->create($email, $emergencyType, $emergencyLocation, $emergencyDescription)) {
                        $emergencyMessage = "Emergency Ticket Created Successfully";
                    } else {
                        $emergencyMessage = "Internal Server Error";
                    }
                } else {
                    $emergencyMessage = "Fill fields and try again";
                }
            }
        }

        $fuelStockRows = $this->fuelStockModel->getAll();
        $historyRows = $this->ticketModel->getByEmail($email);
        $emergencyRows = $this->emergencyModel->getByEmail($email);
        $emergencyCount = count($emergencyRows);

        require __DIR__ . "/../views/customer.php";
    }

    private function createReservation(
        $email,
        $fuelType,
        $quantity,
        $station,
        $date,
        $time,
        $unitPrice,
        $totalAmount,
        $paymentMethod,
        $cashGiven,
        $changeAmount,
        $paymentNumber
    ) {
        $ticketId = $this->ticketModel->create(
            $email,
            $fuelType,
            $quantity,
            $station,
            $date,
            $time,
            $unitPrice,
            $totalAmount,
            $paymentMethod,
            $cashGiven,
            $changeAmount,
            $paymentNumber
        );
        if (!$ticketId) {
            return false;
        }

        if (!$this->fuelStockModel->removeQuantity($fuelType, $quantity)) {
            $this->ticketModel->deleteByIdAndEmail($ticketId, $email);
            return false;
        }
        return true;
    }

    private function cancelReservation($ticketId, $email)
    {
        $ticket = $this->ticketModel->findByIdAndEmail($ticketId, $email);
        if (!$ticket) {
            return false;
        }
        if (!$this->ticketModel->deleteByIdAndEmail($ticketId, $email)) {
            return false;
        }

        if ($ticket["created_at"] !== null && $ticket["tdate"] >= date("Y-m-d")) {
            $this->fuelStockModel->addQuantity($ticket["fueltype"], floatval($ticket["quantity"]));
        }
        return true;
    }
}

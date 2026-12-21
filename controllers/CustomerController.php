<?php
require_once __DIR__ . "/../models/AccountModel.php";
require_once __DIR__ . "/../models/TicketModel.php";
require_once __DIR__ . "/../models/ComplaintModel.php";
require_once __DIR__ . "/../models/EmergencyTicketModel.php";

class CustomerController
{
    private $accountModel;
    private $ticketModel;
    private $complaintModel;
    private $emergencyModel;

    public function __construct($conn)
    {
        $this->accountModel = new AccountModel($conn);
        $this->ticketModel = new TicketModel($conn);
        $this->complaintModel = new ComplaintModel($conn);
        $this->emergencyModel = new EmergencyTicketModel($conn);
    }

    public function index()
    {
        if (!isset($_SESSION["email"])) {
            header("Location: index.php?page=login");
            exit;
        }

        $email = $_SESSION["email"];

        // Cancel reservation ticket
        if (isset($_POST["cancelTicket"])) {
            $ticketId = (int)($_POST["ticketId"] ?? 0);
            if ($this->ticketModel->deleteByIdAndEmail($ticketId, $email)) {
                header("Location: index.php?page=customer");
                exit;
            }
        }

        // Reservation variables
        $fueltype = "";
        $date = "";
        $time = "";
        $quantity = "";
        $station = "";

        $fueltypeError = "";
        $dateError = "";
        $timeError = "";
        $quantityError = "";
        $stationError = "";
        $ticketReservationmessage = "";

        // Settings variables
        $currentPassword = "";
        $newPassword = "";
        $confirmPassword = "";

        $currentPasswordError = "";
        $newPasswordError = "";
        $confirmPasswordError = "";
        $passwordMessage = "";

        // Complaint variables
        $complaintType = "";
        $complaintDescription = "";

        $complaintTypeError = "";
        $complaintDescriptionError = "";
        $complaintMessage = "";

        // Emergency variables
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
                $fueltype = trim($_POST["fuelType"] ?? "");
                $date = trim($_POST["reservationDate"] ?? "");
                $time = trim($_POST["timeSlot"] ?? "");
                $quantity = trim($_POST["quantity"] ?? "");
                $station = trim($_POST["pumpStation"] ?? "");

                if (empty($fueltype)) {
                    $fueltypeError = "Enter fuel type";
                }
                if (empty($date)) {
                    $dateError = "Enter Date";
                }
                if (empty($time)) {
                    $timeError = "Enter Time";
                }
                if (empty($quantity) || !is_numeric($quantity) || (int)$quantity < 1) {
                    $quantityError = "Enter Quantity";
                }
                if (empty($station)) {
                    $stationError = "Enter Station";
                }

                if ($fueltypeError === "" && $dateError === "" && $quantityError === "" && $timeError === "" && $stationError === "") {
                    if ($this->ticketModel->create($email, $fueltype, (int)$quantity, $station, $date, $time)) {
                        $ticketReservationmessage = "Ticket Created";
                    } else {
                        $ticketReservationmessage = "Internal Server Error";
                    }
                } else {
                    $ticketReservationmessage = "Fill fields and try again";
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
            } elseif ($formType === "complaint") {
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

        $historyRows = $this->ticketModel->getByEmail($email);
        $emergencyRows = $this->emergencyModel->getByEmail($email);
        $emergencyCount = count($emergencyRows);

        require __DIR__ . "/../views/customer.php";
    }
}

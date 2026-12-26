<?php
require_once __DIR__ . "/../models/AccountModel.php";
require_once __DIR__ . "/../models/ManagerModel.php";

class AuthController
{
    private $accountModel;
    private $managerModel;

    public function __construct($conn)
    {
        $this->accountModel = new AccountModel($conn);
        $this->managerModel = new ManagerModel($conn);
        $this->accountModel->ensureDefaultAdmin();
        $this->managerModel->ensureTable();
        $this->managerModel->ensureDefaultManager();
    }

    public function login()
    {
        if (isset($_SESSION["page"])) {
            header("Location: index.php?page=" . $_SESSION["page"]);
            exit;
        }

        $error = "";

        if (isset($_SESSION["error"])) {
            $error = $_SESSION["error"];
            unset($_SESSION["error"]);
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $email = "";
            $password = "";

            if (isset($_POST["email"])) {
                $email = trim($_POST["email"]);
            }
            if (isset($_POST["password"])) {
                $password = $_POST["password"];
            }

            if (empty($email)) {
                $_SESSION["error"] = "Enter Email or Manager Username";
                header("Location: index.php?page=login");
                exit;
            }

            if (empty($password)) {
                $_SESSION["error"] = "Enter Password";
                header("Location: index.php?page=login");
                exit;
            }

            $user = $this->accountModel->findByEmail($email);

            if ($user && password_verify($password, $user["pass"])) {
                $_SESSION["email"] = $user["email"];
                setcookie("username", $user["email"], time() + (86400 * 7));

                if ($user["email"] === "admin@vfms.com") {
                    $_SESSION["page"] = "admin";
                } else {
                    $_SESSION["page"] = "customer";
                }

                header("Location: index.php?page=" . $_SESSION["page"]);
                exit;
            }

            $manager = $this->managerModel->findByUsername($email);

            if ($manager && password_verify($password, $manager["pass"])) {
                $_SESSION["email"] = $manager["username"];
                setcookie("username", $manager["username"], time() + (86400 * 7));
                $_SESSION["page"] = "station-manager";
                header("Location: index.php?page=station-manager");
                exit;
            }

            $_SESSION["error"] = "Invalid Credentials";
            header("Location: index.php?page=login");
            exit;
        }

        require __DIR__ . "/../views/login.php";
    }

    public function signup()
    {
        $message = "";

        $fullName = "";
        $email = "";
        $phoneNumber = "";
        $vehicleType = "";
        $vehicleRegistrationNumber = "";
        $password = "";
        $confirmPassword = "";

        $fullNameError = "";
        $emailError = "";
        $phoneNumberError = "";
        $vehicleTypeError = "";
        $vehicleRegistrationNumberError = "";
        $passwordError = "";
        $confirmPasswordError = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (isset($_POST["fullName"])) {
                $fullName = trim($_POST["fullName"]);
            }
            if (isset($_POST["email"])) {
                $email = trim($_POST["email"]);
            }
            if (isset($_POST["phoneNumber"])) {
                $phoneNumber = trim($_POST["phoneNumber"]);
            }
            if (isset($_POST["vehicleType"])) {
                $vehicleType = trim($_POST["vehicleType"]);
            }
            if (isset($_POST["vehicleRegistrationNumber"])) {
                $vehicleRegistrationNumber = trim($_POST["vehicleRegistrationNumber"]);
            }
            if (isset($_POST["password"])) {
                $password = $_POST["password"];
            }
            if (isset($_POST["confirmPassword"])) {
                $confirmPassword = $_POST["confirmPassword"];
            }

            if (empty($fullName)) {
                $fullNameError = "Enter your Name";
            }
            if (empty($email)) {
                $emailError = "Enter Your Email";
            }
            if (empty($phoneNumber)) {
                $phoneNumberError = "Enter Your Phone Number";
            }
            if (empty($vehicleType)) {
                $vehicleTypeError = "Enter Your Vehicle Type";
            }
            if (empty($vehicleRegistrationNumber)) {
                $vehicleRegistrationNumberError = "Enter Your Vehicle Registration Number";
            }
            if (empty($password)) {
                $passwordError = "Enter Your Password";
            }
            if (empty($confirmPassword)) {
                $confirmPasswordError = "Enter Your Confirm Password";
            }

            if (
                $fullNameError === "" &&
                $emailError === "" &&
                $phoneNumberError === "" &&
                $vehicleTypeError === "" &&
                $vehicleRegistrationNumberError === "" &&
                $passwordError === "" &&
                $confirmPasswordError === ""
            ) {
                if ($this->accountModel->existsByEmail($email)) {
                    $message = "User Already Exists, Please Log in to Continue";
                } elseif ($password !== $confirmPassword) {
                    $message = "Password and Confirm Password Must Be Same";
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    if (
                        $this->accountModel->create(
                            $fullName,
                            $email,
                            $phoneNumber,
                            $vehicleType,
                            $vehicleRegistrationNumber,
                            $hashedPassword
                        )
                    ) {
                        $message = "Registration Successful";
                    } else {
                        $message = "Registration Failed";
                    }
                }
            }
        }

        require __DIR__ . "/../views/signup.php";
    }

    public function logout($redirectUrl = "index.php?page=login")
    {
        session_unset();
        session_destroy();
        header("Location: " . $redirectUrl);
        exit;
    }
}

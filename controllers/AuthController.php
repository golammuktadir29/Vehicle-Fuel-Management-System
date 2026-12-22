<?php
require_once __DIR__ . "/../models/AccountModel.php";

class AuthController
{
    private $accountModel;

    public function __construct($conn)
    {
        $this->accountModel = new AccountModel($conn);
    }

    public function login()
    {
        $email = "";
        $password = "";
        $error = "";

        if (isset($_SESSION["error"])) {
            $error = $_SESSION["error"];
            unset($_SESSION["error"]);
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";

            if (empty($email)) {
                $_SESSION["error"] = "Enter Email";
                header("Location: index.php?page=login");
                exit;
            } elseif (empty($password)) {
                $_SESSION["error"] = "Enter Password";
                header("Location: index.php?page=login");
                exit;
            } else {
                $user = $this->accountModel->findByEmail($email);

                if ($user && password_verify($password, $user["pass"])) {
                    $_SESSION["email"] = $user["email"];
                    header("Location: index.php?page=customer");
                    exit;
                } else {
                    $_SESSION["error"] = "Invalid Email or Password";
                    header("Location: index.php?page=login");
                    exit;
                }
            }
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
            $fullName = trim($_POST["fullName"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $phoneNumber = trim($_POST["phoneNumber"] ?? "");
            $vehicleType = trim($_POST["vehicleType"] ?? "");
            $vehicleRegistrationNumber = trim($_POST["vehicleRegistrationNumber"] ?? "");
            $password = $_POST["password"] ?? "";
            $confirmPassword = $_POST["confirmPassword"] ?? "";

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

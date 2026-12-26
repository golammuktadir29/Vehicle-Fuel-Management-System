<?php
session_start();

require_once __DIR__ . "/models/db.php";
require_once __DIR__ . "/controllers/AuthController.php";
require_once __DIR__ . "/controllers/CustomerController.php";
require_once __DIR__ . "/controllers/AdminController.php";
require_once __DIR__ . "/controllers/StationManagerController.php";

if (isset($_SESSION["page"])) {
    $defaultPage = $_SESSION["page"];
} else {
    $defaultPage = "login";
}

if (isset($_GET["page"])) {
    $page = $_GET["page"];
} else {
    $page = $defaultPage;
}

switch ($page) {
    case "login":
        $controller = new AuthController($conn);
        $controller->login();
        break;

    case "signup":
        $controller = new AuthController($conn);
        $controller->signup();
        break;

    case "logout":
        $controller = new AuthController($conn);
        $controller->logout();
        break;

    case "customer":
        $controller = new CustomerController($conn);
        $controller->index();
        break;

    case "admin":
        $controller = new AdminController($conn);
        $controller->index();
        break;

    case "station-manager":
        $controller = new StationManagerController($conn);
        $controller->index();
        break;

    default:
        header("Location: index.php?page=" . $defaultPage);
        exit;
}

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../models/db.php";
require_once __DIR__ . "/AuthController.php";

$controller = new AuthController($conn);
$controller->logout("../index.php?page=login");

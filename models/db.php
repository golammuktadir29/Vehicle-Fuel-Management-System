<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "un1";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection Failed");
}

mysqli_set_charset($conn, "utf8mb4");

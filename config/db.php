<?php
$host = "localhost";
$user = "root";
$pass = "#Whcf@2003";
$db   = "finance_manager";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed");
}
?>

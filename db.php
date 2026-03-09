<?php
$servername = "sql107.infinityfree.com";
$username   = "if0_41346124";
$password   = "t7hSn6jU1A";
$dbname     = "if0_41346124_car_service";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
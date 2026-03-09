<?php
session_start();
if(!isset($_SESSION['admin'])) die("Access denied");

include "../db.php";

$id = $_GET['id'];

$conn->query("UPDATE appointments SET status='cancelled' WHERE id='$id'");

header("Location: dashboard.php");
exit();
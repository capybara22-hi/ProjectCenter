<?php
$host = "localhost";
$user = "root";
$pass = "baomat2312";
$db   = "cnw";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

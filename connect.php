<?php
$conn = new mysqli("localhost", "root", "", "sneaker_store_db");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>

<?php
$conn = new mysqli("localhost", "root", "", "dku_lost_found");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
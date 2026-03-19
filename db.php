<?php
$conn = new mysqli("localhost", "root", "20061012", "online_exam");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<?php
$conn = new mysqli("localhost", "root", "", "crud_operations");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>
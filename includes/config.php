<?php
// SOFSEC2 Lab 02: Vulnerable Login Portal
// WARNING: This project is intentionally insecure for classroom simulation only.
// Do NOT deploy this on a public production server.

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'sofsec2_lab02';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

session_start();
?>

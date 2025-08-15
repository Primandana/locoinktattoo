<?php
// Database connection settings
$host = "localhost";
$user = "root"; // change if needed
$pass = "";     // change if needed
$db   = "locoink";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

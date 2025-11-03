<?php
$servername = "localhost";
$username = "root";
$password = "";
$db_name = "db_pw_2311500173";

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Jangan echo apa-apa di sini (biar gak ganggu tampilan)
?>

<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_user"; // Ganti dengan nama DB-mu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
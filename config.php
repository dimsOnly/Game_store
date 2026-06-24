<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_marketplace_game";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Waduh, koneksi gagal: " . mysqli_connect_error());
}
?>
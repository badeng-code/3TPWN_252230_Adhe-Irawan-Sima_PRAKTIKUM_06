<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "dbpraktikum6";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
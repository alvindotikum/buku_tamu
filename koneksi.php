<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_buku_tamu";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    http_response_code(500);
    exit("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
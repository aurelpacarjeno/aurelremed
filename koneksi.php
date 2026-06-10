<?php
$host = "localhost:3306"; // Menambahkan port default MAMP
$user = "root";
$pass = "root";           // Password default MAMP adalah 'root'
$db   = "lab_inventaris";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($host, $user, $pass, $db);
} catch (Exception $e) {
    die("Koneksi ke MAMP gagal: " . $e->getMessage());
}
?>
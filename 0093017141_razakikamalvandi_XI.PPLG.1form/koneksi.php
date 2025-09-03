<?php
$host = "localhost";
$user = "root";
$pass = "razaki??_170309";  
$db   = "db_siswa";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>

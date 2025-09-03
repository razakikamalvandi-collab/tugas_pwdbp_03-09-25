<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM siswa WHERE id = $id";

    if ($koneksi->query($query)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='tampil_data.php';</script>";
    } else {
        echo "Error: " . $koneksi->error;
    }
} else {
    echo "ID tidak ditemukan!";
}
?>

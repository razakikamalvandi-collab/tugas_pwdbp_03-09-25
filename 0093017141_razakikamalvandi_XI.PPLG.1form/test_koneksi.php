<?php
include "koneksi.php";

if ($koneksi) {
    echo "<h3 style='color:green;'>✅ Koneksi ke database berhasil!</h3>";
} else {
    echo "<h3 style='color:red;'>❌ Koneksi gagal!</h3>";
}
?>

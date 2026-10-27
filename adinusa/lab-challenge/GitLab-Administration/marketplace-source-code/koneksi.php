<?php
$koneksi = new mysqli('mysql-db', 'marketuser', 'marketpass', 'marketplace');

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}
?>

<?php
// config/koneksi.php
if (session_status() === PHP_SESSION_NONE) {
    session_name("PRESENSI_SDN4_PEMECUTAN");
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "db_presensi_siswa");
if(!$conn){ die("Koneksi gagal: " . mysqli_connect_error()); }
?>
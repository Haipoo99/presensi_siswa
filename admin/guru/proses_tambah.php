<?php
session_name("PRESENSI_SDN4_PEMECUTAN");
session_start();
include '../../config/koneksi.php';

// Ambil input dan bersihkan
$nip = mysqli_real_escape_string($conn, trim($_POST['nip']));
$nama_guru = mysqli_real_escape_string($conn, trim($_POST['nama_guru']));

// 1. CEK DULU DI PHP
$cek = mysqli_query($conn, "SELECT id_guru FROM guru WHERE nip='$nip'");

if(mysqli_num_rows($cek) > 0){
    // Kalau sudah ada, lempar balik ke form dengan pesan cantik (BUKAN Fatal Error)
    $_SESSION['gagal'] = "Gagal! NIP $nip sudah terdaftar di sistem.";
    header("Location: tambah.php");
    exit();
}

// 2. KALAU LOLOS, BARU INSERT
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

mysqli_query($conn, "INSERT INTO pengguna(username, password, role) VALUES('$username', '$password', 'guru')");
$id_pengguna = mysqli_insert_id($conn);

$query = "INSERT INTO guru(id_pengguna, nama_guru, nip, jenis_kelamin, alamat, no_hp, email) 
          VALUES('$id_pengguna', '$nama_guru', '$nip', '".$_POST['jenis_kelamin']."', '".$_POST['alamat']."', '".$_POST['no_hp']."', '".$_POST['email']."')";

if(mysqli_query($conn, $query)){
    $_SESSION['sukses'] = "Data guru berhasil ditambahkan.";
    header("Location: index.php");
} else {
    // Jika ada error lain, tetap aman (muncul pesan error bukan layar putih)
    $_SESSION['gagal'] = "Gagal menyimpan ke database: " . mysqli_error($conn);
    header("Location: tambah.php");
}
exit();
?>
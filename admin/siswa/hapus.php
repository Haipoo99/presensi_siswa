<?php
session_name("PRESENSI_SDN4_PEMECUTAN");
session_start();

if(!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] != 'admin'){
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/koneksi.php';

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    $get_siswa = mysqli_query($conn, "SELECT nama_siswa FROM siswa WHERE id_siswa='$id'");
    $s = mysqli_fetch_array($get_siswa);

    if($s){
        $nama_siswa = $s['nama_siswa'];

        mysqli_query($conn, "DELETE FROM evaluasi_aktivitas WHERE id_siswa='$id'");
        mysqli_query($conn, "DELETE FROM presensi WHERE id_siswa='$id'");

        $query_hapus = mysqli_query($conn, "DELETE FROM siswa WHERE id_siswa='$id'");

        if($query_hapus){
            $_SESSION['sukses'] = "Seluruh data profil beserta riwayat kehadiran atas nama " . $nama_siswa . " telah berhasil dihapus dari sistem.";
        } else {
            $_SESSION['gagal'] = "Gagal menghapus data siswa dari database.";
        }
    } else {
        $_SESSION['gagal'] = "Data peserta didik tidak ditemukan.";
    }
}

header("Location: index.php");
exit();
?>
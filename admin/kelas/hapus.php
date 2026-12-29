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

    // Cek apakah kelas ini masih dipakai oleh siswa atau jadwal mengajar
    $cek_siswa = mysqli_query($conn, "SELECT id_siswa FROM siswa WHERE id_kelas='$id'");
    $cek_jadwal = mysqli_query($conn, "SELECT id_jadwal FROM jadwal_mengajar WHERE id_kelas='$id'");

    if(mysqli_num_rows($cek_siswa) > 0 || mysqli_num_rows($cek_jadwal) > 0){
        $_SESSION['gagal'] = "Kelas tidak bisa dihapus karena masih digunakan oleh data siswa atau memiliki jadwal mengajar!";
    } else {
        $query = mysqli_query($conn, "DELETE FROM kelas WHERE id_kelas='$id'");
        
        if($query){
            $_SESSION['sukses'] = "Data ruangan kelas telah berhasil dihapus dari sistem.";
        } else {
            $_SESSION['gagal'] = "Gagal menghapus kelas dari database.";
        }
    }
}
header("Location: index.php");
exit();
?>
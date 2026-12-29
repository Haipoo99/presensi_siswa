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

    $query = mysqli_query($conn, "DELETE FROM jadwal_mengajar WHERE id_jadwal='$id'");
    
    if($query){
        $_SESSION['sukses'] = "Data jadwal berhasil dihapus dari sistem.";
    } else {
        $_SESSION['gagal'] = "Gagal menghapus data jadwal.";
    }
}

header("Location: index.php");
exit();
?>
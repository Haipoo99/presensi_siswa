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
    
    try {
        $hapus = mysqli_query($conn, "DELETE FROM mata_pelajaran WHERE id_mapel='$id'");
        
        if($hapus){
            $_SESSION['sukses'] = "Data mata pelajaran berhasil dihapus dari sistem.";
        } else {
            $_SESSION['gagal'] = "Gagal menghapus data mata pelajaran.";
        }
    } catch (mysqli_sql_exception $e) {
        if (strpos($e->getMessage(), 'foreign key constraint fails') !== false) {
            $_SESSION['gagal'] = "Akses Ditolak! Mapel ini tidak bisa dihapus karena masih terhubung dengan data Jadwal, Presensi, atau Evaluasi Siswa.";
        } else {
            $_SESSION['gagal'] = "Terjadi kesalahan sistem: Gagal menghapus data.";
        }
    }
}

header("Location: index.php");
exit();
?>
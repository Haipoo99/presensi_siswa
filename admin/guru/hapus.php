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

    // 1. Ambil id_pengguna DULU
    $get_guru = mysqli_query($conn, "SELECT id_pengguna FROM guru WHERE id_guru='$id'");
    $data = mysqli_fetch_array($get_guru);

    if($data) {
        $id_pengguna = $data['id_pengguna'];

        // Mulai Transaksi (Biarkan database menunggu sampai semua perintah selesai)
        mysqli_begin_transaction($conn);

        try {
            // Hapus data turunan (presensi, jadwal, dll)
            mysqli_query($conn, "DELETE FROM presensi WHERE id_guru='$id'");
            mysqli_query($conn, "DELETE FROM evaluasi_aktivitas WHERE id_guru='$id'");
            mysqli_query($conn, "DELETE FROM jadwal_mengajar WHERE id_guru='$id'");
            
            // Hapus guru
            mysqli_query($conn, "DELETE FROM guru WHERE id_guru='$id'");
            
            // Hapus pengguna (Paling terakhir agar id_pengguna tidak hilang duluan)
            mysqli_query($conn, "DELETE FROM pengguna WHERE id_pengguna='$id_pengguna'");

            // Jika semua berhasil, simpan perubahan
            mysqli_commit($conn);
            $_SESSION['sukses'] = "Data guru dan akun terkait berhasil dihapus.";
        } catch (Exception $e) {
            // Jika ada error, batalkan semua (rollback)
            mysqli_rollback($conn);
            $_SESSION['gagal'] = "Gagal menghapus data: " . $e->getMessage();
        }
    } else {
        $_SESSION['gagal'] = "Data guru tidak ditemukan.";
    }
}
header("Location: index.php");
exit();
?>
<?php
session_name("PRESENSI_SDN4_PEMECUTAN");
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn,
    "SELECT p.*, g.id_guru 
     FROM pengguna p 
     LEFT JOIN guru g ON p.id_pengguna = g.id_pengguna 
     WHERE p.username='$username' 
     AND p.password='$password'"
);

$data = mysqli_fetch_array($query);

if(mysqli_num_rows($query) > 0){
    session_unset(); 
    session_regenerate_id(true);

    if($data['role'] == 'admin'){
        $_SESSION['admin_username'] = $data['username'];
        $_SESSION['admin_role'] = 'admin';
        
        $pesan = "<div class='text-center'><img src='../assets/selamat-datang.jpeg' style='width: 100%; max-height: 160px; object-fit: cover; border-radius: 12px; margin-bottom: 15px; border: 2px solid #3b82f6;'><br><b>Selamat Datang, Petugas TU!</b><br><span style='font-size: 14px; color: #94a3b8;'>Pusat Kendali Manajemen Sekolah siap digunakan.</span></div>";
        $target = "../admin/dashboard.php";

    } elseif($data['role'] == 'guru'){
        $_SESSION['guru_username'] = $data['username'];
        $_SESSION['guru_role'] = 'guru';
        $_SESSION['id_guru'] = $data['id_guru'];

        $cek_wali = mysqli_query($conn, "SELECT j.id_kelas 
                                         FROM jadwal_mengajar j 
                                         JOIN mata_pelajaran m ON j.id_mapel = m.id_mapel 
                                         WHERE j.id_guru = '".$data['id_guru']."' 
                                         AND m.nama_mapel LIKE '%Paket Guru Wali%' 
                                         LIMIT 1");

        if(mysqli_num_rows($cek_wali) > 0) {
            $_SESSION['id_kelas_wali'] = mysqli_fetch_array($cek_wali)['id_kelas'];
        } else {
            $_SESSION['id_kelas_wali'] = null;
        }

        $pesan = "<div class='text-center'><img src='../assets/selamat-datang.jpeg' style='width: 100%; max-height: 160px; object-fit: cover; border-radius: 12px; margin-bottom: 15px; border: 2px solid #3b82f6;'><br><b>Selamat Datang, " . htmlspecialchars($data['username']) . "!</b><br><span style='font-size: 14px; color: #94a3b8;'>Silakan kelola presensi siswa hari ini.</span></div>";
        $target = "../guru/dashboard.php";
    }

    // SIMPAN PESAN KE LOCALSTORAGE VIA JS, LALU REDIRECT KE DASHBOARD
    echo "<script>
        localStorage.setItem('notif_login', " . json_encode($pesan) . ");
        window.location.href = '$target';
    </script>";
    exit();

} else {
    $_SESSION['gagal'] = "Username atau Password salah!";
    $_SESSION['username_terakhir'] = $_POST['username'];
    header("Location: login.php");
    exit();
}
?>
<?php
session_name("PRESENSI_SDN4_PEMECUTAN");
session_start();

if(!isset($_SESSION['guru_role']) || $_SESSION['guru_role'] != 'guru'){
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id_jadwal = mysqli_real_escape_string($conn, $_POST['id_jadwal']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    
    $jadwal = mysqli_query($conn, "SELECT * FROM jadwal_mengajar WHERE id_jadwal='$id_jadwal'");
    $j = mysqli_fetch_array($jadwal);
    
    if($j){
        $id_guru = $j['id_guru'];
        $id_mapel = isset($_POST['id_mapel']) ? mysqli_real_escape_string($conn, $_POST['id_mapel']) : $j['id_mapel'];
        
        $mapel_global = isset($_POST['mapel_sesi_global']) ? trim($_POST['mapel_sesi_global']) : '';
        $sukses_simpan = true;

        foreach($_POST['id_siswa'] as $current_id_siswa){
            $status = $_POST['status_hadir'][$current_id_siswa] ?? 'Hadir';
            $sikap = $_POST['sikap'][$current_id_siswa] ?? 'Baik';
            $raw_keterangan = trim($_POST['keterangan'][$current_id_siswa] ?? '');

            if (!empty($mapel_global)) {
                $final_keterangan = empty($raw_keterangan) ? "[$mapel_global] -" : "[$mapel_global] " . $raw_keterangan;
            } else {
                $final_keterangan = empty($raw_keterangan) ? "-" : $raw_keterangan;
            }

            $current_keterangan = mysqli_real_escape_string($conn, $final_keterangan);
            $current_sikap = mysqli_real_escape_string($conn, $sikap);

            // MENGGUNAKAN ON DUPLICATE KEY UPDATE BERBASIS SESI JADWAL
            $q_presensi = mysqli_query($conn, "
                INSERT INTO presensi(id_siswa, id_guru, id_mapel, id_jadwal, tanggal, status_hadir) 
                VALUES('$current_id_siswa', '$id_guru', '$id_mapel', '$id_jadwal', '$tanggal', '$status')
                ON DUPLICATE KEY UPDATE status_hadir = '$status', id_mapel = '$id_mapel', id_guru = '$id_guru'
            ");

            $q_evaluasi = mysqli_query($conn, "
                INSERT INTO evaluasi_aktivitas(id_siswa, id_guru, id_mapel, id_jadwal, tanggal, keterangan, sikap) 
                VALUES('$current_id_siswa', '$id_guru', '$id_mapel', '$id_jadwal', '$tanggal', '$current_keterangan', '$current_sikap')
                ON DUPLICATE KEY UPDATE keterangan = '$current_keterangan', sikap = '$current_sikap', id_mapel = '$id_mapel', id_guru = '$id_guru'
            ");

            if(!$q_presensi || !$q_evaluasi) { $sukses_simpan = false; }
        }

        if($sukses_simpan){
            $_SESSION['sukses'] = "Data presensi berhasil disimpan!";
        } else {
            $_SESSION['gagal'] = "Gagal menyimpan data presensi.";
        }
    }
}

header("Location: index.php");
exit();
?>
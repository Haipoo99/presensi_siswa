<?php
session_start();
include '../../config/koneksi.php';

// Tangkap data umum
$id_guru     = $_POST['id_guru'];
$id_kelas    = $_POST['id_kelas'];
$hari        = $_POST['hari'];
$jam_mulai   = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];

// Tangkap data mapel sebagai ARRAY (hasil centangan checkbox)
$id_mapel_array = $_POST['id_mapel']; 

$berhasil = true;

// Cek dulu, admin beneran nyentang mapel apa nggak?
if(!empty($id_mapel_array)) {
    
    // LOGIKA LOOPING: Putar terus sebanyak mapel yang dicentang
    foreach($id_mapel_array as $id_mapel) {
        
        $query = mysqli_query($conn,
            "INSERT INTO jadwal_mengajar(
                id_guru,
                id_kelas,
                id_mapel,
                hari,
                jam_mulai,
                jam_selesai
            ) VALUES (
                '$id_guru',
                '$id_kelas',
                '$id_mapel',
                '$hari',
                '$jam_mulai',
                '$jam_selesai'
            )"
        );

        // Kalau ada satu aja yang gagal masuk database, tandai error
        if(!$query) {
            $berhasil = false;
        }
    }

    // Set notifikasi sukses atau gagal
    if($berhasil){
        $_SESSION['sukses'] = "Jadwal mengajar berhasil didaftarkan!";
    } else {
        $_SESSION['gagal'] = "Terjadi kesalahan saat menyimpan sebagian jadwal ke database.";
    }

} else {
    // Kalau admin kelupaan nggak nyentang mapel satupun, balikin ke halaman tambah
    $_SESSION['gagal'] = "Gagal! Mata pelajaran wajib dipilih minimal satu.";
    header("Location: tambah.php");
    exit();
}

// Kembalikan ke halaman utama jadwal mengajar
header("Location: index.php");
exit();
?>
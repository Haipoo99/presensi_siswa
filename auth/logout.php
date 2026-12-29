<?php
// 1. Wajib set session_name yang SAMA PERSIS dengan di koneksi.php / session.php
session_name("PRESENSI_SDN4_PEMECUTAN"); 
session_start();

// 2. Hapus semua data session
session_unset();
session_destroy();

// 3. Gunakan path absolut agar pasti ketemu
// Jika foldernya adalah /presensi_siswa/auth/login.php
header("Location: /presensi_siswa/auth/login.php"); 
exit();
?>
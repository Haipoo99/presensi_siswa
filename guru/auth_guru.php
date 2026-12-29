<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name("PRESENSI_SDN4_PEMECUTAN");
    session_start();
}

if(!isset($_SESSION['guru_role']) || $_SESSION['guru_role'] != 'guru'){
    header("Location: ../auth/login.php");
    exit();
}
?>
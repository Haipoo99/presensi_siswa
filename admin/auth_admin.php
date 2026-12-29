<?php
session_name("PRESENSI_SDN4_PEMECUTAN");
session_start();
if(!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] != 'admin'){
    header("Location: ../../auth/login.php");
    exit();
}
?>
<?php
// config/session.php
session_name("PRESENSI_SDN4_PEMECUTAN");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
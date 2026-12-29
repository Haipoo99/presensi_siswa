<?php

include '../../config/koneksi.php';

$id_kelas = $_POST['id_kelas'];

$nama_kelas = $_POST['nama_kelas'];
$tingkat = $_POST['tingkat'];
$tahun_ajaran = $_POST['tahun_ajaran'];

mysqli_query($conn,

"UPDATE kelas SET

nama_kelas='$nama_kelas',
tingkat='$tingkat',
tahun_ajaran='$tahun_ajaran'

WHERE id_kelas='$id_kelas'

"

);

header("Location: index.php");

?>
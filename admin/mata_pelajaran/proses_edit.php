<?php

include '../../config/koneksi.php';

$id_mapel = $_POST['id_mapel'];

$nama_mapel = $_POST['nama_mapel'];

mysqli_query($conn,

"UPDATE mata_pelajaran SET

nama_mapel='$nama_mapel'

WHERE id_mapel='$id_mapel'

"

);

header("Location: index.php");

?>
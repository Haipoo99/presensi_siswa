<?php

include '../../config/koneksi.php';

$nama_mapel = $_POST['nama_mapel'];

mysqli_query($conn,

"INSERT INTO mata_pelajaran(
nama_mapel
)

VALUES(
'$nama_mapel'
)"

);

header("Location: index.php");

?>
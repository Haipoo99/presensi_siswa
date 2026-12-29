<?php

include '../../config/koneksi.php';

$nama_kelas = $_POST['nama_kelas'];
$tingkat = $_POST['tingkat'];
$tahun_ajaran = $_POST['tahun_ajaran'];

mysqli_query($conn,

"INSERT INTO kelas(

nama_kelas,
tingkat,
tahun_ajaran

)

VALUES(

'$nama_kelas',
'$tingkat',
'$tahun_ajaran'

)"

);

header("Location: index.php");

?>
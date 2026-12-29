<?php

include '../../config/koneksi.php';

$nisn = $_POST['nisn'];
$nama_siswa = $_POST['nama_siswa'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$id_kelas = $_POST['id_kelas'];

mysqli_query($conn,

"INSERT INTO siswa(

nisn,
nama_siswa,
jenis_kelamin,
alamat,
id_kelas

)

VALUES(

'$nisn',
'$nama_siswa',
'$jenis_kelamin',
'$alamat',
'$id_kelas'

)"

);

header("Location: index.php");

?>
<?php

include '../../config/koneksi.php';

$id_siswa = $_POST['id_siswa'];

$nisn = $_POST['nisn'];
$nama_siswa = $_POST['nama_siswa'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$id_kelas = $_POST['id_kelas'];

mysqli_query($conn,

"UPDATE siswa SET

nisn='$nisn',
nama_siswa='$nama_siswa',
jenis_kelamin='$jenis_kelamin',
alamat='$alamat',
id_kelas='$id_kelas'

WHERE id_siswa='$id_siswa'

"

);

header("Location: index.php");

?>
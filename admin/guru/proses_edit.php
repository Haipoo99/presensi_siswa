<?php

include '../../config/koneksi.php';

$id_guru = $_POST['id_guru'];

$nama_guru = $_POST['nama_guru'];
$nip = $_POST['nip'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$email = $_POST['email'];

mysqli_query($conn,

"UPDATE guru SET

nama_guru='$nama_guru',
nip='$nip',
jenis_kelamin='$jenis_kelamin',
alamat='$alamat',
no_hp='$no_hp',
email='$email'

WHERE id_guru='$id_guru'

"

);

header("Location: index.php");

?>
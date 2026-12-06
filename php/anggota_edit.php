<?php
include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$peran = $_POST['peran'];
$jabatan = $_POST['jabatan'];
$bergabung = $_POST['bergabung'];
$tgl = DateTime::createFromFormat('Y-m-d', $bergabung);



if (!in_array($status, ['aktif', 'nonaktif'], true)) {
    header('Location: ../anggota/anggota.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, "UPDATE anggota SET nama = ?, email = ?, peran = ?, status = ? WHERE id = ? AND status IN ('aktif', 'nonaktif')");
mysqli_stmt_bind_param($stmt, 'ssssi', $nama, $email, $peran, $status, $id);
mysqli_stmt_execute($stmt);

header('Location: ../anggota/anggota.php');
exit;

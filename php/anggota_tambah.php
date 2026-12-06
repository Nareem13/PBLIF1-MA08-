<?php
include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$peran = $_POST['peran'];
$jabatan = $_POST['jabatan'];
$bergabung = $_POST['bergabung'];
$tgl = DateTime::createFromFormat('Y-m-d', $bergabung);

$stmt = mysqli_prepare($koneksi, 'INSERT INTO anggota (nim,nama, email, peran, jabatan, bergabung) VALUES (?, ?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssssss', $nim, $nama, $email, $peran, $jabatan, $bergabung);
mysqli_stmt_execute($stmt);

header('Location: ../admin/admin-anggota.php');
exit;

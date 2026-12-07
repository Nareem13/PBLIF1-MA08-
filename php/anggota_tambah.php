<?php
include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$peran = $_POST['peran'];
$jabatan = $_POST['jabatan'];
$bergabung = $_POST['bergabung'];
$status = isset($_POST['status']) ? $_POST['status'] : '';

if (!in_array($status, ['aktif', 'menunggu', 'nonaktif'], true)) {
    header('Location: ../admin/admin-anggota.php?pesan=gagal');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'INSERT INTO anggota (nim, nama, email, peran, jabatan, bergabung, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
if (!$stmt) {
    header('Location: ../admin/admin-anggota.php?pesan=gagal');
    exit;
}
mysqli_stmt_bind_param($stmt, 'sssssss', $nim, $nama, $email, $peran, $jabatan, $bergabung, $status);
if (!mysqli_stmt_execute($stmt)) {
    header('Location: ../admin/admin-anggota.php?pesan=gagal');
    exit;
}

header('Location: ../admin/admin-anggota.php?pesan=tambah');
exit;

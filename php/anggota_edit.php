<?php
include 'koneksi.php';

$id_anggota  = $_POST['id_anggota'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$peran = $_POST['peran'];
$jabatan = $_POST['jabatan'];
$bergabung = $_POST['bergabung'];
$status = isset($_POST['status']) ? $_POST['status'] : '';

if ($id_anggota <= 0 || !in_array($status, ['aktif', 'nonaktif'], true)) {
    header('Location: ../admin/admin-anggota.php?pesan=gagal');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'UPDATE anggota SET nim = ?, nama = ?, email = ?, peran = ?, jabatan = ?, bergabung = ?, status = ? WHERE id_anggota = ?');
if (!$stmt) {
    header('Location: ../admin/admin-anggota.php?pesan=gagal');
    exit;
}
mysqli_stmt_bind_param($stmt, 'sssssssi', $nim, $nama, $email, $peran, $jabatan, $bergabung, $status, $id_anggota);
if (!mysqli_stmt_execute($stmt)) {
    header('Location: ../admin/admin-anggota.php?pesan=gagal');
    exit;
}

header('Location: ../admin/admin-anggota.php?pesan=edit');
exit;

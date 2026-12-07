<?php
include 'koneksi.php';

$id_anggota = $_GET['id_anggota'];

$stmt = mysqli_prepare($koneksi, 'DELETE FROM anggota WHERE id_anggota = ?');
mysqli_stmt_bind_param($stmt, 'i', $id_anggota);
mysqli_stmt_execute($stmt);

header('Location: ../admin/admin-anggota.php');
exit;

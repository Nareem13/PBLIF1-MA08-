<?php
include 'koneksi.php';

$id = $_GET['id'];

$stmt = mysqli_prepare($koneksi, 'DELETE FROM anggota WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

header('Location: ../anggota/anggota.php');
exit;

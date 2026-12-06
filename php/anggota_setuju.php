<?php
include 'koneksi.php';

$id = $_POST['id'];

$stmt = mysqli_prepare($koneksi, "UPDATE anggota SET status = 'aktif' WHERE id = ? AND status = 'menunggu'");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

header('Location: ../anggota/anggota.php?status=menunggu');
exit;

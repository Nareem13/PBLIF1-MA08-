<?php
include 'koneksi.php';

$id_kategori = filter_input(INPUT_POST, 'id_kategori', FILTER_VALIDATE_INT);
if ($id_kategori === false || $id_kategori === null || $id_kategori <= 0) {
    header('Location: ../admin/admin-kategori.php?pesan=gagal');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'DELETE FROM kategori_kegiatan WHERE id_kategori = ?');
if (!$stmt) {
    header('Location: ../admin/admin-kategori.php?pesan=gagal');
    exit;
}

mysqli_stmt_bind_param($stmt, 'i', $id_kategori);
if (!mysqli_stmt_execute($stmt)) {
    header('Location: ../admin/admin-kategori.php?pesan=gagal');
    exit;
}

header('Location: ../admin/admin-kategori.php?pesan=hapus');
exit;

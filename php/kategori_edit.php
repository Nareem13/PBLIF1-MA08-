<?php
include 'koneksi.php';

$id_kategori = filter_input(INPUT_POST, 'id_kategori', FILTER_VALIDATE_INT);
$nama_kategori = trim($_POST['nama_kategori'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');

if ($id_kategori === false || $id_kategori === null || $id_kategori <= 0 || $nama_kategori === '') {
    header('Location: ../admin/admin-kategori.php?pesan=gagal');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'UPDATE kategori_kegiatan SET nama_kategori = ?, deskripsi = ? WHERE id_kategori = ?');
if (!$stmt) {
    header('Location: ../admin/admin-kategori.php?pesan=gagal');
    exit;
}

mysqli_stmt_bind_param($stmt, 'ssi', $nama_kategori, $deskripsi, $id_kategori);
if (!mysqli_stmt_execute($stmt)) {
    header('Location: ../admin/admin-kategori.php?pesan=gagal');
    exit;
}

header('Location: ../admin/admin-kategori.php?pesan=edit');
exit;
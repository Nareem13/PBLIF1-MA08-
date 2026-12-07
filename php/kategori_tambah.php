<?php
include 'koneksi.php';

$nama_kategori = $_POST['nama_kategori'];
$deskripsi = $_POST['deskripsi'];

if ($nama_kategori === '') {
    header('Location: ../admin/admin-kategori.php?pesan=gagal');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'INSERT INTO kategori_kegiatan (nama_kategori, deskripsi, jumlah) VALUES (?, ?, 0)');
if (!$stmt) {
    header('Location: ../admin/admin-kategori.php?pesan=gagal');
    exit;
}
mysqli_stmt_bind_param($stmt, 'ss', $nama_kategori, $deskripsi);
if (!mysqli_stmt_execute($stmt)) {
    header('Location: ../admin/admin-kategori.php?pesan=gagal');
    exit;
}

header('Location: ../admin/admin-kategori.php?pesan=tambah');
exit;

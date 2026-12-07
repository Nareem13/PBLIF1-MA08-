<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/admin-kegiatan.php');
    exit;
}

$idKegiatan = filter_input(INPUT_POST, 'id_kegiatan', FILTER_VALIDATE_INT);
if ($idKegiatan === false || $idKegiatan === null || $idKegiatan <= 0) {
    header('Location: ../admin/admin-kegiatan.php?pesan=gagal');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'DELETE FROM kegiatan WHERE id_kegiatan = ?');
if (!$stmt) {
    header('Location: ../admin/admin-kegiatan.php?pesan=gagal');
    exit;
}

mysqli_stmt_bind_param($stmt, 'i', $idKegiatan);
try {
    $berhasil = mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $exception) {
    mysqli_stmt_close($stmt);
    if ((int) $exception->getCode() === 1451) {
        header('Location: ../admin/admin-kegiatan.php?pesan=terkait');
        exit;
    }

    header('Location: ../admin/admin-kegiatan.php?pesan=gagal');
    exit;
}

if (!$berhasil) {
    mysqli_stmt_close($stmt);
    header('Location: ../admin/admin-kegiatan.php?pesan=gagal');
    exit;
}

$barisTerhapus = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);
if ($barisTerhapus !== 1) {
    header('Location: ../admin/admin-kegiatan.php?pesan=tidak-ditemukan');
    exit;
}

header('Location: ../admin/admin-kegiatan.php?pesan=hapus');
exit;

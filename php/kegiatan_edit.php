<?php
include 'koneksi.php';

$idKegiatan = filter_input(INPUT_POST, 'id_kegiatan', FILTER_VALIDATE_INT);
if ($idKegiatan === false || $idKegiatan === null || $idKegiatan <= 0) {
    header('Location: ../admin/admin-kegiatan.php?pesan=gagal');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$idKategori = filter_input(INPUT_POST, 'id_kategori', FILTER_VALIDATE_INT);
$idPic = filter_input(INPUT_POST, 'id_pic', FILTER_VALIDATE_INT);
$tanggal = trim($_POST['tanggal'] ?? '');
$jam = trim($_POST['jamMulai'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$status = strtolower(trim($_POST['status'] ?? ''));

$tanggalBagian = explode('-', $tanggal);
$tanggalValid = count($tanggalBagian) === 3
    && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)
    && checkdate((int) $tanggalBagian[1], (int) $tanggalBagian[2], (int) $tanggalBagian[0]);
$jamValid = preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $jam);
$statusValid = in_array($status, ['direncanakan', 'berlangsung', 'selesai', 'batal'], true);

$urlGagal = '../admin/admin-kegiatan-form.php?id=' . $idKegiatan . '&pesan=gagal';
if (
    $nama === ''
    || strlen($nama) > 100
    || $idKategori === false
    || $idKategori === null
    || $idKategori <= 0
    || $idPic === false
    || $idPic === null
    || $idPic <= 0
    || !$tanggalValid
    || !$jamValid
    || $lokasi === ''
    || strlen($lokasi) > 100
    || !$statusValid
) {
    header('Location: ' . $urlGagal);
    exit;
}

$stmtKategori = mysqli_prepare(
    $koneksi,
    'SELECT id_kategori FROM kategori_kegiatan WHERE id_kategori = ? LIMIT 1'
);
if (!$stmtKategori) {
    header('Location: ' . $urlGagal);
    exit;
}
mysqli_stmt_bind_param($stmtKategori, 'i', $idKategori);
if (!mysqli_stmt_execute($stmtKategori)) {
    header('Location: ' . $urlGagal);
    exit;
}
mysqli_stmt_bind_result($stmtKategori, $idKategoriDitemukan);
$kategoriDitemukan = mysqli_stmt_fetch($stmtKategori);
mysqli_stmt_close($stmtKategori);

$stmtPic = mysqli_prepare(
    $koneksi,
    'SELECT id_anggota FROM anggota WHERE id_anggota = ? LIMIT 1'
);
if (!$stmtPic) {
    header('Location: ' . $urlGagal);
    exit;
}
mysqli_stmt_bind_param($stmtPic, 'i', $idPic);
if (!mysqli_stmt_execute($stmtPic)) {
    header('Location: ' . $urlGagal);
    exit;
}
mysqli_stmt_bind_result($stmtPic, $idPicDitemukan);
$picDitemukan = mysqli_stmt_fetch($stmtPic);
mysqli_stmt_close($stmtPic);

if (!$kategoriDitemukan || !$picDitemukan) {
    header('Location: ' . $urlGagal);
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    'UPDATE kegiatan
     SET id_kategori = ?, id_pic = ?, nama = ?, tanggal = ?, jam = ?, lokasi = ?, status = ?, deskripsi = ?
     WHERE id_kegiatan = ?'
);
if (!$stmt) {
    header('Location: ' . $urlGagal);
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    'iissssssi',
    $idKategori,
    $idPic,
    $nama,
    $tanggal,
    $jam,
    $lokasi,
    $status,
    $deskripsi,
    $idKegiatan
);
if (!mysqli_stmt_execute($stmt)) {
    header('Location: ' . $urlGagal);
    exit;
}

mysqli_stmt_close($stmt);
header('Location: ../admin/admin-kegiatan.php?pesan=edit');
exit;

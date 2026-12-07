<?php
include '../php/koneksi.php';

$idKegiatan = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$editDiminta = isset($_GET['id']);
$kegiatan = null;
if ($editDiminta && $idKegiatan !== false && $idKegiatan !== null && $idKegiatan > 0) {
    $stmtKegiatan = mysqli_prepare(
        $koneksi,
        'SELECT id_kegiatan, id_kategori, id_pic, nama, tanggal, jam, lokasi, status, deskripsi
         FROM kegiatan
         WHERE id_kegiatan = ?
         LIMIT 1'
    );
    if (!$stmtKegiatan) {
        die('Gagal menyiapkan data kegiatan: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
    }
    mysqli_stmt_bind_param($stmtKegiatan, 'i', $idKegiatan);
    if (!mysqli_stmt_execute($stmtKegiatan)) {
        die('Gagal mengambil data kegiatan: ' . htmlspecialchars(mysqli_stmt_error($stmtKegiatan), ENT_QUOTES, 'UTF-8'));
    }
    $hasilKegiatan = mysqli_stmt_get_result($stmtKegiatan);
    if (!$hasilKegiatan) {
        die('Gagal membaca data kegiatan: ' . htmlspecialchars(mysqli_stmt_error($stmtKegiatan), ENT_QUOTES, 'UTF-8'));
    }
    $kegiatan = mysqli_fetch_assoc($hasilKegiatan);
    mysqli_stmt_close($stmtKegiatan);
}

$modeEdit = is_array($kegiatan);
$judulForm = $modeEdit ? 'Ubah Kegiatan' : 'Tambah Kegiatan';
$namaForm = $modeEdit ? (string) $kegiatan['nama'] : '';
$idKategoriForm = $modeEdit ? (int) $kegiatan['id_kategori'] : 0;
$idPicForm = $modeEdit ? (int) $kegiatan['id_pic'] : 0;
$tanggalForm = $modeEdit ? (string) $kegiatan['tanggal'] : '';
$jamForm = $modeEdit ? substr((string) $kegiatan['jam'], 0, 5) : '';
$lokasiForm = $modeEdit ? (string) $kegiatan['lokasi'] : '';
$deskripsiForm = $modeEdit ? (string) $kegiatan['deskripsi'] : '';
$statusForm = $modeEdit ? strtolower((string) $kegiatan['status']) : 'direncanakan';

$queryKategori = mysqli_query($koneksi, 'SELECT id_kategori, nama_kategori FROM kategori_kegiatan ORDER BY nama_kategori');
if (!$queryKategori) {
    die('Gagal mengambil kategori: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
}
$kategoriRows = mysqli_fetch_all($queryKategori, MYSQLI_ASSOC);

if ($modeEdit) {
    $stmtPic = mysqli_prepare(
        $koneksi,
        "SELECT id_anggota, nama, peran FROM anggota WHERE status = 'aktif' OR id_anggota = ? ORDER BY nama"
    );
    if (!$stmtPic) {
        die('Gagal menyiapkan data PIC: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
    }
    mysqli_stmt_bind_param($stmtPic, 'i', $idPicForm);
    if (!mysqli_stmt_execute($stmtPic)) {
        die('Gagal mengambil data PIC: ' . htmlspecialchars(mysqli_stmt_error($stmtPic), ENT_QUOTES, 'UTF-8'));
    }
    $hasilPic = mysqli_stmt_get_result($stmtPic);
    if (!$hasilPic) {
        die('Gagal membaca data PIC: ' . htmlspecialchars(mysqli_stmt_error($stmtPic), ENT_QUOTES, 'UTF-8'));
    }
    $picRows = mysqli_fetch_all($hasilPic, MYSQLI_ASSOC);
    mysqli_stmt_close($stmtPic);
} else {
    $queryPic = mysqli_query(
        $koneksi,
        "SELECT id_anggota, nama, peran FROM anggota WHERE status = 'aktif' ORDER BY nama"
    );
    if (!$queryPic) {
        die('Gagal mengambil data PIC: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
    }
    $picRows = mysqli_fetch_all($queryPic, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($judulForm, ENT_QUOTES, 'UTF-8'); ?> | Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">

  <!-- ================= SIDEBAR ================= -->
  <aside class="admin-sidebar" aria-label="Menu admin">
    <a class="sidebar-brand" href="admin-dashboard.php">
      <img src="../assets/img/logo.png" alt="" width="44" height="31">
      <span>Agenda Kegiatan</span>
    </a>

    <nav aria-label="Navigasi admin">
      <ul class="sidebar-menu">
        <li><a class="sidebar-link" href="admin-dashboard.php"><i class="fa-solid fa-gauge" aria-hidden="true"></i>Dashboard</a></li>
        <li><a class="sidebar-link active" href="admin-kegiatan.php" aria-current="page"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i>Kegiatan</a></li>
        <li><a class="sidebar-link" href="admin-kategori.php"><i class="fa-solid fa-tags" aria-hidden="true"></i>Kategori</a></li>
        <li><a class="sidebar-link" href="admin-anggota.php"><i class="fa-solid fa-users" aria-hidden="true"></i>Anggota &amp; Pengurus</a></li>
        <li><a class="sidebar-link" href="admin-rekap.php"><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Rekap</a></li>
        <li><a class="sidebar-link" href="admin-rekap-kehadiran.php"><i class="fa-solid fa-clipboard-user" aria-hidden="true"></i>Rekap Kehadiran</a></li>
      </ul>
    </nav>

    <ul class="sidebar-menu sidebar-logout">
      <li><a class="sidebar-link" href="../index.php"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Keluar</a></li>
    </ul>
  </aside>

  <!-- ================= AREA UTAMA ================= -->
  <div class="admin-main">

    <header class="admin-topbar">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin-kegiatan.php">Kegiatan</a></li>
          <li class="breadcrumb-item active" aria-current="page" id="crumbAktif"><?php echo htmlspecialchars($judulForm, ENT_QUOTES, 'UTF-8'); ?></li>
        </ol>
      </nav>

      <div class="topbar-right">
        <button type="button" class="btn-icon" aria-label="Notifikasi"><i class="fa-regular fa-bell" aria-hidden="true"></i></button>
        <div class="dropdown">
          <button class="user-menu dropdown-toggle" type="button" data-bs-toggle="dropdown"
                  aria-expanded="false" aria-label="Menu pengguna Admin Pengurus">
            <img src="../assets/img/profile.jpg" alt="" class="user-avatar" width="32" height="32">
            <span class="user-name">Admin Pengurus</span>
            <i class="fa-solid fa-chevron-down user-chevron" aria-hidden="true"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="../index.php"><i class="fa-solid fa-right-from-bracket fa-fw me-2" aria-hidden="true"></i>Keluar</a></li>
          </ul>
        </div>
      </div>
    </header>

    <main class="admin-content">

      <!-- Page header (judul menyesuaikan mode tambah/ubah lewat JS) -->
      <div class="admin-page-header admin-page-header-form">
        <div>
          <h1 class="page-title" id="judulHalaman"><?php echo htmlspecialchars($judulForm, ENT_QUOTES, 'UTF-8'); ?></h1>
          <p class="page-subtitle" id="subjudulHalaman">Isi informasi kegiatan. Tanda <span aria-hidden="true">*</span><span class="visually-hidden">bintang</span> wajib diisi.</p>
        </div>
      </div>

      <?php if (($_GET['pesan'] ?? '') === 'gagal') : ?>
        <div class="alert alert-danger" role="alert">Kegiatan gagal disimpan. Periksa kembali isian dan data kategori/PIC.</div>
      <?php endif; ?>

      <?php if ($editDiminta && !$modeEdit) : ?>
        <div class="alert alert-warning" role="alert">
          Kegiatan yang akan diubah tidak ditemukan.
          <a href="admin-kegiatan.php" class="alert-link">Kembali ke daftar kegiatan</a>
        </div>
      <?php else : ?>
      <div class="admin-grid-2 admin-section">

        <!-- Form (satu form untuk tambah dan ubah) -->
        <form class="card" id="formKegiatan" action="../php/kegiatan_<?php echo $modeEdit ? 'edit' : 'tambah'; ?>.php" method="post" novalidate aria-labelledby="judulForm">
          <?php if ($modeEdit) : ?>
            <input type="hidden" name="id_kegiatan" value="<?php echo (int) $idKegiatan; ?>">
          <?php endif; ?>
          <div class="app-card-header">
            <h2 class="app-card-title" id="judulForm">Informasi Kegiatan</h2>
          </div>

          <div class="form-body-admin">

            <div class="form-row-admin">
              <label for="namaKegiatan" class="form-label">Nama kegiatan <span aria-hidden="true">*</span></label>
              <input type="text" class="form-control" id="namaKegiatan" name="nama" value="<?php echo htmlspecialchars($namaForm, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Rapat Koordinasi Bulanan"
                     required aria-required="true" aria-describedby="namaKegiatanFeedback" maxlength="100">
              <div class="invalid-feedback" id="namaKegiatanFeedback">Nama kegiatan wajib diisi.</div>
            </div>

            <div class="form-row-admin form-grid-2">
              <div>
                <label for="kategori" class="form-label">Kategori <span aria-hidden="true">*</span></label>
                <select class="form-select" id="kategori" name="id_kategori" required aria-required="true" aria-describedby="kategoriFeedback">
                <option value=""<?php echo $idKategoriForm === 0 ? ' selected' : ''; ?>>Pilih kategori</option>
                <?php foreach ($kategoriRows as $kategori) : ?>
                  <option value="<?php echo (int) $kategori['id_kategori']; ?>"<?php echo $idKategoriForm === (int) $kategori['id_kategori'] ? ' selected' : ''; ?>><?php echo htmlspecialchars((string) $kategori['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
                </select>
                <div class="invalid-feedback" id="kategoriFeedback">Pilih kategori.</div>
              </div>
              <div>
                <label for="status" class="form-label">Status <span aria-hidden="true">*</span></label>
                <select class="form-select" id="status" name="status" required aria-required="true" aria-describedby="statusFeedback">
                <option value="direncanakan"<?php echo $statusForm === 'direncanakan' ? ' selected' : ''; ?>>Direncanakan</option>
                <option value="berlangsung"<?php echo $statusForm === 'berlangsung' ? ' selected' : ''; ?>>Berlangsung</option>
                <option value="selesai"<?php echo $statusForm === 'selesai' ? ' selected' : ''; ?>>Selesai</option>
                <option value="batal"<?php echo $statusForm === 'batal' ? ' selected' : ''; ?>>Batal</option>
                </select>
                <div class="invalid-feedback" id="statusFeedback">Pilih status.</div>
              </div>
            </div>

            <div class="form-row-admin form-grid-3">
              <div>
                <label for="tanggal" class="form-label">Tanggal <span aria-hidden="true">*</span></label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($tanggalForm, ENT_QUOTES, 'UTF-8'); ?>" required aria-required="true" aria-describedby="tanggalFeedback">
                <div class="invalid-feedback" id="tanggalFeedback">Tanggal wajib diisi.</div>
              </div>
              <div>
                <label for="jamMulai" class="form-label">Jam mulai <span aria-hidden="true">*</span></label>
                <input type="time" class="form-control" id="jamMulai" name="jamMulai" value="<?php echo htmlspecialchars($jamForm, ENT_QUOTES, 'UTF-8'); ?>" required aria-required="true" aria-describedby="jamMulaiFeedback">
                <div class="invalid-feedback" id="jamMulaiFeedback">Jam mulai wajib diisi.</div>
              </div>
              <div>
                <label for="jamSelesai" class="form-label">Jam selesai</label>
                <input type="time" class="form-control" id="jamSelesai" name="jamSelesai" aria-describedby="jamSelesaiFeedback">
                <div class="invalid-feedback" id="jamSelesaiFeedback">Jam selesai harus setelah jam mulai.</div>
              </div>
            </div>

            <div class="form-row-admin">
              <label for="lokasi" class="form-label">Lokasi <span aria-hidden="true">*</span></label>
              <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($lokasiForm, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Sekretariat"
                     required aria-required="true" aria-describedby="lokasiFeedback" maxlength="100">
              <div class="invalid-feedback" id="lokasiFeedback">Lokasi wajib diisi.</div>
            </div>

            <div class="form-row-admin">
              <label for="pic" class="form-label">Penanggung jawab (PIC) <span aria-hidden="true">*</span></label>
              <select class="form-select" id="pic" name="id_pic" required aria-required="true" aria-describedby="picFeedback">
                <option value=""<?php echo $idPicForm === 0 ? ' selected' : ''; ?>>Pilih anggota/pengurus</option>
                <?php foreach ($picRows as $pic) : ?>
                  <option value="<?php echo (int) $pic['id_anggota']; ?>"<?php echo $idPicForm === (int) $pic['id_anggota'] ? ' selected' : ''; ?>><?php echo htmlspecialchars((string) $pic['nama'], ENT_QUOTES, 'UTF-8'); ?> (<?php echo htmlspecialchars((string) $pic['peran'], ENT_QUOTES, 'UTF-8'); ?>)</option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback" id="picFeedback">Pilih penanggung jawab.</div>
            </div>

            <div class="form-row-admin">
              <label for="deskripsi" class="form-label">Deskripsi</label>
              <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Tuliskan tujuan dan agenda kegiatan"><?php echo htmlspecialchars($deskripsiForm, ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
          </div>

          <div class="form-footer-admin">
            <button type="button" class="btn btn-light border" id="btnBatal">Batal</button>
            <button type="submit" class="btn btn-primary" id="btnSimpan">
              <span class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true" id="spinnerSimpan"></span>
              <span id="teksSimpan"><?php echo $modeEdit ? 'Simpan Perubahan' : 'Simpan Kegiatan'; ?></span>
            </button>
          </div>
        </form>

        <!-- Petunjuk -->
        <aside class="card" aria-labelledby="judulPetunjuk">
          <div class="app-card-header">
            <h2 class="app-card-title" id="judulPetunjuk">Petunjuk</h2>
          </div>
          <ul class="petunjuk-list">
            <li>Status awal otomatis “Direncanakan” dan dapat diubah.</li>
            <li>PIC dipilih dari daftar anggota/pengurus.</li>
            <li>Peserta ditambahkan setelah kegiatan disimpan, lewat halaman detail kegiatan.</li>
            <li>Tanggal dan jam akan tampil di agenda anggota.</li>
          </ul>
        </aside>
      </div>
      <?php endif; ?>

    </main>
  </div>

  <!-- ================= MODAL BUANG PERUBAHAN ================= -->
  <div class="modal fade" id="modalBatal" tabindex="-1" aria-labelledby="modalBatalJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title" id="modalBatalJudul">Buang perubahan?</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body"><p class="mb-0">Perubahan yang belum disimpan akan hilang.</p></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Lanjut mengisi</button>
          <button type="button" class="btn btn-danger" id="btnBuang">Buang perubahan</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
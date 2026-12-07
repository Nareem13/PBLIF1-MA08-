<?php
include '../php/koneksi.php';

$idKegiatan = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$kegiatan = null;
if ($idKegiatan !== false && $idKegiatan !== null && $idKegiatan > 0) {
    $stmtKegiatan = mysqli_prepare(
        $koneksi,
        'SELECT k.id_kegiatan, k.nama, k.id_kategori, k.id_pic, k.tanggal, k.jam, k.lokasi, k.status, k.deskripsi,
                kk.nama_kategori, a.nama AS nama_pic
         FROM kegiatan k
         LEFT JOIN kategori_kegiatan kk ON kk.id_kategori = k.id_kategori
         LEFT JOIN anggota a ON a.id_anggota = k.id_pic
         WHERE k.id_kegiatan = ?
         LIMIT 1'
    );
    if (!$stmtKegiatan) {
        die('Gagal menyiapkan detail kegiatan: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
    }

    mysqli_stmt_bind_param($stmtKegiatan, 'i', $idKegiatan);
    if (!mysqli_stmt_execute($stmtKegiatan)) {
        die('Gagal mengambil detail kegiatan: ' . htmlspecialchars(mysqli_stmt_error($stmtKegiatan), ENT_QUOTES, 'UTF-8'));
    }

    $hasilKegiatan = mysqli_stmt_get_result($stmtKegiatan);
    if (!$hasilKegiatan) {
        die('Gagal membaca detail kegiatan: ' . htmlspecialchars(mysqli_stmt_error($stmtKegiatan), ENT_QUOTES, 'UTF-8'));
    }
    $kegiatan = mysqli_fetch_assoc($hasilKegiatan);
    mysqli_stmt_close($stmtKegiatan);
}

$namaKegiatan = $kegiatan ? (string) $kegiatan['nama'] : '';
$namaKategori = $kegiatan ? (string) ($kegiatan['nama_kategori'] ?? '-') : '';
$namaPic = $kegiatan ? (string) ($kegiatan['nama_pic'] ?? '-') : '';
$tanggal = $kegiatan ? (string) $kegiatan['tanggal'] : '';
$tanggalTimestamp = $tanggal !== '' ? strtotime($tanggal) : false;
$namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tanggalLabel = $tanggalTimestamp
    ? date('d', $tanggalTimestamp) . ' ' . $namaBulan[(int) date('n', $tanggalTimestamp)] . ' ' . date('Y', $tanggalTimestamp)
    : $tanggal;
$tanggalRingkas = $tanggalTimestamp
    ? date('d', $tanggalTimestamp) . ' ' . $namaBulan[(int) date('n', $tanggalTimestamp)]
    : '-';
$jam = $kegiatan ? (string) $kegiatan['jam'] : '';
$jamTimestamp = $jam !== '' ? strtotime($jam) : false;
$jamLabel = $jamTimestamp ? date('H.i', $jamTimestamp) . ' WIB' : $jam;
$statusKegiatan = $kegiatan ? strtolower(trim((string) $kegiatan['status'])) : '';
$labelStatus = [
    'direncanakan' => 'Direncanakan',
    'berlangsung' => 'Berlangsung',
    'selesai' => 'Selesai',
    'batal' => 'Batal',
];
$kelasStatus = [
    'direncanakan' => 'bg-info-subtle text-info-emphasis',
    'berlangsung' => 'bg-primary-subtle text-primary-emphasis',
    'selesai' => 'bg-success-subtle text-success-emphasis',
    'batal' => 'bg-danger-subtle text-danger-emphasis',
];
$statusLabel = $labelStatus[$statusKegiatan] ?? ucfirst($statusKegiatan);
$statusClass = $kelasStatus[$statusKegiatan] ?? 'bg-secondary-subtle text-secondary-emphasis';
$deskripsi = $kegiatan ? (string) $kegiatan['deskripsi'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $kegiatan ? htmlspecialchars($namaKegiatan, ENT_QUOTES, 'UTF-8') . ' | ' : ''; ?>Detail Kegiatan | Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>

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
          <li class="breadcrumb-item active" aria-current="page" id="crumbAktif"><?php echo htmlspecialchars($namaKegiatan !== '' ? $namaKegiatan : 'Detail Kegiatan', ENT_QUOTES, 'UTF-8'); ?></li>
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

      <?php if (!$kegiatan) : ?>
      <div class="alert alert-warning" role="alert">
        <h1 class="page-title">Kegiatan tidak ditemukan</h1>
        <p class="page-subtitle mb-3">Kegiatan yang Anda cari tidak ada atau sudah dihapus.</p>
        <a href="admin-kegiatan.php" class="btn btn-primary">Kembali ke daftar kegiatan</a>
      </div>
      <?php else : ?>
      <div id="kontenDetail">
      <!-- Page header -->
      <div class="admin-page-header admin-page-header-detail">
        <div>
          <div class="judul-baris">
            <h1 class="page-title" id="judulKegiatan"><?php echo htmlspecialchars($namaKegiatan, ENT_QUOTES, 'UTF-8'); ?></h1>
            <span class="badge rounded-pill status-badge <?php echo $statusClass; ?>" id="badgeStatus"><?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <p class="page-subtitle">Detail kegiatan dan daftar peserta.</p>
        </div>
        <div class="admin-actions">
          <a href="admin-kehadiran.php?id=<?php echo (int) $idKegiatan; ?>" class="btn btn-primary" id="tombolKehadiran">Kelola Kehadiran</a>
          <a href="admin-kegiatan-form.php?id=<?php echo (int) $idKegiatan; ?>" class="btn btn-outline-primary" id="tombolUbah">Ubah</a>
          <button type="button" class="btn btn-light border" id="tombolHapus" data-hapus data-jenis="kegiatan"
                  data-nama="<?php echo htmlspecialchars($namaKegiatan, ENT_QUOTES, 'UTF-8'); ?>" data-alihan="admin-kegiatan.php?pesan=kegiatan-dihapus">Hapus</button>
        </div>
      </div>

      <div class="admin-grid-2 admin-section">
        <!-- Informasi kegiatan -->
        <section class="card" aria-labelledby="judulInfo">
          <div class="app-card-header">
            <h2 class="app-card-title" id="judulInfo">Informasi Kegiatan</h2>
          </div>
          <dl class="info-list">
            <div class="info-row"><dt>Kategori</dt><dd id="infoKategori"><?php echo htmlspecialchars($namaKategori, ENT_QUOTES, 'UTF-8'); ?></dd></div>
            <div class="info-row"><dt>Tanggal</dt><dd id="infoTanggal"><?php echo htmlspecialchars($tanggalLabel, ENT_QUOTES, 'UTF-8'); ?></dd></div>
            <div class="info-row"><dt>Jam</dt><dd id="infoJam"><?php echo htmlspecialchars($jamLabel, ENT_QUOTES, 'UTF-8'); ?></dd></div>
            <div class="info-row"><dt>Lokasi</dt><dd id="infoLokasi"><?php echo htmlspecialchars((string) $kegiatan['lokasi'], ENT_QUOTES, 'UTF-8'); ?></dd></div>
            <div class="info-row"><dt>PIC</dt><dd id="infoPic"><?php echo htmlspecialchars($namaPic, ENT_QUOTES, 'UTF-8'); ?></dd></div>
            <div class="info-row"><dt>Status</dt><dd><span class="badge rounded-pill status-badge <?php echo $statusClass; ?>" id="infoStatus"><?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?></span></dd></div>
            <div class="info-row info-row-top"><dt>Deskripsi</dt><dd id="infoDeskripsi"><?php echo nl2br(htmlspecialchars($deskripsi, ENT_QUOTES, 'UTF-8')); ?></dd></div>
          </dl>
        </section>

        <!-- Ringkasan -->
        <div class="stat-stack" aria-label="Ringkasan kegiatan">
          <div class="card stat-card">
            <div class="card-body">
              <div class="stat-label">Jumlah Peserta</div>
              <div class="stat-value" id="statPeserta">0</div>
              <div class="stat-caption">Terdaftar</div>
            </div>
          </div>
          <div class="card stat-card">
            <div class="card-body">
              <div class="stat-label">Tanggal</div>
              <div class="stat-value" id="statTanggal"><?php echo htmlspecialchars($tanggalRingkas, ENT_QUOTES, 'UTF-8'); ?></div>
              <div class="stat-caption" id="statJam"><?php echo htmlspecialchars($jamLabel, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Peserta -->
      <section class="card admin-section" aria-labelledby="judulPeserta">
        <div class="app-card-header app-card-header-lg">
          <h2 class="app-card-title" id="judulPeserta">Peserta (<span id="jumlahPeserta">0</span>)</h2>
          <span class="tombol-nonaktif-wrap" id="wrapTambah">
            <button type="button" class="btn btn-primary" id="tombolTambahPeserta">+ Tambah Peserta</button>
          </span>
        </div>

        <form class="peserta-cari" id="formCariPeserta" role="search" aria-label="Cari peserta" action="#">
          <label for="cariPeserta" class="form-label">Cari peserta</label>
          <input type="search" class="form-control" id="cariPeserta" name="cari" placeholder="Nama atau email" autocomplete="off">
          <button type="submit" class="btn btn-primary">Cari</button>
        </form>

        <div class="tabel-peserta-wrap">
          <div class="table-responsive">
            <table class="table table-hover table-admin table-peserta align-middle">
              <caption class="visually-hidden">Daftar peserta kegiatan</caption>
              <colgroup>
                <col style="width: 6%"><col style="width: 24%"><col style="width: 13%"><col style="width: 24%"><col style="width: 17%"><col style="width: 16%">
              </colgroup>
              <thead>
                <tr><th scope="col">No</th><th scope="col">Nama</th><th scope="col">Peran</th><th scope="col">Email</th><th scope="col">Kehadiran</th><th scope="col">Aksi</th></tr>
              </thead>
              <tbody id="tabelPeserta"><tr><td colspan="6" class="text-center">Belum ada data peserta.</td></tr></tbody>
            </table>
          </div>
        </div>

        <div class="tabel-footer">
          <span id="infoPeserta" aria-live="polite">Belum ada data peserta.</span>
          <nav aria-label="Navigasi halaman peserta" id="navPeserta">
            <ul class="pagination" id="paginasiPeserta"></ul>
          </nav>
        </div>
      </section>
      </div>
      <?php endif; ?>

    </main>
  </div>

  <!-- ================= MODAL KONFIRMASI HAPUS ================= -->
  <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title" id="modalHapusJudul">Hapus data?</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body"><p class="mb-0" id="modalHapusPesan"></p></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger" id="btnKonfirmasiHapus">Hapus</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ================= MODAL TAMBAH PESERTA (FR-04) ================= -->
  <div class="modal fade" id="modalTambahPeserta" tabindex="-1" aria-labelledby="modalTambahJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title" id="modalTambahJudul">Tambah Peserta</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <label for="cariAnggota" class="form-label">Cari anggota</label>
          <input type="search" class="form-control" id="cariAnggota" placeholder="Nama atau email" autocomplete="off">
          <fieldset class="daftar-anggota" id="daftarAnggota">
            <legend class="visually-hidden">Pilih anggota yang akan ditambahkan</legend>
          </fieldset>
        </div>
        <div class="modal-footer modal-footer-split">
          <span class="text-muted-app" id="jumlahDipilih" aria-live="polite">0 anggota dipilih</span>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-primary" id="btnTambahkan" disabled>Tambahkan (0)</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ================= MODAL UBAH KEHADIRAN ================= -->
  <div class="modal fade" id="modalUbahHadir" tabindex="-1" aria-labelledby="modalUbahHadirJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <div class="modal-header"><h2 class="modal-title" id="modalUbahHadirJudul">Ubah Kehadiran</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
      <div class="modal-body"><p>Peserta: <strong id="ubahHadirNama"></strong></p><fieldset><legend class="form-label">Status kehadiran</legend><div class="form-check mb-2"><input class="form-check-input" type="radio" name="kehadiran" id="r-hadir" value="hadir"><label class="form-check-label" for="r-hadir">Hadir</label></div><div class="form-check mb-2"><input class="form-check-input" type="radio" name="kehadiran" id="r-izin" value="izin"><label class="form-check-label" for="r-izin">Izin</label></div><div class="form-check mb-2"><input class="form-check-input" type="radio" name="kehadiran" id="r-sakit" value="sakit"><label class="form-check-label" for="r-sakit">Sakit</label></div><div class="form-check mb-2"><input class="form-check-input" type="radio" name="kehadiran" id="r-alpha" value="alpha"><label class="form-check-label" for="r-alpha">Alpha</label></div><div class="form-check mb-2"><input class="form-check-input" type="radio" name="kehadiran" id="r-belum" value="belum"><label class="form-check-label" for="r-belum">Belum diisi</label></div></fieldset></div>
      <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button><button type="button" class="btn btn-primary" id="btnSimpanHadir">Simpan</button></div>
    </div></div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/admin.js"></script>
  <script src="../assets/js/kegiatan-detail.js"></script>
</body>
</html>
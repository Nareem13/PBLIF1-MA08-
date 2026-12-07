<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Peserta & Kehadiran | Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link href="../assets/css/admin.css" rel="stylesheet">
  <link href="../assets/css/admin-kehadiran-tambahan.css" rel="stylesheet">
</head>
<body class="admin-body">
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
  <div class="admin-main">
    <header class="admin-topbar">
      <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="admin-kegiatan.php">Kegiatan</a></li><li class="breadcrumb-item"><a href="#" id="crumbKegiatan">Kegiatan</a></li><li class="breadcrumb-item active" aria-current="page" id="crumbAktif">Peserta &amp; Kehadiran</li></ol></nav>
      <div class="topbar-right">
        <button type="button" class="btn-icon" aria-label="Notifikasi"><i class="fa-regular fa-bell" aria-hidden="true"></i></button>
        <div class="dropdown">
          <button class="user-menu dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu pengguna Admin Pengurus">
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

      <div id="tidakDitemukan" hidden>
        <h1 class="page-title">Kegiatan tidak ditemukan</h1>
        <p class="page-subtitle mb-3">Kegiatan yang Anda cari tidak ada atau sudah dihapus.</p>
        <a href="admin-kegiatan.php" class="btn btn-primary">Kembali ke daftar kegiatan</a>
      </div>
      <div id="kontenKehadiran">
        <div class="admin-page-header admin-page-header-detail">
          <div>
            <div class="judul-baris"><h1 class="page-title" id="judulKegiatan">Kegiatan</h1><span class="badge rounded-pill status-badge" id="badgeStatus"></span></div>
            <p class="page-subtitle" id="infoKegiatan"></p>
          </div>
          <div class="admin-actions">
            <a href="admin-kegiatan-detail.php" class="btn btn-light border" id="tombolKembali">Kembali ke Detail</a>
            <button type="button" class="btn btn-outline-primary" id="btnSemuaHadir">Tandai Semua Hadir</button>
            <button type="button" class="btn btn-primary" id="tombolTambahPeserta">+ Tambah Peserta</button>
          </div>
        </div>
        <div class="alert alert-secondary" id="catatanNonaktif" hidden role="note">Kehadiran baru dapat diisi saat kegiatan berlangsung atau sudah selesai.</div>

        <section class="row row-cols-5 g-3 admin-section" aria-label="Ringkasan kehadiran"><div class="col"><div class="card stat-card h-100"><div class="card-body"><div class="stat-label">Hadir</div><div class="stat-value" id="ringkas-hadir">0</div></div></div></div><div class="col"><div class="card stat-card h-100"><div class="card-body"><div class="stat-label">Izin</div><div class="stat-value" id="ringkas-izin">0</div></div></div></div><div class="col"><div class="card stat-card h-100"><div class="card-body"><div class="stat-label">Sakit</div><div class="stat-value" id="ringkas-sakit">0</div></div></div></div><div class="col"><div class="card stat-card h-100"><div class="card-body"><div class="stat-label">Alpha</div><div class="stat-value" id="ringkas-alpha">0</div></div></div></div><div class="col"><div class="card stat-card h-100"><div class="card-body"><div class="stat-label">Belum diisi</div><div class="stat-value" id="ringkas-belum">0</div></div></div></div></section>

        <section class="card admin-section" aria-labelledby="judulPeserta">
          <div class="app-card-header app-card-header-lg">
            <h2 class="app-card-title" id="judulPeserta">Daftar Peserta</h2>
            <span class="text-muted-app">Tingkat kehadiran: <strong id="persenHadir">–</strong></span>
          </div>
          <form class="filter-admin filter-kehadiran" id="formCari" role="search" action="#" aria-label="Cari dan filter peserta">
            <div><label for="cariPeserta" class="form-label">Cari peserta</label><input type="search" class="form-control" id="cariPeserta" placeholder="Nama atau email" autocomplete="off"></div>
            <div><label for="filterStatus" class="form-label">Status kehadiran</label><select class="form-select" id="filterStatus"><option value="">Semua status</option><option value="hadir">Hadir</option><option value="izin">Izin</option><option value="sakit">Sakit</option><option value="alpha">Alpha</option><option value="belum">Belum diisi</option></select></div>
            <button type="submit" class="btn btn-primary">Cari</button>
            <button type="button" class="btn btn-light border" id="btnReset">Reset</button>
          </form>
          <div class="tabel-wrap">
            <div class="table-responsive">
              <table class="table table-hover table-admin align-middle table-peserta">
                <caption class="visually-hidden">Peserta dan kehadiran kegiatan</caption>
                <colgroup><col style="width:7%"><col style="width:24%"><col style="width:14%"><col style="width:25%"><col style="width:18%"><col style="width:12%"></colgroup>
                <thead><tr><th scope="col">No</th><th scope="col">Nama</th><th scope="col">Peran</th><th scope="col">Email</th><th scope="col">Kehadiran</th><th scope="col">Aksi</th></tr></thead>
                <tbody id="tabelKehadiran"></tbody>
              </table>
            </div>
          </div>
          <div class="tabel-footer"><span id="infoTabel" aria-live="polite"></span></div>
        </section>
      </div>

    </main>
  </div>
  <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <div class="modal-header"><h2 class="modal-title" id="modalHapusJudul">Hapus data?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
      <div class="modal-body"><p class="mb-0" id="modalHapusPesan"></p></div>
      <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button><button type="button" class="btn btn-danger" id="btnKonfirmasiHapus">Hapus</button></div>
    </div></div>
  </div>

  <div class="modal fade" id="modalUbah" tabindex="-1" aria-labelledby="modalUbahJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <div class="modal-header"><h2 class="modal-title" id="modalUbahJudul">Ubah Kehadiran</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
      <div class="modal-body"><p>Peserta: <strong id="ubahNama"></strong></p><fieldset><legend class="form-label">Status kehadiran</legend><div class="form-check mb-2"><input class="form-check-input" type="radio" name="kehadiran" id="r-hadir" value="hadir"><label class="form-check-label" for="r-hadir">Hadir</label></div><div class="form-check mb-2"><input class="form-check-input" type="radio" name="kehadiran" id="r-izin" value="izin"><label class="form-check-label" for="r-izin">Izin</label></div><div class="form-check mb-2"><input class="form-check-input" type="radio" name="kehadiran" id="r-sakit" value="sakit"><label class="form-check-label" for="r-sakit">Sakit</label></div><div class="form-check mb-2"><input class="form-check-input" type="radio" name="kehadiran" id="r-alpha" value="alpha"><label class="form-check-label" for="r-alpha">Alpha</label></div><div class="form-check mb-2"><input class="form-check-input" type="radio" name="kehadiran" id="r-belum" value="belum"><label class="form-check-label" for="r-belum">Belum diisi</label></div></fieldset></div>
      <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button><button type="button" class="btn btn-primary" id="btnSimpanKehadiran">Simpan</button></div>
    </div></div>
  </div>
  <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <div class="modal-header"><h2 class="modal-title" id="modalTambahJudul">Tambah Peserta</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
      <div class="modal-body"><fieldset class="daftar-anggota" id="daftarKandidat"><legend class="visually-hidden">Pilih anggota</legend></fieldset></div>
      <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button><button type="button" class="btn btn-primary" id="btnTambahkan" disabled>Tambahkan</button></div>
    </div></div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/admin.js"></script>
  <script src="../assets/js/data-kehadiran.js"></script>
  <script src="../assets/js/kehadiran.js"></script>
</body>
</html>

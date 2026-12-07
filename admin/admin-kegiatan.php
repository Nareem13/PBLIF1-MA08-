<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kegiatan | Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>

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
          <li class="breadcrumb-item"><a href="admin-dashboard.php">Beranda</a></li>
          <li class="breadcrumb-item active" aria-current="page">Kegiatan</li>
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

      <!-- Page header -->
      <div class="admin-page-header">
        <div>
          <h1 class="page-title">Kegiatan</h1>
          <p class="page-subtitle">Kelola seluruh agenda kegiatan organisasi.</p>
        </div>
        <div class="admin-actions">
          <a href="admin-kegiatan-form.php" class="btn btn-primary">+ Tambah Kegiatan</a>
        </div>
      </div>

      <!-- Filter status (FR-06): jumlah pada pill adalah total seluruh data -->
      <div class="nav nav-pills status-pills" role="group" aria-label="Filter status kegiatan">
        <button type="button" class="nav-link pill-status active" data-pill-status="" aria-pressed="true">Semua<span class="pill-count">38</span></button>
        <button type="button" class="nav-link pill-status" data-pill-status="direncanakan" aria-pressed="false">Direncanakan<span class="pill-count">9</span></button>
        <button type="button" class="nav-link pill-status" data-pill-status="berlangsung" aria-pressed="false">Berlangsung<span class="pill-count">1</span></button>
        <button type="button" class="nav-link pill-status" data-pill-status="selesai" aria-pressed="false">Selesai<span class="pill-count">26</span></button>
        <button type="button" class="nav-link pill-status" data-pill-status="batal" aria-pressed="false">Batal<span class="pill-count">2</span></button>
      </div>

      <!-- Daftar kegiatan -->
      <section class="card admin-section" aria-labelledby="judulDaftar">
        <div class="app-card-header">
          <h2 class="app-card-title" id="judulDaftar">Daftar Kegiatan</h2>
        </div>

        <!-- Filter pencarian (FR-05); status dikirim lewat pill di atas -->
        <form class="filter-admin filter-admin-4" id="formFilter" role="search" aria-label="Cari kegiatan" action="#">
          <input type="hidden" name="status" value="">
          <div>
            <label for="filterCari" class="form-label">Cari kegiatan</label>
            <input type="search" class="form-control" id="filterCari" name="cari" placeholder="Nama kegiatan">
          </div>
          <div>
            <label for="filterKategori" class="form-label">Kategori</label>
            <select class="form-select" id="filterKategori" name="kategori">
              <option value="" selected>Semua kategori</option>
              <option value="rapat">Rapat</option>
              <option value="pelatihan">Pelatihan</option>
              <option value="sosial">Sosial</option>
              <option value="olahraga">Olahraga</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>
          <div>
            <label for="filterTanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" id="filterTanggal" name="tanggal">
          </div>
          <div>
            <label for="filterPic" class="form-label">PIC</label>
            <select class="form-select" id="filterPic" name="pic">
              <option value="" selected>Semua PIC</option>
              <option value="Zaka">Zaka</option>
              <option value="Rival">Rival</option>
              <option value="Elmova">Elmova</option>
              <option value="Aprido">Aprido</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary">Cari</button>
          <button type="reset" class="btn btn-light border">Reset</button>
        </form>

        <!-- Tabel -->
        <div class="tabel-wrap">
          <div class="table-responsive">
            <table class="table table-hover table-admin align-middle">
              <caption class="visually-hidden">Daftar seluruh kegiatan</caption>
              <colgroup>
                <col style="width: 22.6%"><col style="width: 10.1%"><col style="width: 14.6%"><col style="width: 14.6%">
                <col style="width: 11.9%"><col style="width: 6.4%"><col style="width: 11%"><col style="width: 8.8%">
              </colgroup>
              <thead>
                <tr>
                  <th scope="col">Nama kegiatan</th><th scope="col">Kategori</th><th scope="col">Tanggal &amp; jam</th>
                  <th scope="col">Lokasi</th><th scope="col">PIC</th><th scope="col">Peserta</th>
                  <th scope="col">Status</th><th scope="col">Aksi</th>
                </tr>
              </thead>
              <tbody id="tabelKegiatan">
              <tr data-baris data-kategori="rapat" data-status="berlangsung" data-pic="Zaka" data-tanggal="2026-10-18">
                <td class="td-nama">Rapat Koordinasi Bulanan</td>
                <td>Rapat</td>
                <td>18 Okt 2026, 19.00</td>
                <td>Sekretariat</td>
                <td>Zaka</td>
                <td>24</td>
                <td><span class="badge rounded-pill status-badge bg-primary-subtle text-primary-emphasis">Berlangsung</span></td>
                <td>
                  <div class="aksi">
                    <a class="btn-icon" href="admin-kegiatan-detail.php?id=1" aria-label="Lihat detail Rapat Koordinasi Bulanan"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
                    <a class="btn-icon" href="admin-kegiatan-form.php?id=1" aria-label="Ubah Rapat Koordinasi Bulanan"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i></a>
                    <button type="button" class="btn-icon" data-hapus data-jenis="kegiatan" data-nama="Rapat Koordinasi Bulanan" aria-label="Hapus Rapat Koordinasi Bulanan"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                  </div>
                </td>
              </tr>
              <tr data-baris data-kategori="pelatihan" data-status="direncanakan" data-pic="Rival" data-tanggal="2026-10-21">
                <td class="td-nama">Pelatihan Dasar Organisasi</td>
                <td>Pelatihan</td>
                <td>21 Okt 2026, 09.00</td>
                <td>Aula Lt. 2</td>
                <td>Rival</td>
                <td>30</td>
                <td><span class="badge rounded-pill status-badge bg-info-subtle text-info-emphasis">Direncanakan</span></td>
                <td>
                  <div class="aksi">
                    <a class="btn-icon" href="admin-kegiatan-detail.php?id=2" aria-label="Lihat detail Pelatihan Dasar Organisasi"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
                    <a class="btn-icon" href="admin-kegiatan-form.php?id=2" aria-label="Ubah Pelatihan Dasar Organisasi"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i></a>
                    <button type="button" class="btn-icon" data-hapus data-jenis="kegiatan" data-nama="Pelatihan Dasar Organisasi" aria-label="Hapus Pelatihan Dasar Organisasi"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                  </div>
                </td>
              </tr>
              <tr data-baris data-kategori="sosial" data-status="batal" data-pic="Elmova" data-tanggal="2026-10-27">
                <td class="td-nama">Kerja Bakti Lingkungan</td>
                <td>Sosial</td>
                <td>27 Okt 2026, 07.00</td>
                <td>Lingkungan RW 05</td>
                <td>Elmova</td>
                <td>0</td>
                <td><span class="badge rounded-pill status-badge bg-danger-subtle text-danger-emphasis">Batal</span></td>
                <td>
                  <div class="aksi">
                    <a class="btn-icon" href="admin-kegiatan-detail.php?id=4" aria-label="Lihat detail Kerja Bakti Lingkungan"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
                    <a class="btn-icon" href="admin-kegiatan-form.php?id=4" aria-label="Ubah Kerja Bakti Lingkungan"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i></a>
                    <button type="button" class="btn-icon" data-hapus data-jenis="kegiatan" data-nama="Kerja Bakti Lingkungan" aria-label="Hapus Kerja Bakti Lingkungan"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                  </div>
                </td>
              </tr>
              <tr data-baris data-kategori="pelatihan" data-status="selesai" data-pic="Rival" data-tanggal="2026-10-10">
                <td class="td-nama">Seminar Kepemimpinan</td>
                <td>Pelatihan</td>
                <td>10 Okt 2026, 13.00</td>
                <td>Aula Lt. 2</td>
                <td>Rival</td>
                <td>42</td>
                <td><span class="badge rounded-pill status-badge bg-success-subtle text-success-emphasis">Selesai</span></td>
                <td>
                  <div class="aksi">
                    <a class="btn-icon" href="admin-kegiatan-detail.php?id=6" aria-label="Lihat detail Seminar Kepemimpinan"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
                    <a class="btn-icon" href="admin-kegiatan-form.php?id=6" aria-label="Ubah Seminar Kepemimpinan"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i></a>
                    <button type="button" class="btn-icon" data-hapus data-jenis="kegiatan" data-nama="Seminar Kepemimpinan" aria-label="Hapus Seminar Kepemimpinan"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                  </div>
                </td>
              </tr>
                <tr id="barisKosong" class="tabel-kosong" hidden>
                  <td colspan="8">Belum ada kegiatan yang cocok</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination -->
        <div class="tabel-footer">
          <span id="infoJumlah">Menampilkan 1–8 dari 38 kegiatan</span>
          <nav aria-label="Navigasi halaman">
            <ul class="pagination">
              <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true" aria-label="Halaman sebelumnya">&lsaquo;</a></li>
              <li class="page-item active" aria-current="page"><a class="page-link" href="#">1</a></li>
              <li class="page-item"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">3</a></li>
              <li class="page-item"><a class="page-link" href="#" aria-label="Halaman berikutnya">&rsaquo;</a></li>
            </ul>
          </nav>
        </div>
      </section>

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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/admin.js"></script>
  <script src="../assets/js/kegiatan-filter.js"></script>
</body>
</html>
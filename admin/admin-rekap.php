<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rekap Kegiatan | Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>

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
        <li><a class="sidebar-link" href="admin-kegiatan.php"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i>Kegiatan</a></li>
        <li><a class="sidebar-link" href="admin-kategori.php"><i class="fa-solid fa-tags" aria-hidden="true"></i>Kategori</a></li>
        <li><a class="sidebar-link" href="admin-anggota.php"><i class="fa-solid fa-users" aria-hidden="true"></i>Anggota &amp; Pengurus</a></li>
        <li><a class="sidebar-link active" href="admin-rekap.php" aria-current="page"><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Rekap</a></li>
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
          <li class="breadcrumb-item active" aria-current="page" id="crumbAktif">Rekap</li>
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

      <div class="admin-page-header">
        <div>
          <h1 class="page-title">Rekap Kegiatan</h1>
          <p class="page-subtitle">Ringkasan jumlah kegiatan dan peserta per periode.</p>
        </div>
        <div class="admin-actions">
          <a href="admin-rekap-kehadiran.php" class="btn btn-outline-primary">Rekap Kehadiran</a>
          <span class="tombol-nonaktif-wrap" id="wrapPdf"><button type="button" class="btn btn-light border" id="btnPdf">Ekspor PDF</button></span>
          <span class="tombol-nonaktif-wrap" id="wrapExcel"><button type="button" class="btn btn-primary" id="btnExcel">Ekspor Excel</button></span>
        </div>
      </div>

      <!-- Filter periode: diterapkan lewat tombol Terapkan -->
      <section class="card admin-section" aria-labelledby="judulFilter">
        <div class="app-card-header">
          <h2 class="app-card-title" id="judulFilter">Filter Periode</h2>
        </div>
        <form class="filter-admin filter-rekap" id="formRekap" action="#" novalidate>
          <div>
            <span class="form-label d-block" id="labelJenis">Jenis periode</span>
            <div class="segmented segmented-lg" role="radiogroup" aria-labelledby="labelJenis">
              <input type="radio" class="btn-check" name="jenis" id="jenisBulan" value="bulan" checked>
              <label for="jenisBulan">Bulan</label>
              <input type="radio" class="btn-check" name="jenis" id="jenisTriwulan" value="triwulan">
              <label for="jenisTriwulan">Triwulan</label>
              <input type="radio" class="btn-check" name="jenis" id="jenisTahun" value="tahun">
              <label for="jenisTahun">Tahun</label>
            </div>
          </div>
          <div>
            <label for="filterTahun" class="form-label">Tahun</label>
            <select class="form-select" id="filterTahun" name="tahun">
              <option value="2026" selected>2026</option>
              <option value="2025">2025</option>
            </select>
          </div>
          <div>
            <label for="filterDari" class="form-label">Dari bulan</label>
            <select class="form-select" id="filterDari" name="dari">
                <option value="0">Januari</option>
                <option value="1">Februari</option>
                <option value="2">Maret</option>
                <option value="3">April</option>
                <option value="4" selected>Mei</option>
                <option value="5">Juni</option>
                <option value="6">Juli</option>
                <option value="7">Agustus</option>
                <option value="8">September</option>
                <option value="9">Oktober</option>
                <option value="10">November</option>
                <option value="11">Desember</option>
            </select>
          </div>
          <div>
            <label for="filterSampai" class="form-label">Sampai bulan</label>
            <select class="form-select" id="filterSampai" name="sampai" aria-describedby="sampaiFeedback">
                <option value="0">Januari</option>
                <option value="1">Februari</option>
                <option value="2">Maret</option>
                <option value="3">April</option>
                <option value="4">Mei</option>
                <option value="5">Juni</option>
                <option value="6">Juli</option>
                <option value="7">Agustus</option>
                <option value="8">September</option>
                <option value="9" selected>Oktober</option>
                <option value="10">November</option>
                <option value="11">Desember</option>
            </select>
            <div class="invalid-feedback" id="sampaiFeedback">Bulan akhir tidak boleh sebelum bulan awal.</div>
          </div>
          <div>
            <label for="filterKategori" class="form-label">Kategori</label>
            <select class="form-select" id="filterKategori" name="kategori">
              <option value="" selected>Semua kategori</option>
                <option value="Rapat">Rapat</option>
                <option value="Pelatihan">Pelatihan</option>
                <option value="Sosial">Sosial</option>
                <option value="Olahraga">Olahraga</option>
                <option value="Lainnya">Lainnya</option>
                <option value="Keagamaan">Keagamaan</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary" id="btnTerapkan">Terapkan</button>
        </form>
      </section>

      <p class="visually-hidden" role="status" id="statusRekap"></p>

      <!-- Ringkasan -->
      <section class="row row-cols-4 g-3 admin-section" aria-label="Ringkasan rekap">
        <div class="col"><div class="card stat-card h-100"><div class="card-body">
          <div class="stat-label">Total Kegiatan</div><div class="stat-value" id="statKegiatan">38</div><div class="stat-caption" id="capKegiatan">Mei &ndash; Okt 2026</div>
        </div></div></div>
        <div class="col"><div class="card stat-card h-100"><div class="card-body">
          <div class="stat-label">Total Peserta</div><div class="stat-value" id="statPeserta">412</div><div class="stat-caption">Keikutsertaan</div>
        </div></div></div>
        <div class="col"><div class="card stat-card h-100"><div class="card-body">
          <div class="stat-label">Rata-rata Peserta</div><div class="stat-value" id="statRata">10,8</div><div class="stat-caption">Per kegiatan</div>
        </div></div></div>
        <div class="col"><div class="card stat-card h-100"><div class="card-body">
          <div class="stat-label">Bulan Tersibuk</div><div class="stat-value" id="statSibuk">September</div><div class="stat-caption" id="capSibuk">8 kegiatan</div>
        </div></div></div>
      </section>

      <!-- Grafik -->
      <section class="card admin-section" aria-labelledby="judulGrafik">
        <div class="app-card-header">
          <h2 class="app-card-title" id="judulGrafik">Grafik Rekap</h2>
          <div class="rekap-legend" aria-hidden="true">
            <span><span class="legend-dot legend-kegiatan"></span>Kegiatan</span>
            <span><span class="legend-dot legend-peserta"></span>Peserta</span>
          </div>
        </div>
        <div class="rekap-body">
          <div class="chart-box chart-box-rekap" id="kotakGrafik">
            <canvas id="grafikRekap" role="img" aria-label="Grafik batang jumlah kegiatan dan jumlah peserta per periode. Data lengkap ada pada tabel Rekap di bawah grafik."></canvas>
          </div>
          <p class="rekap-kosong" id="grafikPesan" hidden></p>
        </div>
      </section>

      <!-- Tabel -->
      <section class="card admin-section" aria-labelledby="judulTabel">
        <div class="app-card-header">
          <h2 class="app-card-title" id="judulTabel">Rekap per Bulan</h2>
        </div>
        <div class="tabel-wrap tabel-wrap-pendaftar">
          <div class="table-responsive">
            <table class="table table-hover table-admin table-rekap align-middle">
              <caption class="visually-hidden" id="captionRekap">Rekap kegiatan per bulan</caption>
              <colgroup><col style="width: 30%"><col style="width: 20%"><col style="width: 20%"><col style="width: 30%"></colgroup>
              <thead>
                <tr><th scope="col">Periode</th><th scope="col">Jumlah kegiatan</th><th scope="col">Jumlah peserta</th><th scope="col">Rata-rata peserta per kegiatan</th></tr>
              </thead>
              <tbody id="tabelRekap"></tbody>
              <tfoot id="totalRekap">
                <tr class="baris-total"><th scope="row">Total</th><td id="totKegiatan">38</td><td id="totPeserta">412</td><td id="totRata">10,8</td></tr>
              </tfoot>
            </table>
          </div>
        </div>
      </section>

    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.js"></script>
  <script src="../assets/js/admin.js"></script>
  <script src="../assets/js/rekap.js"></script>
</body>
</html>
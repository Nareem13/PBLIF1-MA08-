<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rekap Kehadiran | Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link href="../assets/css/admin.css" rel="stylesheet">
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
        <li><a class="sidebar-link" href="admin-kegiatan.php"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i>Kegiatan</a></li>
        <li><a class="sidebar-link" href="admin-kategori.php"><i class="fa-solid fa-tags" aria-hidden="true"></i>Kategori</a></li>
        <li><a class="sidebar-link" href="admin-anggota.php"><i class="fa-solid fa-users" aria-hidden="true"></i>Anggota &amp; Pengurus</a></li>
        <li><a class="sidebar-link" href="admin-rekap.php"><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Rekap</a></li>
        <li><a class="sidebar-link active" href="admin-rekap-kehadiran.php" aria-current="page"><i class="fa-solid fa-clipboard-user" aria-hidden="true"></i>Rekap Kehadiran</a></li>
      </ul>
    </nav>
    <ul class="sidebar-menu sidebar-logout">
      <li><a class="sidebar-link" href="../index.php"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Keluar</a></li>
    </ul>
  </aside>
  <div class="admin-main">
    <header class="admin-topbar">
      <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="admin-dashboard.php">Beranda</a></li><li class="breadcrumb-item active" aria-current="page">Rekap Kehadiran</li></ol></nav>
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

      <div class="admin-page-header">
        <div><h1 class="page-title">Rekap Kehadiran</h1><p class="page-subtitle">Rekapitulasi peserta dan kehadiran per kegiatan dan per peserta.</p></div>
        <div class="admin-actions"><button type="button" class="btn btn-light border" data-ekspor>Ekspor PDF</button><button type="button" class="btn btn-primary" data-ekspor>Ekspor Excel</button></div>
      </div>
      <section class="card admin-section" aria-labelledby="judulFilter">
        <div class="app-card-header"><h2 class="app-card-title" id="judulFilter">Filter</h2></div>
        <form class="filter-admin filter-rkh" id="formFilter" action="#">
          <div><label for="cariRekap" class="form-label">Cari nama</label><input type="search" class="form-control" id="cariRekap" placeholder="Nama kegiatan atau peserta" autocomplete="off"></div>
          <div><label for="filterBulan" class="form-label">Bulan</label><select class="form-select" id="filterBulan"><option value="">Semua bulan</option><option value="8">September 2026</option><option value="9">Oktober 2026</option></select></div>
          <div><label for="filterKategori" class="form-label">Kategori</label><select class="form-select" id="filterKategori"><option value="">Semua kategori</option><option>Rapat</option><option>Pelatihan</option><option>Sosial</option><option>Olahraga</option></select></div>
          <button type="submit" class="btn btn-primary">Terapkan</button>
          <button type="button" class="btn btn-light border" id="btnResetRekap">Reset</button>
        </form>
      </section>
      <p class="visually-hidden" role="status" id="statusRekap"></p>
      <section class="row row-cols-4 g-3 admin-section" aria-label="Ringkasan rekap kehadiran"><div class="col"><div class="card stat-card h-100"><div class="card-body"><div class="stat-label">Kegiatan</div><div class="stat-value" id="statKegiatan">0</div><div class="stat-caption">Sesuai filter</div></div></div></div><div class="col"><div class="card stat-card h-100"><div class="card-body"><div class="stat-label">Total Keikutsertaan</div><div class="stat-value" id="statPeserta">0</div><div class="stat-caption">Peserta × kegiatan</div></div></div></div><div class="col"><div class="card stat-card h-100"><div class="card-body"><div class="stat-label">Total Hadir</div><div class="stat-value" id="statHadir">0</div><div class="stat-caption">Kehadiran tercatat</div></div></div></div><div class="col"><div class="card stat-card h-100"><div class="card-body"><div class="stat-label">% Kehadiran</div><div class="stat-value" id="statPersen">0</div><div class="stat-caption">Tidak termasuk belum diisi</div></div></div></div></section>
      <section class="card admin-section" aria-labelledby="judulTabel">
        <div class="app-card-header"><h2 class="app-card-title" id="judulTabel">Rekap Kehadiran</h2></div>
        <ul class="nav nav-tabs px-3" role="tablist">
          <li class="nav-item" role="presentation"><button class="nav-link active" id="tabKegTab" data-bs-toggle="tab" data-bs-target="#tabKeg" type="button" role="tab" aria-controls="tabKeg" aria-selected="true">Per Kegiatan</button></li>
          <li class="nav-item" role="presentation"><button class="nav-link" id="tabPesTab" data-bs-toggle="tab" data-bs-target="#tabPes" type="button" role="tab" aria-controls="tabPes" aria-selected="false">Per Peserta</button></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane fade show active" id="tabKeg" role="tabpanel" aria-labelledby="tabKegTab" tabindex="0"><div class="tabel-wrap tabel-wrap-pendaftar"><div class="table-responsive">
              <table class="table table-hover table-admin table-rekap align-middle">
                <caption class="visually-hidden">Rekap kehadiran per kegiatan</caption>
                <thead><tr><th scope="col">Kegiatan</th><th scope="col">Peserta</th><th scope="col">Hadir</th><th scope="col">Izin</th><th scope="col">Sakit</th><th scope="col">Alpha</th><th scope="col">Belum diisi</th><th scope="col">% Hadir</th></tr></thead>
                <tbody id="tbodyKegiatan"></tbody><tfoot id="tfootKegiatan"></tfoot>
              </table></div></div></div>
          <div class="tab-pane fade" id="tabPes" role="tabpanel" aria-labelledby="tabPesTab" tabindex="0"><div class="tabel-wrap tabel-wrap-pendaftar"><div class="table-responsive">
              <table class="table table-hover table-admin table-rekap align-middle">
                <caption class="visually-hidden">Rekap kehadiran per peserta</caption>
                <thead><tr><th scope="col">Peserta</th><th scope="col">Peserta</th><th scope="col">Hadir</th><th scope="col">Izin</th><th scope="col">Sakit</th><th scope="col">Alpha</th><th scope="col">Belum diisi</th><th scope="col">% Hadir</th></tr></thead>
                <tbody id="tbodyPeserta"></tbody><tfoot id="tfootPeserta"></tfoot>
              </table></div></div></div>
        </div>
      </section>

    </main>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/admin.js"></script>
  <script src="../assets/js/data-kehadiran.js"></script>
  <script src="../assets/js/rekap-kehadiran.js"></script>
</body>
</html>

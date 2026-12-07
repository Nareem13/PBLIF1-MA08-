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

      <?php if (($_GET['pesan'] ?? '') === 'tambah') : ?>
        <div class="alert alert-success" role="status">Kegiatan berhasil ditambahkan.</div>
      <?php elseif (($_GET['pesan'] ?? '') === 'edit') : ?>
        <div class="alert alert-success" role="status">Perubahan kegiatan berhasil disimpan.</div>
      <?php elseif (($_GET['pesan'] ?? '') === 'hapus') : ?>
        <div class="alert alert-success" role="status">Kegiatan berhasil dihapus.</div>
      <?php elseif (($_GET['pesan'] ?? '') === 'terkait') : ?>
        <div class="alert alert-warning" role="alert">Kegiatan tidak dapat dihapus karena masih memiliki data terkait.</div>
      <?php elseif (($_GET['pesan'] ?? '') === 'tidak-ditemukan') : ?>
        <div class="alert alert-warning" role="alert">Kegiatan tidak ditemukan atau sudah dihapus.</div>
      <?php elseif (($_GET['pesan'] ?? '') === 'gagal') : ?>
        <div class="alert alert-danger" role="alert">Kegiatan gagal diproses. Periksa kembali data dan coba lagi.</div>
      <?php endif; ?>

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

      <?php
      include '../php/koneksi.php';

      $filterCari = isset($_GET['cari']) && is_scalar($_GET['cari']) ? trim((string) $_GET['cari']) : '';
      $filterKategori = isset($_GET['kategori']) && is_scalar($_GET['kategori']) ? trim((string) $_GET['kategori']) : '';
      $filterPic = isset($_GET['pic']) && is_scalar($_GET['pic']) ? trim((string) $_GET['pic']) : '';
      $filterTanggal = isset($_GET['tanggal']) && is_scalar($_GET['tanggal']) ? trim((string) $_GET['tanggal']) : '';
      $filterStatus = isset($_GET['status']) && is_scalar($_GET['status']) ? strtolower(trim((string) $_GET['status'])) : '';
      $filterTidakValid = false;
      $pesanFilter = '';

      $idKategoriFilter = 0;
      if ($filterKategori !== '') {
          if (ctype_digit($filterKategori) && (int) $filterKategori > 0) {
              $idKategoriFilter = (int) $filterKategori;
          } else {
              $filterTidakValid = true;
              $pesanFilter = 'Filter kategori tidak valid.';
          }
      }

      $idPicFilter = 0;
      if ($filterPic !== '') {
          if (ctype_digit($filterPic) && (int) $filterPic > 0) {
              $idPicFilter = (int) $filterPic;
          } else {
              $filterTidakValid = true;
              $pesanFilter = 'Filter PIC tidak valid.';
          }
      }

      if ($filterTanggal !== '') {
          $bagianTanggal = explode('-', $filterTanggal);
          $tanggalValid = count($bagianTanggal) === 3
              && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filterTanggal)
              && checkdate((int) $bagianTanggal[1], (int) $bagianTanggal[2], (int) $bagianTanggal[0]);
          if (!$tanggalValid) {
              $filterTidakValid = true;
              $pesanFilter = 'Filter tanggal tidak valid.';
          }
      }

      $statusValid = ['', 'direncanakan', 'berlangsung', 'selesai', 'batal'];
      if (!in_array($filterStatus, $statusValid, true)) {
          $filterTidakValid = true;
          $pesanFilter = 'Filter status tidak valid.';
          $filterStatus = '';
      }

      $queryKategori = mysqli_query(
          $koneksi,
          'SELECT id_kategori, nama_kategori FROM kategori_kegiatan ORDER BY nama_kategori'
      );
      if (!$queryKategori) {
          die('Gagal mengambil kategori: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
      }
      $kategoriRows = mysqli_fetch_all($queryKategori, MYSQLI_ASSOC);

      $queryPic = mysqli_query(
          $koneksi,
          "SELECT id_anggota, nama FROM anggota WHERE status = 'aktif' ORDER BY nama"
      );
      if (!$queryPic) {
          die('Gagal mengambil data PIC: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
      }
      $picRows = mysqli_fetch_all($queryPic, MYSQLI_ASSOC);

      $jumlahStatus = [
          'direncanakan' => 0,
          'berlangsung' => 0,
          'selesai' => 0,
          'batal' => 0,
      ];
      $queryRingkasan = mysqli_query(
          $koneksi,
          "SELECT COUNT(*) AS semua,
                  SUM(LOWER(status) = 'direncanakan') AS direncanakan,
                  SUM(LOWER(status) = 'berlangsung') AS berlangsung,
                  SUM(LOWER(status) = 'selesai') AS selesai,
                  SUM(LOWER(status) = 'batal') AS batal
           FROM kegiatan"
      );
      if (!$queryRingkasan) {
          die('Gagal mengambil ringkasan kegiatan: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
      }
      $ringkasan = mysqli_fetch_assoc($queryRingkasan);
      $jumlahSemua = (int) $ringkasan['semua'];
      foreach ($jumlahStatus as $statusKey => $jumlah) {
          $jumlahStatus[$statusKey] = (int) ($ringkasan[$statusKey] ?? 0);
      }

      $stmtKegiatan = mysqli_prepare(
          $koneksi,
          'SELECT k.id_kegiatan, k.id_kategori, k.id_pic, k.nama, k.tanggal, k.jam, k.lokasi, k.status,
                  kk.nama_kategori, a.nama AS nama_pic
           FROM kegiatan k
           LEFT JOIN kategori_kegiatan kk ON kk.id_kategori = k.id_kategori
           LEFT JOIN anggota a ON a.id_anggota = k.id_pic
           WHERE (? = \'\' OR k.nama LIKE ?)
             AND (? = 0 OR k.id_kategori = ?)
             AND (? = \'\' OR k.tanggal = ?)
             AND (? = 0 OR k.id_pic = ?)
             AND (? = \'\' OR LOWER(k.status) = ?)
             AND (? = 0)
           ORDER BY k.tanggal ASC, k.jam ASC'
      );
      if (!$stmtKegiatan) {
          die('Gagal menyiapkan pencarian kegiatan: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
      }

      $cariAktif = $filterCari === '' ? '' : '1';
      $polaCari = '%' . $filterCari . '%';
      $kategoriAktif = $idKategoriFilter > 0 ? 1 : 0;
      $tanggalAktif = $filterTanggal;
      $picAktif = $idPicFilter > 0 ? 1 : 0;
      $statusAktif = $filterStatus;
      $filterInvalidAktif = $filterTidakValid ? 1 : 0;
      mysqli_stmt_bind_param(
          $stmtKegiatan,
          'ssiissiissi',
          $cariAktif,
          $polaCari,
          $kategoriAktif,
          $idKategoriFilter,
          $tanggalAktif,
          $filterTanggal,
          $picAktif,
          $idPicFilter,
          $statusAktif,
          $filterStatus,
          $filterInvalidAktif
      );
      if (!mysqli_stmt_execute($stmtKegiatan)) {
          die('Gagal mencari kegiatan: ' . htmlspecialchars(mysqli_stmt_error($stmtKegiatan), ENT_QUOTES, 'UTF-8'));
      }
      $hasilKegiatan = mysqli_stmt_get_result($stmtKegiatan);
      if (!$hasilKegiatan) {
          die('Gagal membaca hasil pencarian: ' . htmlspecialchars(mysqli_stmt_error($stmtKegiatan), ENT_QUOTES, 'UTF-8'));
      }
      $kegiatanRows = mysqli_fetch_all($hasilKegiatan, MYSQLI_ASSOC);
      mysqli_stmt_close($stmtKegiatan);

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
      $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

      $filterParams = [];
      if ($filterCari !== '') {
          $filterParams['cari'] = $filterCari;
      }
      if ($idKategoriFilter > 0) {
          $filterParams['kategori'] = $idKategoriFilter;
      }
      if ($filterTanggal !== '' && !$filterTidakValid) {
          $filterParams['tanggal'] = $filterTanggal;
      }
      if ($idPicFilter > 0) {
          $filterParams['pic'] = $idPicFilter;
      }

      $statusLinks = [];
      $statusPilihan = [
          '' => 'Semua',
          'direncanakan' => 'Direncanakan',
          'berlangsung' => 'Berlangsung',
          'selesai' => 'Selesai',
          'batal' => 'Batal',
      ];
      foreach ($statusPilihan as $nilaiStatus => $labelStatusPilihan) {
          $parameterLink = $filterParams;
          if ($nilaiStatus !== '') {
              $parameterLink['status'] = $nilaiStatus;
          }
          $statusLinks[] = [
              'value' => $nilaiStatus,
              'label' => $labelStatusPilihan,
              'count' => $nilaiStatus === '' ? $jumlahSemua : $jumlahStatus[$nilaiStatus],
              'url' => 'admin-kegiatan.php' . (count($parameterLink) > 0 ? '?' . http_build_query($parameterLink) : ''),
          ];
      }
      ?>

      <!-- Filter status (FR-06): jumlah pada pill adalah total seluruh data -->
      <div class="nav nav-pills status-pills" role="group" aria-label="Filter status kegiatan">
        <?php foreach ($statusLinks as $statusLink) :
            $statusLinkAktif = $filterStatus === $statusLink['value'];
        ?>
          <a class="nav-link pill-status<?php echo $statusLinkAktif ? ' active' : ''; ?>"
             href="<?php echo htmlspecialchars($statusLink['url'], ENT_QUOTES, 'UTF-8'); ?>"
             <?php echo $statusLinkAktif ? 'aria-current="page"' : ''; ?>>
            <?php echo htmlspecialchars($statusLink['label'], ENT_QUOTES, 'UTF-8'); ?><span class="pill-count"><?php echo (int) $statusLink['count']; ?></span>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Daftar kegiatan -->
      <section class="card admin-section" aria-labelledby="judulDaftar">
        <div class="app-card-header">
          <h2 class="app-card-title" id="judulDaftar">Daftar Kegiatan</h2>
        </div>

        <!-- Filter pencarian (FR-05); status dikirim lewat pill di atas -->
        <?php if ($pesanFilter !== '') : ?>
          <div class="alert alert-warning mx-3" role="alert"><?php echo htmlspecialchars($pesanFilter, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <form class="filter-admin filter-admin-4" id="formFilter" role="search" aria-label="Cari kegiatan" action="admin-kegiatan.php" method="get">
          <?php if ($filterStatus !== '') : ?>
            <input type="hidden" name="status" value="<?php echo htmlspecialchars($filterStatus, ENT_QUOTES, 'UTF-8'); ?>">
          <?php endif; ?>
          <div>
            <label for="filterCari" class="form-label">Cari kegiatan</label>
            <input type="search" class="form-control" id="filterCari" name="cari" placeholder="Nama kegiatan" value="<?php echo htmlspecialchars($filterCari, ENT_QUOTES, 'UTF-8'); ?>">
          </div>
          <div>
            <label for="filterKategori" class="form-label">Kategori</label>
            <select class="form-select" id="filterKategori" name="kategori">
              <option value="">Semua kategori</option>
              <?php foreach ($kategoriRows as $kategori) : ?>
                <option value="<?php echo (int) $kategori['id_kategori']; ?>"<?php echo $idKategoriFilter === (int) $kategori['id_kategori'] ? ' selected' : ''; ?>>
                  <?php echo htmlspecialchars((string) $kategori['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="filterTanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" id="filterTanggal" name="tanggal" value="<?php echo htmlspecialchars($filterTanggal, ENT_QUOTES, 'UTF-8'); ?>">
          </div>
          <div>
            <label for="filterPic" class="form-label">PIC</label>
            <select class="form-select" id="filterPic" name="pic">
              <option value="">Semua PIC</option>
              <?php foreach ($picRows as $pic) : ?>
                <option value="<?php echo (int) $pic['id_anggota']; ?>"<?php echo $idPicFilter === (int) $pic['id_anggota'] ? ' selected' : ''; ?>>
                  <?php echo htmlspecialchars((string) $pic['nama'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-primary">Cari</button>
          <a href="admin-kegiatan.php" class="btn btn-light border">Reset</a>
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
              <?php foreach ($kegiatanRows as $kegiatan) :
                  $idKegiatan = (int) $kegiatan['id_kegiatan'];
                  $namaKegiatan = (string) $kegiatan['nama'];
                  $kategoriKegiatan = (string) ($kegiatan['nama_kategori'] ?? '');
                  $picKegiatan = (string) ($kegiatan['nama_pic'] ?? '');
                  $statusKegiatan = strtolower(trim((string) $kegiatan['status']));
                  $statusLabel = $labelStatus[$statusKegiatan] ?? ucfirst($statusKegiatan);
                  $statusClass = $kelasStatus[$statusKegiatan] ?? 'bg-secondary-subtle text-secondary-emphasis';
                  $tanggalTimestamp = strtotime((string) $kegiatan['tanggal']);
                  $tanggalLabel = $tanggalTimestamp
                      ? date('d', $tanggalTimestamp) . ' ' . $namaBulan[(int) date('n', $tanggalTimestamp)] . ' ' . date('Y', $tanggalTimestamp)
                      : (string) $kegiatan['tanggal'];
                  $jam = (string) $kegiatan['jam'];
                  $jamTimestamp = $jam !== '' ? strtotime($jam) : false;
                  $jamLabel = $jamTimestamp ? date('H.i', $jamTimestamp) : $jam;
                  $namaEscaped = htmlspecialchars($namaKegiatan, ENT_QUOTES, 'UTF-8');
              ?>
                <tr data-baris data-kategori="<?php echo (int) $kegiatan['id_kategori']; ?>" data-status="<?php echo htmlspecialchars($statusKegiatan, ENT_QUOTES, 'UTF-8'); ?>" data-pic="<?php echo (int) $kegiatan['id_pic']; ?>" data-tanggal="<?php echo htmlspecialchars((string) $kegiatan['tanggal'], ENT_QUOTES, 'UTF-8'); ?>">
                  <td class="td-nama"><?php echo $namaEscaped; ?></td>
                  <td><?php echo htmlspecialchars($kategoriKegiatan, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($tanggalLabel . ($jamLabel !== '' ? ', ' . $jamLabel : ''), ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) $kegiatan['lokasi'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($picKegiatan, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>&mdash;</td>
                  <td><span class="badge rounded-pill status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?></span></td>
                  <td>
                    <div class="aksi">
                      <a class="btn-icon" href="admin-kegiatan-detail.php?id=<?php echo $idKegiatan; ?>" aria-label="Lihat detail <?php echo $namaEscaped; ?>"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
                      <a class="btn-icon" href="admin-kegiatan-form.php?id=<?php echo $idKegiatan; ?>" aria-label="Ubah <?php echo $namaEscaped; ?>"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i></a>
                      <form action="../php/kegiatan_hapus.php" method="post" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?');">
                        <input type="hidden" name="id_kegiatan" value="<?php echo $idKegiatan; ?>">
                        <button type="submit" class="btn-icon" aria-label="Hapus <?php echo $namaEscaped; ?>"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
                <tr id="barisKosong" class="tabel-kosong" <?php echo count($kegiatanRows) > 0 ? 'hidden' : ''; ?>>
                  <td colspan="8">Belum ada kegiatan yang cocok</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination -->
        <div class="tabel-footer">
          <span id="infoJumlah">Menampilkan <?php echo count($kegiatanRows); ?> dari <?php echo $jumlahSemua; ?> kegiatan</span>
        </div>
      </section>

    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
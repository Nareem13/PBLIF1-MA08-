
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anggota &amp; Pengurus | Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">

    <style>
        /* menu pengguna dibuka dengan CSS, tanpa JavaScript */
        .topbar-right .dropdown:focus-within .dropdown-menu {
            display: block;
            right: 0;
        }

        .d-contents {
            display: contents;
        }
    </style>
</head>

<body class="admin-body">

    <!-- ================= SIDEBAR ================= -->
    <aside class="admin-sidebar" aria-label="Menu admin">

        <a class="sidebar-brand" href="admin-dashboard.html">
            <img src="../assets/img/logo.png" alt="" width="44" height="31">
            <span>Agenda Kegiatan</span>
        </a>

        <nav aria-label="Navigasi admin">
            <ul class="sidebar-menu">
                <li>
                    <a class="sidebar-link" href="admin-dashboard.html">
                        <i class="fa-solid fa-gauge" aria-hidden="true"></i>Dashboard
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="admin-kegiatan.html">
                        <i class="fa-regular fa-calendar-days" aria-hidden="true"></i>Kegiatan
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="admin-kategori.html">
                        <i class="fa-solid fa-tags" aria-hidden="true"></i>Kategori
                    </a>
                </li>
                <li>
                    <a class="sidebar-link active" href="anggota.php" aria-current="page">
                        <i class="fa-solid fa-users" aria-hidden="true"></i>Anggota &amp; Pengurus
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="admin-rekap.html">
                        <i class="fa-solid fa-chart-column" aria-hidden="true"></i>Rekap
                    </a>
                </li>
        <li><a class="sidebar-link" href="admin-rekap-kehadiran.html"><i class="fa-solid fa-clipboard-user" aria-hidden="true"></i>Rekap Kehadiran</a></li>
            </ul>
        </nav>

        <ul class="sidebar-menu sidebar-logout">
            <li>
                <a class="sidebar-link" href="../index.php">
                    <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Keluar
                </a>
            </li>
        </ul>

    </aside>

    <!-- ================= AREA UTAMA ================= -->
    <div class="admin-main">

        <header class="admin-topbar">

            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="admin-dashboard.html">Beranda</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page" id="crumbAktif">
                        Anggota &amp; Pengurus
                    </li>
                </ol>
            </nav>

            <div class="topbar-right">

                <button type="button" class="btn-icon" aria-label="Notifikasi">
                    <i class="fa-regular fa-bell" aria-hidden="true"></i>
                </button>

                <div class="dropdown">
                    <button class="user-menu dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false" aria-label="Menu pengguna Admin Pengurus">

                        <img src="../assets/img/profile.jpg" alt="" class="user-avatar" width="32" height="32">
                        <span class="user-name">Admin Pengurus</span>
                        <i class="fa-solid fa-chevron-down user-chevron" aria-hidden="true"></i>

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="../index.php">
                                <i class="fa-solid fa-right-from-bracket fa-fw me-2" aria-hidden="true"></i>Keluar
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

        </header>

        <main class="admin-content">

            <!-- Page header -->
            <div class="admin-page-header">

                <div>
                    <h1 class="page-title">Anggota &amp; Pengurus</h1>
                    <p class="page-subtitle">
                        Kelola data anggota, pengurus, dan pendaftar baru.
                    </p>
                </div>

                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal" aria-label="Edit">
                    + Tambah Anggota
                </button>

            </div>

            <div class="nav nav-pills status-pills" role="group" aria-label="Filter status anggota">
              <?php
              // menghitung jumlah anggota berdasarkan status
              include '../php/koneksi.php';
              $q_semua   = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM anggota WHERE status = 'aktif' OR status = 'nonaktif'");
              $d_semua   = mysqli_fetch_assoc($q_semua);
              $jml_semua = $d_semua['jumlah'];
              
              // menghitung jumlah aktif anggota berdasarkan status
              $q_aktif   = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM anggota WHERE status = 'aktif'");
              $d_aktif   = mysqli_fetch_assoc($q_aktif);
              $jml_aktif = $d_aktif['jumlah'];

              // menghitung jumlah menunggu anggota berdasarkan status
              $q_menunggu   = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM anggota WHERE status = 'menunggu'");
              $d_menunggu   = mysqli_fetch_assoc($q_menunggu);
              $jml_menunggu = $d_menunggu['jumlah'];

              // Hitung anggota yang nonaktif
              $q_nonaktif   = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM anggota WHERE status = 'nonaktif'");
              $d_nonaktif   = mysqli_fetch_assoc($q_nonaktif);
              $jml_nonaktif = $d_nonaktif['jumlah'];
              

              // url parameter untuk filter status
              $status = isset($_GET['status']) ? $_GET['status'] : '';
              $cari   = isset($_GET['cari'])   ? $_GET['cari']   : '';
              $peran  = isset($_GET['peran'])  ? $_GET['peran']  : '';
              $tahun  = isset($_GET['tahun'])  ? $_GET['tahun']  : '';

              // Cek nilai supaya aman
              if (!in_array($status, ['aktif', 'menunggu', 'nonaktif'])) {
                  $status = '';
              }
              if (!in_array($peran, ['Pengurus', 'Anggota'])) {
                  $peran = '';
              }
              if (!ctype_digit($tahun)) {
                  $tahun = '';
              }
              $cari_aman = mysqli_real_escape_string($koneksi, $cari);

              // Kumpulkan syarat WHERE
              $syarat = [];

              if ($status != '') {
                  $syarat[] = "status = '$status'";
              } else {
                  $syarat[] = "status IN ('aktif', 'nonaktif')";
              }
              if ($cari != '') {
                  $syarat[] = "(nama LIKE '%$cari_aman%' OR email LIKE '%$cari_aman%')";
              }
              if ($peran != '') {
                  $syarat[] = "peran = '$peran'";
              }
              if ($tahun != '') {
                  $syarat[] = "YEAR(tanggal_bergabung) = $tahun";
              }

              // Susun query
              $whereSql = '';
              if (count($syarat) > 0) {
                  $whereSql = " WHERE " . implode(" AND ", $syarat);
              }

              $limit = 10;
              $page = isset($_GET['page']) && ctype_digit($_GET['page']) ? (int) $_GET['page'] : 1;
              $countQuery = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota" . $whereSql);
              $totalAnggota = (int) mysqli_fetch_assoc($countQuery)['total'];
              $totalHalaman = max(1, (int) ceil($totalAnggota / $limit));
              $page = min(max($page, 1), $totalHalaman);
              $offset = ($page - 1) * $limit;
              $awalAnggota = $totalAnggota > 0 ? $offset + 1 : 0;
              $akhirAnggota = min($offset + $limit, $totalAnggota);

              $sql = "SELECT * FROM anggota" . $whereSql . " LIMIT $limit OFFSET $offset";
              $parameterHalaman = array_filter([
                  'status' => $status,
                  'cari' => $cari,
                  'peran' => $peran,
                  'tahun' => $tahun,
              ], function ($nilai) {
                  return $nilai !== '';
              });
              ?>



                <a class="nav-link pill-status <?php if ($status == '') echo 'active'; ?>" href="anggota.php?status=">
                    Semua<span class="pill-count"><?php echo $jml_semua; ?></span>
                </a>

                <a class="nav-link pill-status <?php if ($status == 'aktif') echo 'active'; ?>" href="anggota.php?status=aktif">
                    Aktif<span class="pill-count"><?php echo $jml_aktif; ?></span>
                </a>

                <a class="nav-link pill-status <?php if ($status == 'menunggu') echo 'active'; ?>" href="anggota.php?status=menunggu">
                    Menunggu persetujuan<span class="pill-count"><?php echo $jml_menunggu; ?></span>
                </a>

                <a class="nav-link pill-status <?php if ($status == 'nonaktif') echo 'active'; ?> " href="anggota.php?status=nonaktif">
                    Nonaktif<span class="pill-count"><?php echo $jml_nonaktif; ?></span>
                </a>

            </div>

            <!-- ===== Panel: daftar anggota ===== -->
            <section class="card admin-section" id="panelDaftar" aria-labelledby="judulDaftar">

                <div class="app-card-header">
                    <h2 class="app-card-title" id="judulDaftar">Daftar Anggota</h2>
                </div>

                <form class="filter-admin filter-admin-3" id="formFilter" role="search"
                    aria-label="Cari anggota" action="anggota.php" method="get">
                    <?php if ($status !== ''): ?>
                        <input type="hidden" name="status" value="<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>

                    <div>
                        <label for="filterCari" class="form-label">Cari anggota</label>
                        <input type="search" class="form-control" id="filterCari" name="cari"
                            value="<?php echo htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nama atau email">
                    </div>

                    <div>
                        <label for="filterPeran" class="form-label">Peran</label>
                        <select class="form-select" id="filterPeran" name="peran">
                            <option value=""<?php echo $peran === '' ? ' selected' : ''; ?>>Semua peran</option>
                            <option value="Pengurus"<?php echo $peran === 'Pengurus' ? ' selected' : ''; ?>>Pengurus</option>
                            <option value="Anggota"<?php echo $peran === 'Anggota' ? ' selected' : ''; ?>>Anggota</option>
                        </select>
                    </div>

                    <div>
                        <label for="filterTahun" class="form-label">Tanggal bergabung</label>
                        <select class="form-select" id="filterTahun" name="tahun">
                            <option value=""<?php echo $tahun === '' ? ' selected' : ''; ?>>Semua tanggal</option>
                            <option value="2026"<?php echo $tahun === '2026' ? ' selected' : ''; ?>>Tahun 2026</option>
                            <option value="2025"<?php echo $tahun === '2025' ? ' selected' : ''; ?>>Tahun 2025</option>
                            <option value="2024"<?php echo $tahun === '2024' ? ' selected' : ''; ?>>Tahun 2024</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="anggota.php" class="btn btn-light border">Reset</a>

                </form>

                <div class="tabel-wrap">

                    <div class="table-responsive">
                        <table class="table table-hover table-admin align-middle">

                            <caption class="visually-hidden">
                                Daftar anggota dan pengurus
                            </caption>

                            <colgroup>
                                <col style="width: 31%">
                                <col style="width: 21%">
                                <col style="width: 10%">
                                <col style="width: 13%">
                                <col style="width: 12%">
                                <col style="width: 13%">
                            </colgroup>

                            <thead>
                                <tr>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Peran</th>
                                    <th scope="col">Bergabung</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="tabelAnggota">
                            <?php
                            include '../php/koneksi.php';
                            $query = mysqli_query($koneksi, $sql);
                            $no = 1;
                            while ($data = mysqli_fetch_array($query)) {
                            ?>
                                <tr>
                                    <td class="td-nama"><?php echo $data['nama']; ?></td>
                                    <td><?php echo $data['email']; ?></td>
                                    <td class="td-peran"><?php echo $data['peran']; ?></td>
                                    <td class="td-tanggal"><?php echo $data['tanggal_bergabung']; ?></td>
                                    <td>
                                        <?php
                                        if ($data['status'] == 'aktif') {
                                            echo '<span class="badge rounded-pill status-badge bg-success-subtle text-success-emphasis">Aktif</span>';
                                        } elseif ($data['status'] == 'menunggu') {
                                            echo '<span class="badge rounded-pill status-badge bg-warning-subtle text-warning-emphasis">Menunggu</span>';
                                        } elseif ($data['status'] == 'nonaktif') {
                                            echo '<span class="badge rounded-pill status-badge bg-secondary-subtle text-secondary-emphasis">Nonaktif</span>';
                                        }
                                        ?>
                                    </td>

                                    <td>
                                        <div class="aksi gap-1">
                                            <?php if ($data['status'] === 'menunggu'): ?>
                                                <form action="../php/anggota_setuju.php" method="post" class="d-inline">
                                                    <input type="hidden" name="id" value="<?php echo (int) $data['id']; ?>">
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fa-solid fa-check" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                                <form action="../php/anggota_tolak.php" method="post" class="d-inline" onsubmit="return confirm('Tolak dan hapus anggota ini?');">
                                                    <input type="hidden" name="id" value="<?php echo (int) $data['id']; ?>">
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="fa-solid fa-x" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#lihatModal<?php echo $data['id']; ?>" aria-label="Hapus">
                                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                            </button>

                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $data['id']; ?>" aria-label="Edit">
                                                <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i>
                                            </button>

                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $data['id']; ?>" aria-label="Hapus">
                                                <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                            <?php endif; ?>
                                        </div>

                                        <?php if ($data['status'] !== 'menunggu'): ?>
                                        <!-- Lihat Modal -->
                                        <div class="modal fade" id="lihatModal<?php echo $data['id']; ?>" tabindex="-1" aria-labelledby="lihatModalLabel<?php echo $data['id']; ?>" aria-hidden="true">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h5 class="modal-title" id="lihatModalLabel<?php echo $data['id']; ?>">Lihat Anggota</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body">
                                                  <input type="hidden" name="id" value="<?php echo (int) $data['id']; ?>">
                                                  <div class="mb-3">
                                                    <label for="nama<?php echo $data['id']; ?>" class="form-label">Nama</label>
                                                    <input type="text" class="form-control" id="nama<?php echo $data['id']; ?>" name="nama" value="<?php echo $data['nama']; ?>" disabled>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="email<?php echo $data['id']; ?>" class="form-label">Email</label>
                                                    <input type="email" class="form-control" id="email<?php echo $data['id']; ?>" name="email" value="<?php echo $data['email']; ?>" disabled>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="peran<?php echo $data['id']; ?>" class="form-label">Peran</label>
                                                    <input type="text" class="form-control" id="peran<?php echo $data['id']; ?>" name="peran" value="<?php echo $data['peran']; ?>" disabled>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="status<?php echo $data['id']; ?>" class="form-label">Status</label>
                                                    <input type="text" class="form-control" id="status<?php echo $data['id']; ?>" name="status" value="<?php echo ucfirst($data['status']); ?>" disabled>
                                                  </div>
                                              </div>
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                              </div>
                                            </div>
                                          </div>
                                        </div>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal<?php echo $data['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo $data['id']; ?>" aria-hidden="true">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h5 class="modal-title" id="editModalLabel<?php echo $data['id']; ?>">Edit Anggota</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body">
                                                <form id="editForm<?php echo $data['id']; ?>" action="../php/anggota_edit.php" method="post">
                                                  <input type="hidden" name="id" value="<?php echo (int) $data['id']; ?>">
                                                  <div class="mb-3">
                                                    <label for="nama<?php echo $data['id']; ?>" class="form-label">Nama</label>
                                                    <input type="text" class="form-control" id="nama<?php echo $data['id']; ?>" name="nama" value="<?php echo $data['nama']; ?>" required>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="email<?php echo $data['id']; ?>" class="form-label">Email</label>
                                                    <input type="email" class="form-control" id="email<?php echo $data['id']; ?>" name="email" value="<?php echo $data['email']; ?>" required>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="peran<?php echo $data['id']; ?>" class="form-label">Peran</label>
                                                    <select class="form-select" id="peran<?php echo $data['id']; ?>" name="peran">
                                                      <option value="Pengurus" <?php if ($data['peran'] == 'Pengurus') echo 'selected'; ?>>Pengurus</option>
                                                      <option value="Anggota" <?php if ($data['peran'] == 'Anggota') echo 'selected'; ?>>Anggota</option>
                                                    </select>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="status<?php echo $data['id']; ?>" class="form-label">Status</label>
                                                    <select class="form-select" id="status<?php echo $data['id']; ?>" name="status">
                                                      <option value="aktif" <?php if ($data['status'] == 'aktif') echo 'selected'; ?>>Aktif</option>
                                                      <option value="nonaktif" <?php if ($data['status'] == 'nonaktif') echo 'selected'; ?>>Nonaktif</option>
                                                    </select>
                                                  </div>
                                                </form>
                                              </div>
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" form="editForm<?php echo $data['id']; ?>" name="edit" class="btn btn-primary">Simpan</button>
                                              </div>
                                            </div>
                                          </div>
                                        </div>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal<?php echo $data['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $data['id']; ?>" aria-hidden="true">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel<?php echo $data['id']; ?>">Hapus Anggota</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body">
                                                Apakah Anda yakin ingin menghapus anggota ini?
                                              </div>
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <a href="../php/anggota_hapus.php?id=<?php echo (int) $data['id']; ?>" class="btn btn-danger">Hapus</a>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                            </tbody>

                        </table>
                    </div>

                </div>

                <div class="tabel-footer">
                    <span id="infoAnggota">
                        Menampilkan <?php echo $awalAnggota; ?>&ndash;<?php echo $akhirAnggota; ?> dari <?php echo $totalAnggota; ?> anggota
                    </span>
                    <?php if ($totalHalaman > 1): ?>
                        <nav aria-label="Navigasi halaman anggota">
                            <ul class="pagination pagination-sm">
                                <li class="page-item<?php echo $page <= 1 ? ' disabled' : ''; ?>">
                                    <a class="page-link" href="?<?php echo htmlspecialchars(http_build_query(array_merge($parameterHalaman, ['page' => max(1, $page - 1)])), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Sebelumnya">&laquo;</a>
                                </li>

                                <?php
                                if ($totalHalaman <= 3) {
                                    $halamanAwal = 1;
                                    $halamanAkhir = $totalHalaman;
                                } elseif ($page <= 2) {
                                    $halamanAwal = 1;
                                    $halamanAkhir = 3;
                                } elseif ($page >= $totalHalaman - 1) {
                                    $halamanAwal = $totalHalaman - 2;
                                    $halamanAkhir = $totalHalaman;
                                } else {
                                    $halamanAwal = $page - 1;
                                    $halamanAkhir = $page + 1;
                                }
                                if ($halamanAwal > 1):
                                ?>
                                    <li class="page-item disabled" aria-hidden="true">
                                        <span class="page-link">&hellip;</span>
                                    </li>
                                <?php endif; ?>

                                <?php for ($nomorHalaman = $halamanAwal; $nomorHalaman <= $halamanAkhir; $nomorHalaman++): ?>
                                    <li class="page-item<?php echo $nomorHalaman === $page ? ' active' : ''; ?>">
                                        <a class="page-link" href="?<?php echo htmlspecialchars(http_build_query(array_merge($parameterHalaman, ['page' => $nomorHalaman])), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $nomorHalaman === $page ? ' aria-current="page"' : ''; ?>>
                                            <?php echo $nomorHalaman; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($halamanAkhir < $totalHalaman): ?>
                                    <li class="page-item disabled" aria-hidden="true">
                                        <span class="page-link">&hellip;</span>
                                    </li>
                                <?php endif; ?>

                                <li class="page-item<?php echo $page >= $totalHalaman ? ' disabled' : ''; ?>">
                                    <a class="page-link" href="?<?php echo htmlspecialchars(http_build_query(array_merge($parameterHalaman, ['page' => min($totalHalaman, $page + 1)])), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Berikutnya">&raquo;</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>

            </section>

        </main>

    </div>

    <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="tambahModalLabel">Tambah Anggota</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="tambahForm" action="../php/anggota_tambah.php" method="post">
              <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
              </div>
              <div class="mb-3">
                <label for="peran" class="form-label">Peran</label>
                <select class="form-select" id="peran" name="peran">
                  <option value="Pengurus">Pengurus</option>
                  <option value="Anggota">Anggota</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                  <option value="aktif">Aktif</option>
                  <option value="menunggu">Menunggu</option>
                  <option value="nonaktif">Nonaktif</option>
                </select>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" form="tambahForm" name="tambah" class="btn btn-primary">Simpan</button>
          </div>
        </div>
      </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

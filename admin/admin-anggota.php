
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

        <a class="sidebar-brand" href="admin-dashboard.php">
            <img src="../assets/img/logo.png" alt="" width="44" height="31">
            <span>Agenda Kegiatan</span>
        </a>

        <nav aria-label="Navigasi admin">
            <ul class="sidebar-menu">
                <li>
                    <a class="sidebar-link" href="admin-dashboard.php">
                        <i class="fa-solid fa-gauge" aria-hidden="true"></i>Dashboard
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="admin-kegiatan.php">
                        <i class="fa-regular fa-calendar-days" aria-hidden="true"></i>Kegiatan
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="admin-kategori.php">
                        <i class="fa-solid fa-tags" aria-hidden="true"></i>Kategori
                    </a>
                </li>
                <li>
                    <a class="sidebar-link active" href="admin-anggota.php" aria-current="page">
                        <i class="fa-solid fa-users" aria-hidden="true"></i>Anggota &amp; Pengurus
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="admin-rekap.php">
                        <i class="fa-solid fa-chart-column" aria-hidden="true"></i>Rekap
                    </a>
                </li>
        <li><a class="sidebar-link" href="admin-rekap-kehadiran.php"><i class="fa-solid fa-clipboard-user" aria-hidden="true"></i>Rekap Kehadiran</a></li>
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
                        <a href="admin-dashboard.php">Beranda</a>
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
                        Kelola data anggota dan pengurus.
                    </p>
                </div>

                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal" aria-label="Edit">
                    + Tambah Anggota
                </button>

            </div>

            <?php
            include '../php/koneksi.php';

            // pesan hasil aksi (tambah, ubah, hapus)
            $daftarPesan = [
                'tambah'  => 'Anggota berhasil ditambahkan.',
                'edit'    => 'Anggota berhasil diperbarui.',
                'hapus'   => 'Anggota berhasil dihapus.',
                'dipakai' => 'Anggota tidak bisa dihapus karena masih menjadi PIC kegiatan.',
                'nim_ada' => 'NIM sudah dipakai anggota lain.',
                'email_ada' => 'Email sudah dipakai anggota lain.',
                'gagal'   => 'Aksi gagal dijalankan. Periksa isian Anda.',
            ];
            $kunciPesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';
            $pesan = isset($daftarPesan[$kunciPesan]) ? $daftarPesan[$kunciPesan] : '';

            // parameter filter dari URL
            $cari    = isset($_GET['cari'])    ? trim($_GET['cari']) : '';
            $peran   = isset($_GET['peran'])   ? $_GET['peran']      : '';
            $tahun   = isset($_GET['tahun'])   ? $_GET['tahun']      : '';
            $status  = isset($_GET['status'])  ? $_GET['status']     : '';

            if (!in_array($peran, ['Pengurus', 'Anggota'])) {
                $peran = '';
            }
            if (!ctype_digit($tahun)) {
                $tahun = '';
            }
            if (!in_array($status, ['', 'aktif', 'menunggu', 'nonaktif'], true)) {
                $status = '';
            }
            $cari_aman    = mysqli_real_escape_string($koneksi, $cari);

            // Kumpulkan syarat WHERE
            $syarat = [];
            if ($cari != '') {
                $syarat[] = "(nama LIKE '%$cari_aman%' OR email LIKE '%$cari_aman%' OR nim LIKE '%$cari_aman%')";
            }
            if ($peran != '') {
                $syarat[] = "peran = '$peran'";
            }
            if ($tahun != '') {
                $syarat[] = "YEAR(bergabung) = $tahun";
            }

            // Hitungan status mengikuti filter pencarian, peran, dan tahun.
            $whereDasarSql = '';
            if (count($syarat) > 0) {
                $whereDasarSql = " WHERE " . implode(" AND ", $syarat);
            }
            $jumlahStatus = ['aktif' => 0, 'menunggu' => 0, 'nonaktif' => 0];
            $queryStatus = mysqli_query(
                $koneksi,
                "SELECT status, COUNT(*) AS total FROM anggota" . $whereDasarSql . " GROUP BY status"
            );
            while ($barisStatus = mysqli_fetch_assoc($queryStatus)) {
                $kunciStatus = strtolower((string) $barisStatus['status']);
                if (isset($jumlahStatus[$kunciStatus])) {
                    $jumlahStatus[$kunciStatus] = (int) $barisStatus['total'];
                }
            }
            $jumlahSemuaQuery = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota" . $whereDasarSql);
            $jumlahSemua = (int) mysqli_fetch_assoc($jumlahSemuaQuery)['total'];

            if ($status !== '') {
                $syarat[] = "status = '$status'";
            }
            $whereSql = count($syarat) > 0 ? " WHERE " . implode(" AND ", $syarat) : '';

            $limit = 10;
            $page = isset($_GET['page']) && ctype_digit($_GET['page']) ? (int) $_GET['page'] : 1;
            $countQuery = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota" . $whereSql);
            $totalAnggota = (int) mysqli_fetch_assoc($countQuery)['total'];
            $totalHalaman = max(1, (int) ceil($totalAnggota / $limit));
            $page = min(max($page, 1), $totalHalaman);
            $offset = ($page - 1) * $limit;
            $awalAnggota = $totalAnggota > 0 ? $offset + 1 : 0;
            $akhirAnggota = min($offset + $limit, $totalAnggota);

            $sql = "SELECT * FROM anggota" . $whereSql . " ORDER BY id_anggota LIMIT $limit OFFSET $offset";
            $parameterHalaman = array_filter([
                'cari' => $cari,
                'peran' => $peran,
                'tahun' => $tahun,
                'status' => $status,
            ], function ($nilai) {
                return $nilai !== '';
            });
            ?>

            <?php if ($pesan): ?>
                <div class="alert alert-info" role="status"><?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <nav class="nav nav-pills status-pills" aria-label="Filter status anggota">
                <?php
                $parameterFilter = array_filter([
                    'cari' => $cari,
                    'peran' => $peran,
                    'tahun' => $tahun,
                ], function ($nilai) {
                    return $nilai !== '';
                });
                $filterStatus = [
                    '' => ['label' => 'Semua', 'jumlah' => $jumlahSemua],
                    'aktif' => ['label' => 'Aktif', 'jumlah' => $jumlahStatus['aktif']],
                    'menunggu' => ['label' => 'Menunggu persetujuan', 'jumlah' => $jumlahStatus['menunggu']],
                    'nonaktif' => ['label' => 'Nonaktif', 'jumlah' => $jumlahStatus['nonaktif']],
                ];
                foreach ($filterStatus as $nilaiStatus => $infoStatus):
                    $parameterTautan = $parameterFilter;
                    if ($nilaiStatus !== '') {
                        $parameterTautan['status'] = $nilaiStatus;
                    }
                    $aktif = $status === $nilaiStatus;
                ?>
                    <a class="nav-link pill-status<?php echo $aktif ? ' active' : ''; ?>"
                        href="admin-anggota.php<?php echo $parameterTautan ? '?' . htmlspecialchars(http_build_query($parameterTautan), ENT_QUOTES, 'UTF-8') : ''; ?>"
                        <?php echo $aktif ? 'aria-current="page"' : ''; ?>>
                        <?php echo htmlspecialchars($infoStatus['label'], ENT_QUOTES, 'UTF-8'); ?>
                        <span class="pill-count"><?php echo (int) $infoStatus['jumlah']; ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- ===== Panel: daftar anggota ===== -->
            <section class="card admin-section" id="panelDaftar" aria-labelledby="judulDaftar">

                <div class="app-card-header">
                    <h2 class="app-card-title" id="judulDaftar">Daftar Anggota</h2>
                </div>

                <form class="filter-admin filter-admin-3" id="formFilter" role="search"
                    aria-label="Cari anggota" action="admin-anggota.php" method="get">
                    <?php if ($status !== ''): ?>
                        <input type="hidden" name="status" value="<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                    <div>
                        <label for="filterCari" class="form-label">Cari anggota</label>
                        <input type="search" class="form-control" id="filterCari" name="cari"
                            value="<?php echo htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nama, NIM, atau email">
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
                    <a href="admin-anggota.php" class="btn btn-light border">Reset</a>

                </form>

                <div class="tabel-wrap">

                    <div class="table-responsive">
                        <table class="table table-hover table-admin align-middle">

                            <caption class="visually-hidden">
                                Daftar anggota dan pengurus
                            </caption>

                            <colgroup>
                                <col style="width: 11%">
                                <col style="width: 15%">
                                <col style="width: 15%">
                                <col style="width: 8%">
                                <col style="width: 8%">
                                <col style="width: 9%">
                                <col style="width: 17%">
                                <col style="width: 14%">
                            </colgroup>

                            <thead>
                                <tr>
                                    <th scope="col">NIM</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Peran</th>
                                    <th scope="col">Jabatan</th>
                                    <th scope="col">Bergabung</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="tabelAnggota">
                            <?php
                            $query = mysqli_query($koneksi, $sql);
                            while ($data = mysqli_fetch_assoc($query)) {
                                $id = (int) $data['id_anggota'];
                                $statusAnggota = strtolower(trim((string) $data['status']));
                                $labelStatus = [
                                    'aktif' => 'Aktif',
                                    'menunggu' => 'Menunggu persetujuan',
                                    'nonaktif' => 'Nonaktif',
                                ];
                                $kelasStatus = [
                                    'aktif' => 'bg-success-subtle text-success-emphasis',
                                    'menunggu' => 'bg-warning-subtle text-warning-emphasis',
                                    'nonaktif' => 'bg-secondary-subtle text-secondary-emphasis',
                                ];
                                $teksStatus = isset($labelStatus[$statusAnggota])
                                    ? $labelStatus[$statusAnggota]
                                    : ($statusAnggota !== '' ? ucfirst($statusAnggota) : 'Tidak diketahui');
                                $gayaStatus = isset($kelasStatus[$statusAnggota])
                                    ? $kelasStatus[$statusAnggota]
                                    : 'bg-secondary-subtle text-secondary-emphasis';
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($data['nim']); ?></td>
                                    <td class="td-nama"><?php echo htmlspecialchars($data['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($data['email']); ?></td>
                                    <td class="td-peran"><?php echo htmlspecialchars($data['peran']); ?></td>
                                    <td><?php echo htmlspecialchars($data['jabatan']); ?></td>
                                    <td class="td-tanggal"><?php echo date('d-m-Y', strtotime($data['bergabung'])); ?></td>
                                    <td class="td-status">
                                        <span class="badge rounded-pill status-badge <?php echo $gayaStatus; ?>">
                                            <?php echo htmlspecialchars($teksStatus, ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="aksi gap-1">
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#lihatModal<?php echo $id; ?>" aria-label="Lihat">
                                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                            </button>

                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $id; ?>" aria-label="Edit">
                                                <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i>
                                            </button>

                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $id; ?>" aria-label="Hapus">
                                                <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        </div>

                                        <!-- Lihat Modal -->
                                        <div class="modal fade" id="lihatModal<?php echo $id; ?>" tabindex="-1" aria-labelledby="lihatModalLabel<?php echo $id; ?>" aria-hidden="true">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h5 class="modal-title" id="lihatModalLabel<?php echo $id; ?>">Lihat Anggota</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body">
                                                  <div class="mb-3">
                                                    <label class="form-label">NIM</label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['nim']); ?>" disabled>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label class="form-label">Nama</label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['nama']); ?>" disabled>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($data['email']); ?>" disabled>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label class="form-label">Peran</label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['peran']); ?>" disabled>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label class="form-label">Jabatan</label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['jabatan']); ?>" disabled>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label class="form-label">Bergabung</label>
                                                    <input type="text" class="form-control" value="<?php echo date('d-m-Y', strtotime($data['bergabung'])); ?>" disabled>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($teksStatus, ENT_QUOTES, 'UTF-8'); ?>" disabled>
                                                  </div>
                                              </div>
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                              </div>
                                            </div>
                                          </div>
                                        </div>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal<?php echo $id; ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo $id; ?>" aria-hidden="true">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h5 class="modal-title" id="editModalLabel<?php echo $id; ?>">Edit Anggota</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body">
                                                <form id="editForm<?php echo $id; ?>" action="../php/anggota_edit.php" method="post">
                                                  <input type="hidden" name="id_anggota" value="<?php echo $id; ?>">
                                                  <div class="mb-3">
                                                    <label for="nim<?php echo $id; ?>" class="form-label">NIM</label>
                                                    <input type="text" class="form-control" id="nim<?php echo $id; ?>" name="nim" value="<?php echo htmlspecialchars($data['nim']); ?>" maxlength="20" required>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="nama<?php echo $id; ?>" class="form-label">Nama</label>
                                                    <input type="text" class="form-control" id="nama<?php echo $id; ?>" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" maxlength="100" required>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="email<?php echo $id; ?>" class="form-label">Email</label>
                                                    <input type="email" class="form-control" id="email<?php echo $id; ?>" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" maxlength="255" required>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="peran<?php echo $id; ?>" class="form-label">Peran</label>
                                                    <select class="form-select" id="peran<?php echo $id; ?>" name="peran">
                                                      <option value="Pengurus" <?php if ($data['peran'] == 'Pengurus') echo 'selected'; ?>>Pengurus</option>
                                                      <option value="Anggota" <?php if ($data['peran'] == 'Anggota') echo 'selected'; ?>>Anggota</option>
                                                    </select>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="jabatan<?php echo $id; ?>" class="form-label">Jabatan</label>
                                                    <input type="text" class="form-control" id="jabatan<?php echo $id; ?>" name="jabatan" value="<?php echo htmlspecialchars($data['jabatan']); ?>" maxlength="50" required>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="bergabung<?php echo $id; ?>" class="form-label">Tanggal bergabung</label>
                                                    <input type="date" class="form-control" id="bergabung<?php echo $id; ?>" name="bergabung" value="<?php echo htmlspecialchars($data['bergabung']); ?>" required>
                                                  </div>
                                                  <div class="mb-3">
                                                    <label for="status<?php echo $id; ?>" class="form-label">Status</label>
                                                    <select class="form-select" id="status<?php echo $id; ?>" name="status" required>
                                                      <option value="" disabled<?php echo !in_array($statusAnggota, ['aktif', 'nonaktif'], true) ? ' selected' : ''; ?>>Pilih status</option>
                                                      <option value="aktif"<?php echo $statusAnggota === 'aktif' ? ' selected' : ''; ?>>Aktif</option>
                                                      <option value="nonaktif"<?php echo $statusAnggota === 'nonaktif' ? ' selected' : ''; ?>>Nonaktif</option>
                                                    </select>
                                                  </div>
                                                </form>
                                              </div>
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" form="editForm<?php echo $id; ?>" name="edit" class="btn btn-primary">Simpan</button>
                                              </div>
                                            </div>
                                          </div>
                                        </div>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal<?php echo $id; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $id; ?>" aria-hidden="true">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel<?php echo $id; ?>">Hapus Anggota</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body">
                                                Apakah Anda yakin ingin menghapus anggota ini?
                                              </div>
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <a href="../php/anggota_hapus.php?id_anggota=<?php echo $id; ?>" class="btn btn-danger">Hapus</a>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                            <?php if ($totalAnggota === 0): ?>
                                <tr class="tabel-kosong"><td colspan="8">Belum ada anggota yang cocok</td></tr>
                            <?php endif; ?>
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

    <!-- Modal Tambah Anggota -->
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
                <label for="nim" class="form-label">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" maxlength="20" required>
              </div>
              <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" maxlength="100" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" maxlength="255" required>
              </div>
              <div class="mb-3">
                <label for="peran" class="form-label">Peran</label>
                <select class="form-select" id="peran" name="peran">
                  <option value="Anggota">Anggota</option>
                  <option value="Pengurus">Pengurus</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" maxlength="50" placeholder="Contoh: Ketua, Anggota" required>
              </div>
              <div class="mb-3">
                <label for="bergabung" class="form-label">Tanggal bergabung</label>
                <input type="date" class="form-control" id="bergabung" name="bergabung" value="<?php echo date('Y-m-d'); ?>" required>
              </div>
              <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                  <option value="aktif" selected>Aktif</option>
                  <option value="menunggu">Menunggu persetujuan</option>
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

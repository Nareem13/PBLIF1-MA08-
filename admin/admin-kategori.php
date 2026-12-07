<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kategori Kegiatan | Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">

  <!--  SIDEBAR  -->
  <aside class="admin-sidebar" aria-label="Menu admin">
    <a class="sidebar-brand" href="admin-dashboard.php">
      <img src="../assets/img/logo.png" alt="" width="44" height="31">
      <span>Agenda Kegiatan</span>
    </a>

    <nav aria-label="Navigasi admin">
      <ul class="sidebar-menu">
        <li><a class="sidebar-link" href="admin-dashboard.php"><i class="fa-solid fa-gauge" aria-hidden="true"></i>Dashboard</a></li>
        <li><a class="sidebar-link" href="admin-kegiatan.php"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i>Kegiatan</a></li>
        <li><a class="sidebar-link active" href="admin-kategori.php" aria-current="page"><i class="fa-solid fa-tags" aria-hidden="true"></i>Kategori</a></li>
        <li><a class="sidebar-link" href="admin-anggota.php"><i class="fa-solid fa-users" aria-hidden="true"></i>Anggota &amp; Pengurus</a></li>
        <li><a class="sidebar-link" href="admin-rekap.php"><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Rekap</a></li>
        <li><a class="sidebar-link" href="admin-rekap-kehadiran.php"><i class="fa-solid fa-clipboard-user" aria-hidden="true"></i>Rekap Kehadiran</a></li>
      </ul>
    </nav>

    <ul class="sidebar-menu sidebar-logout">
      <li><a class="sidebar-link" href="../index.php"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Keluar</a></li>
    </ul>
  </aside>

  <!--  AREA UTAMA  -->
  <div class="admin-main">

    <header class="admin-topbar">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin-dashboard.php">Beranda</a></li>
          <li class="breadcrumb-item active" aria-current="page" id="crumbAktif">Kategori</li>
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
          <h1 class="page-title">Kategori Kegiatan</h1>
          <p class="page-subtitle">Kelola kategori untuk mengelompokkan kegiatan.</p>
        </div>
        <div class="admin-actions">
          <button type="button" class="btn btn-primary" id="btnTambahKategori" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Kategori</button>
        </div>
      </div>

      <section class="card admin-section" aria-labelledby="judulDaftar">
        <div class="app-card-header">
          <h2 class="app-card-title" id="judulDaftar">Daftar Kategori</h2>
        </div>

        <form class="filter-admin filter-admin-1" id="formFilter" role="search" aria-label="Cari kategori" action="#">
          <div>
            <label for="filterCari" class="form-label">Cari kategori</label>
            <input type="search" class="form-control" id="filterCari" name="cari" placeholder="Nama kategori" autocomplete="off">
          </div>
          <button type="submit" class="btn btn-primary">Cari</button>
          <button type="reset" class="btn btn-light border">Reset</button>
        </form>
        <?php
        include '../php/koneksi.php';
        $query = "SELECT * FROM kategori_kegiatan";
        $result = mysqli_query($koneksi, $query);
        if (!$result) {
            echo "Gagal mengambil data: " . mysqli_error($koneksi);
        }
        $jumlahKategori = mysqli_num_rows($result);
        $kategoriRows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        ?>
        <div class="tabel-wrap">
          <div class="table-responsive">
            <table class="table table-hover table-admin align-middle">
              <caption class="visually-hidden">Daftar kategori kegiatan</caption>
              <colgroup>
                <col style="width: 20%"><col style="width: 50%"><col style="width: 16%"><col style="width: 14%">
              </colgroup>
              <thead>
                <tr><th scope="col">Nama kategori</th><th scope="col">Deskripsi</th><th scope="col">Jumlah kegiatan</th><th scope="col">Aksi</th></tr>
              </thead>
              <tbody id="daftarKategori">
                <?php foreach ($kategoriRows as $row) : ?>
                  <tr>
                    <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                    <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                    <td><?php echo (int)$row['jumlah']; ?></td>
                    <td>
                      <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['id_kategori']; ?>" aria-label="modalEdit">
                        <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i>
                      </button>
                      <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?php echo $row['id_kategori']; ?>" aria-label="modalHapus<">
                        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
        <?php foreach ($kategoriRows as $row) : ?>
        <!-- Modal Edit -->
          <div class="modal fade" id="modalEdit<?php echo (int)$row['id_kategori']; ?>" tabindex="-1" aria-labelledby="modalEditJudul<?php echo (int)$row['id_kategori']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <form class="modal-content" id="editForm<?php echo (int)$row['id_kategori']; ?>" action="../php/kategori_edit.php" method="post" novalidate>
                <div class="modal-header">
                  <h2 class="modal-title" id="modalEditJudul<?php echo (int)$row['id_kategori']; ?>">Edit Kategori</h2>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id_kategori" value="<?php echo (int)$row['id_kategori']; ?>">
                  <div class="mb-3">
                    <label for="nama_kategori<?php echo (int)$row['id_kategori']; ?>" class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control" id="nama_kategori<?php echo (int)$row['id_kategori']; ?>" name="nama_kategori" value="<?php echo htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="50" required>
                  </div>
                  <div>
                    <label for="deskripsi<?php echo (int)$row['id_kategori']; ?>" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi<?php echo (int)$row['id_kategori']; ?>" name="deskripsi" rows="3" maxlength="255"><?php echo htmlspecialchars($row['deskripsi'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-primary" id="btnSimpanKategori<?php echo (int)$row['id_kategori']; ?>">Simpan</button>
                </div>
              </form>
            </div>
          </div>
        
        <!-- Modal Hapus -->
          <div class="modal fade" id="modalHapus<?php echo (int)$row['id_kategori']; ?>" tabindex="-1" aria-labelledby="modalHapusJudul<?php echo (int)$row['id_kategori']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <form class="modal-content" action="../php/kategori_hapus.php" method="post">
                <div class="modal-header">
                  <h2 class="modal-title" id="modalHapusJudul<?php echo (int)$row['id_kategori']; ?>">Hapus data?</h2>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id_kategori" value="<?php echo (int)$row['id_kategori']; ?>">
                  <p class="mb-0">Yakin ingin menghapus kategori "<?php echo htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>"?</p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
              </form>
            </div>
          </div>
        <?php endforeach; ?>

        <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahJudul" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" action="../php/kategori_tambah.php" method="post">
              <div class="modal-header">
                <h2 class="modal-title" id="modalTambahJudul">Tambah Kategori</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label for="namaKategoriBaru" class="form-label">Nama Kategori</label>
                  <input type="text" class="form-control" id="namaKategoriBaru" name="nama_kategori" maxlength="50" required>
                </div>
                <div>
                  <label for="deskripsiKategoriBaru" class="form-label">Deskripsi</label>
                  <textarea class="form-control" id="deskripsiKategoriBaru" name="deskripsi" rows="3" maxlength="255"></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </div>
            </form>
          </div>
        </div>

        <div class="tabel-footer">
          <span id="infoKategori" aria-live="polite">Menampilkan <?php echo $jumlahKategori; ?> kategori</span>
        </div>
      </section>

    </main>
  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/admin.js"></script>
  <script src="../assets/js/kategori.js"></script>
</body>
</html>
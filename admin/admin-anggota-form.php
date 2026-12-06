
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Anggota | Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>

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
                        <a href="anggota.php">Anggota &amp; Pengurus</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page" id="crumbAktif">
                        Tambah Anggota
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

            <div class="admin-page-header admin-page-header-form">
                <div>
                    <h1 class="page-title" id="judulHalaman">Tambah Anggota</h1>
                    <p class="page-subtitle" id="subjudulHalaman">
                        Isi data anggota atau pengurus. Tanda
                        <span aria-hidden="true">*</span>
                        <span class="visually-hidden">bintang</span> wajib diisi.
                    </p>
                </div>
            </div>

            <div class="admin-grid-2 admin-section">

                <form class="card" id="formAnggota" action="anggota-form.php" method="post" aria-labelledby="judulForm">

                    <div class="app-card-header">
                        <h2 class="app-card-title" id="judulForm">Data Anggota</h2>
                    </div>

                    <div class="form-body-admin">

                        <div class="form-row-admin">
                            <label for="nama" class="form-label">
                                Nama lengkap <span aria-hidden="true">*</span>
                            </label>

                            <input type="text" class="form-control" id="nama" name="nama" value=""
                                placeholder="Nama sesuai identitas" required aria-required="true"
                                aria-describedby="namaFeedback" maxlength="100" autocomplete="off">

                            <div class="invalid-feedback" id="namaFeedback">
                                Nama lengkap wajib diisi.
                            </div>
                        </div>

                        <div class="form-row-admin form-grid-2">
                            <div>
                                <label for="email" class="form-label">
                                    Email <span aria-hidden="true">*</span>
                                </label>

                                <input type="email" class="form-control" id="email" name="email" value=""
                                    placeholder="nama@organisasi.id" required aria-required="true"
                                    aria-describedby="emailFeedback" maxlength="100" autocomplete="off">

                                <div class="invalid-feedback" id="emailFeedback">
                                    Email wajib diisi.
                                </div>
                            </div>

                            <div>
                                <label for="hp" class="form-label">Nomor HP</label>

                                <input type="tel" class="form-control" id="hp" name="hp" value=""
                                    placeholder="08xxxxxxxxxx" aria-describedby="hpFeedback"
                                    maxlength="20" inputmode="tel" autocomplete="off">

                                <div class="invalid-feedback" id="hpFeedback">
                                    Nomor HP tidak valid.
                                </div>
                            </div>
                        </div>

                        <div class="form-row-admin form-grid-2">
                            <div>
                                <label for="peran" class="form-label">
                                    Peran <span aria-hidden="true">*</span>
                                </label>

                                <select class="form-select" id="peran" name="peran" required
                                    aria-required="true" aria-describedby="peranFeedback">
                                    <option value="" selected>Pilih peran</option>
                                    <option value="Anggota">Anggota</option>
                                    <option value="Pengurus">Pengurus</option>
                                </select>

                                <div class="invalid-feedback" id="peranFeedback">
                                    Pilih peran.
                                </div>
                            </div>

                            <div>
                                <label for="status" class="form-label">
                                    Status <span aria-hidden="true">*</span>
                                </label>

                                <select class="form-select" id="status" name="status" required
                                    aria-required="true" aria-describedby="statusFeedback statusBantuan">
                                    <option value="aktif" selected>Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>

                                <div class="invalid-feedback" id="statusFeedback">
                                    Pilih status.
                                </div>

                                <div class="form-text" id="statusBantuan" hidden>
                                    Anda tidak dapat menonaktifkan akun sendiri.
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="form-footer-admin">
                        <a class="btn btn-light border" href="anggota.php">Batal</a>

                        <button type="submit" class="btn btn-primary" id="btnSimpan">
                            <span id="teksSimpan">Simpan Anggota</span>
                        </button>
                    </div>

                </form>

                <aside class="card" aria-labelledby="judulPetunjuk">

                    <div class="app-card-header">
                        <h2 class="app-card-title" id="judulPetunjuk">Petunjuk</h2>
                    </div>

                    <ul class="petunjuk-list">
                        <li>Akun yang dibuat admin langsung berstatus Aktif.</li>
                        <li>Kata sandi awal dikirim ke email lewat tautan undangan.</li>
                        <li>Pengurus dapat mengelola kegiatan, kategori, anggota, dan rekap.</li>
                        <li>Anggota hanya dapat melihat agenda dan kegiatan.</li>
                    </ul>

                </aside>

            </div>

        </main>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Akun | Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

  <main class="container-fluid min-vh-100 d-flex align-items-center justify-content-center py-4">

    <!-- ===== Kartu 1: Form pendaftaran ===== -->
    <div class="auth-card shadow-sm" id="kartuForm">

      <header class="auth-header">
        <img src="assets/img/logo.png" alt="Logo organisasi" class="auth-logo">
        <h1 class="auth-title">Daftar Akun</h1>
        <p class="auth-subtitle">Buat akun anggota. Akun aktif setelah disetujui pengurus.</p>
      </header>

      <form id="formRegister" action="#" method="post" novalidate>

        <div class="auth-field">
          <label for="namaLengkap" class="form-label">Nama lengkap</label>
          <input type="text" class="form-control" id="namaLengkap" name="namaLengkap"
                 placeholder="Nama sesuai identitas" autocomplete="name" required
                 aria-describedby="namaFeedback">
          <div id="namaFeedback" class="invalid-feedback">Nama lengkap wajib diisi.</div>
        </div>

        <div class="auth-field">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email"
                 placeholder="nama@organisasi.id" autocomplete="email" required
                 aria-describedby="emailFeedback">
          <div id="emailFeedback" class="invalid-feedback">Format email tidak valid</div>
        </div>

        <div class="auth-field">
          <label for="kataSandi" class="form-label">Kata sandi</label>
          <div class="input-group">
            <input type="password" class="form-control" id="kataSandi" name="kataSandi"
                   placeholder="••••••••" autocomplete="new-password" minlength="8" required
                   aria-describedby="kataSandiBantuan kataSandiFeedback">
            <button type="button" class="btn password-toggle"
                    data-toggle-password="#kataSandi"
                    aria-label="Tampilkan kata sandi" aria-pressed="false">
              <i class="fa-solid fa-eye" aria-hidden="true"></i>
            </button>
          </div>
          <div id="kataSandiBantuan" class="form-text">Minimal 8 karakter</div>
          <div id="kataSandiFeedback" class="invalid-feedback">Kata sandi minimal 8 karakter.</div>
        </div>

        <div class="auth-field">
          <label for="konfirmasiSandi" class="form-label">Konfirmasi kata sandi</label>
          <div class="input-group">
            <input type="password" class="form-control" id="konfirmasiSandi" name="konfirmasiSandi"
                   placeholder="••••••••" autocomplete="new-password" required
                   aria-describedby="konfirmasiFeedback">
            <button type="button" class="btn password-toggle"
                    data-toggle-password="#konfirmasiSandi"
                    aria-label="Tampilkan kata sandi" aria-pressed="false">
              <i class="fa-solid fa-eye" aria-hidden="true"></i>
            </button>
          </div>
          <div id="konfirmasiFeedback" class="invalid-feedback">Kata sandi tidak cocok</div>
        </div>

        <div class="auth-field">
          <div class="form-check mb-0">
            <input class="form-check-input" type="checkbox" id="setuju" name="setuju" required
                   aria-describedby="setujuFeedback">
            <label class="form-check-label" for="setuju">
              Saya menyetujui ketentuan keanggotaan organisasi
            </label>
            <div id="setujuFeedback" class="invalid-feedback">Anda harus menyetujui ketentuan keanggotaan.</div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary w-100" id="btnDaftar">
          <span class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true" id="spinnerDaftar"></span>
          <span id="teksDaftar">Daftar</span>
        </button>
      </form>

      <p class="auth-help">
        Sudah punya akun? <a href="index.php">Masuk</a>
      </p>
    </div>

    <!-- ===== Kartu 2: Pendaftaran berhasil (disembunyikan sampai sukses) ===== -->
    <div class="auth-card shadow-sm d-none" id="kartuBerhasil">

      <header class="auth-header">
        <div class="auth-success-icon" aria-hidden="true">
          <i class="fa-solid fa-circle-check"></i>
        </div>
        <h1 class="auth-title" id="judulBerhasil" tabindex="-1">Pendaftaran Berhasil</h1>
        <p class="auth-subtitle">Akun Anda sedang menunggu persetujuan pengurus. Anda dapat masuk setelah akun disetujui.</p>
      </header>

      <div class="alert alert-info auth-alert" role="status">
        <span>Status akun: Menunggu persetujuan</span>
      </div>

      <a href="index.php" class="btn btn-outline-primary w-100">Kembali ke halaman masuk</a>
    </div>

  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/auth.js"></script>
  <script src="assets/js/register.js"></script>
</body>
</html>
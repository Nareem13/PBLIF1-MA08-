/* kehadiran.js — admin-kehadiran.html?id=N
   CRUD peserta kegiatan (tambah/hapus), ubah kehadiran, cari & filter. Data DUMMY di memori. */
(function () {
  'use strict';
  const D = window.DATA_KEHADIRAN;
  const $ = (id) => document.getElementById(id);
  const param = new URLSearchParams(location.search).get('id');
  const keg = /^\d+$/.test(param || '') && D.KEGIATAN[param] ? D.KEGIATAN[param] : null;

  if (!keg) {
    $('kontenKehadiran').hidden = true;
    $('tidakDitemukan').hidden = false;
    $('crumbAktif').textContent = 'Tidak ditemukan';
    return;
  }

  const st = D.STATUS_KEG[keg.status];
  const bisaUbah = keg.status === 'berlangsung' || keg.status === 'selesai';
  const bisaTambah = keg.status === 'direncanakan' || keg.status === 'berlangsung';

  document.title = `Kehadiran ${keg.nama} | Aplikasi Agenda Kegiatan Organisasi Mahasiswa`;
  $('crumbKegiatan').textContent = keg.nama;
  $('crumbKegiatan').href = `admin-kegiatan-detail.html?id=${param}`;
  $('crumbAktif').textContent = 'Peserta & Kehadiran';
  $('judulKegiatan').textContent = keg.nama;
  $('infoKegiatan').textContent = `${keg.kategori} · ${D.tgl(keg.tanggal)}`;
  $('tombolKembali').href = `admin-kegiatan-detail.html?id=${param}`;
  const b = $('badgeStatus');
  b.className = `badge rounded-pill status-badge ${st.kelas}`;
  b.textContent = st.label;
  if (!bisaUbah) $('catatanNonaktif').hidden = false;

  // Daftar peserta: { ...anggota, hadir }
  let daftar = [];
  D.ANGGOTA.forEach((a, i) => { const s = keg.h[i]; if (s) daftar.push({ ...a, hadir: s }); });
  let kata = '', filterStatus = '';
  let sasaran = null;                       // email yang sedang diubah

  const tbody = $('tabelKehadiran');
  const sel = (teks, kelas) => { const td = document.createElement('td'); if (kelas) td.className = kelas; td.textContent = teks; return td; };

  function gambarRingkas() {
    ['hadir', 'izin', 'sakit', 'alpha', 'belum'].forEach((k) => { $('ringkas-' + k).textContent = daftar.filter((p) => p.hadir === k).length; });
    $('ringkas-total').textContent = daftar.length;
    const terisi = daftar.filter((p) => p.hadir !== 'belum').length;
    const hadir = daftar.filter((p) => p.hadir === 'hadir').length;
    $('persenHadir').textContent = terisi ? `${Math.round((hadir / terisi) * 100)}%` : '–';
    $('judulPeserta').textContent = `Daftar Peserta (${daftar.length})`;
  }

  function gambar() {
    const q = kata.trim().toLowerCase();
    const cocok = daftar.filter((p) => (!q || p.nama.toLowerCase().includes(q) || p.email.toLowerCase().includes(q)) && (!filterStatus || p.hadir === filterStatus));
    tbody.replaceChildren();
    cocok.forEach((p, i) => {
      const tr = document.createElement('tr');
      tr.setAttribute('data-baris', '');
      tr.dataset.email = p.email;
      tr.append(sel(String(i + 1), 'td-no'), sel(p.nama, 'td-nama'), sel(p.peran), sel(p.email));
      const tdS = document.createElement('td');
      const bd = document.createElement('span');
      bd.className = `badge rounded-pill status-badge ${D.KELAS[p.hadir]}`;
      bd.textContent = D.LABEL[p.hadir];
      tdS.appendChild(bd);
      tr.appendChild(tdS);
      const aksi = document.createElement('td');
      aksi.className = 'aksi';
      const ubah = document.createElement('button');
      ubah.type = 'button'; ubah.className = 'btn-icon'; ubah.dataset.ubah = p.email;
      ubah.setAttribute('aria-label', `Ubah kehadiran ${p.nama}`);
      ubah.innerHTML = '<i class="fa-regular fa-pen-to-square" aria-hidden="true"></i>';
      ubah.disabled = !bisaUbah;
      const hapus = document.createElement('button');
      hapus.type = 'button'; hapus.className = 'btn-icon';
      hapus.setAttribute('data-hapus', ''); hapus.dataset.jenis = 'peserta'; hapus.dataset.nama = p.nama;
      hapus.setAttribute('aria-label', `Hapus peserta ${p.nama}`);
      hapus.innerHTML = '<i class="fa-regular fa-trash-can" aria-hidden="true"></i>';
      aksi.append(ubah, hapus);
      tr.appendChild(aksi);
      tbody.appendChild(tr);
    });
    if (!cocok.length) {
      const tr = document.createElement('tr'); tr.className = 'tabel-kosong';
      const td = document.createElement('td'); td.colSpan = 6;
      td.textContent = (q || filterStatus) ? 'Tidak ada peserta yang cocok' : 'Belum ada peserta';
      tr.appendChild(td); tbody.appendChild(tr);
    }
    $('infoTabel').textContent = `Menampilkan ${cocok.length} dari ${daftar.length} peserta`;
    gambarRingkas();
    gambarKandidat();
  }

  /* ---- Cari & filter ---- */
  $('formCari').addEventListener('submit', (e) => { e.preventDefault(); kata = $('cariPeserta').value; filterStatus = $('filterStatus').value; gambar(); });
  $('cariPeserta').addEventListener('input', (e) => { kata = e.target.value; gambar(); });
  $('filterStatus').addEventListener('change', (e) => { filterStatus = e.target.value; gambar(); });
  $('btnReset').addEventListener('click', () => { kata = ''; filterStatus = ''; $('cariPeserta').value = ''; $('filterStatus').value = ''; gambar(); });

  /* ---- Ubah kehadiran ---- */
  const modalUbah = bootstrap.Modal.getOrCreateInstance($('modalUbah'));
  tbody.addEventListener('click', (e) => {
    const t = e.target.closest('[data-ubah]');
    if (!t || t.disabled) return;
    sasaran = t.dataset.ubah;
    const p = daftar.find((x) => x.email === sasaran);
    $('ubahNama').textContent = p.nama;
    const r = document.querySelector(`input[name="kehadiran"][value="${p.hadir}"]`);
    if (r) r.checked = true;
    modalUbah.show();
  });
  $('btnSimpanKehadiran').addEventListener('click', () => {
    const dipilih = document.querySelector('input[name="kehadiran"]:checked');
    const p = daftar.find((x) => x.email === sasaran);
    if (!dipilih || !p) return;
    p.hadir = dipilih.value;
    modalUbah.hide();
    gambar();
    tampilkanToast(`Kehadiran ${p.nama} diubah menjadi ${D.LABEL[p.hadir]}.`, 'sukses');
  });

  /* ---- Tandai semua hadir (hanya yang belum diisi) ---- */
  const btnSemua = $('btnSemuaHadir');
  btnSemua.disabled = !bisaUbah;
  btnSemua.addEventListener('click', () => {
    const n = daftar.filter((p) => p.hadir === 'belum').length;
    if (!n) { tampilkanToast('Semua peserta sudah terisi kehadirannya.', 'info'); return; }
    daftar.forEach((p) => { if (p.hadir === 'belum') p.hadir = 'hadir'; });
    gambar();
    tampilkanToast(`${n} peserta yang belum diisi ditandai Hadir.`, 'sukses');
  });

  /* ---- Tambah peserta ---- */
  const btnTambah = $('tombolTambahPeserta');
  if (bisaTambah) {
    btnTambah.setAttribute('data-bs-toggle', 'modal');
    btnTambah.setAttribute('data-bs-target', '#modalTambah');
  } else {
    btnTambah.disabled = true;
  }
  function gambarKandidat() {
    const ada = new Set(daftar.map((p) => p.email));
    const sisa = D.ANGGOTA.filter((a) => !ada.has(a.email));
    const wadah = $('daftarKandidat');
    wadah.replaceChildren();
    sisa.forEach((a) => {
      const lbl = document.createElement('label'); lbl.className = 'anggota-row'; lbl.htmlFor = 'k-' + a.email.split('@')[0];
      const cb = document.createElement('input'); cb.type = 'checkbox'; cb.className = 'form-check-input'; cb.id = lbl.htmlFor; cb.value = a.email;
      const n = document.createElement('span'); n.className = 'anggota-nama'; n.textContent = a.nama;
      const r = document.createElement('span'); r.className = 'anggota-peran'; r.textContent = a.peran;
      lbl.append(cb, n, r); wadah.appendChild(lbl);
    });
    if (!sisa.length) { const p = document.createElement('p'); p.className = 'anggota-kosong'; p.textContent = 'Semua anggota sudah terdaftar'; wadah.appendChild(p); }
    $('btnTambahkan').disabled = true;
  }
  $('daftarKandidat').addEventListener('change', () => {
    $('btnTambahkan').disabled = !$('daftarKandidat').querySelector('input:checked');
  });
  $('btnTambahkan').addEventListener('click', () => {
    const emails = [...$('daftarKandidat').querySelectorAll('input:checked')].map((c) => c.value);
    D.ANGGOTA.filter((a) => emails.includes(a.email)).forEach((a) => daftar.push({ ...a, hadir: 'belum' }));
    bootstrap.Modal.getOrCreateInstance($('modalTambah')).hide();
    gambar();
    tampilkanToast(`${emails.length} peserta berhasil ditambahkan.`, 'sukses');
  });

  /* ---- Sinkron hapus peserta (modal hapus ada di admin.js) ---- */
  let terakhir = null;
  document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-hapus]');
    if (t) terakhir = t.closest('[data-email]') ? t.closest('[data-email]').dataset.email : null;
  }, true);
  $('btnKonfirmasiHapus').addEventListener('click', () => {
    if (!terakhir) return;
    daftar = daftar.filter((p) => p.email !== terakhir);
    terakhir = null;
    gambar();
  });

  gambar();
})();

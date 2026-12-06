/* rekap-kehadiran.js — admin-rekap-kehadiran.html
   Rekap per kegiatan dan per peserta, dengan filter. Data dari data-kehadiran.js (DUMMY). */
(function () {
  'use strict';
  const D = window.DATA_KEHADIRAN;
  const $ = (id) => document.getElementById(id);
  const KUNCI = ['hadir', 'izin', 'sakit', 'alpha', 'belum'];
  const persen = (h, t) => (t ? `${(Math.round((h / t) * 1000) / 10).toLocaleString('id-ID', { minimumFractionDigits: 1 })}%` : '–');

  function hitungKegiatan(f) {
    return Object.entries(D.KEGIATAN)
      .filter(([, k]) => (!f.bulan || Number(k.tanggal.slice(5, 7)) - 1 === Number(f.bulan) - 0) && (!f.kategori || k.kategori === f.kategori) && (!f.cari || k.nama.toLowerCase().includes(f.cari)))
      .map(([id, k]) => {
        const c = { hadir: 0, izin: 0, sakit: 0, alpha: 0, belum: 0 };
        k.h.forEach((s) => { if (s) c[s]++; });
        return { id, nama: k.nama, tanggal: k.tanggal, kategori: k.kategori, total: KUNCI.reduce((a, x) => a + c[x], 0), ...c };
      })
      .filter((r) => r.total > 0)
      .sort((a, b) => b.tanggal.localeCompare(a.tanggal));
  }

  function hitungPeserta(f) {
    return D.ANGGOTA.map((a, i) => {
      const c = { hadir: 0, izin: 0, sakit: 0, alpha: 0, belum: 0 };
      Object.values(D.KEGIATAN).forEach((k) => {
        if (f.bulan !== '' && Number(k.tanggal.slice(5, 7)) - 1 !== Number(f.bulan)) return;
        if (f.kategori && k.kategori !== f.kategori) return;
        if (k.h[i]) c[k.h[i]]++;
      });
      return { nama: a.nama, peran: a.peran, total: KUNCI.reduce((s, x) => s + c[x], 0), ...c };
    }).filter((r) => r.total > 0 && (!f.cari || r.nama.toLowerCase().includes(f.cari)));
  }

  function td(teks, kelas) { const e = document.createElement('td'); if (kelas) e.className = kelas; e.textContent = teks; return e; }

  function isiTabel(tbodyId, tfootId, baris, labelKolom, kosongPesan) {
    const tb = $(tbodyId); const tf = $(tfootId);
    tb.replaceChildren(); tf.replaceChildren();
    if (!baris.length) {
      const tr = document.createElement('tr'); tr.className = 'tabel-kosong';
      const c = td(kosongPesan); c.colSpan = 9; tr.appendChild(c); tb.appendChild(tr); return;
    }
    baris.forEach((r) => {
      const tr = document.createElement('tr');
      const nama = document.createElement('th'); nama.scope = 'row'; nama.className = 'td-nama'; nama.textContent = r.nama;
      const sub = document.createElement('div'); sub.className = 'text-muted-app fw-normal'; sub.textContent = labelKolom(r); nama.appendChild(sub);
      tr.append(nama, td(r.total), td(r.hadir), td(r.izin), td(r.sakit), td(r.alpha), td(r.belum), td(persen(r.hadir, r.total - r.belum)));
      tb.appendChild(tr);
    });
    const sum = (k) => baris.reduce((s, r) => s + r[k], 0);
    const tr = document.createElement('tr'); tr.className = 'baris-total';
    const th = document.createElement('th'); th.scope = 'row'; th.textContent = 'Total';
    tr.append(th, td(sum('total')), td(sum('hadir')), td(sum('izin')), td(sum('sakit')), td(sum('alpha')), td(sum('belum')), td(persen(sum('hadir'), sum('total') - sum('belum'))));
    tf.appendChild(tr);
  }

  function bacaFilter() {
    return { bulan: $('filterBulan').value, kategori: $('filterKategori').value, cari: $('cariRekap').value.trim().toLowerCase() };
  }

  function tampil() {
    const f = bacaFilter();
    const kegiatan = hitungKegiatan(f);
    const peserta = hitungPeserta(f);
    isiTabel('tbodyKegiatan', 'tfootKegiatan', kegiatan, (r) => `${r.kategori} · ${D.tgl(r.tanggal)}`, 'Tidak ada kegiatan yang cocok dengan filter');
    isiTabel('tbodyPeserta', 'tfootPeserta', peserta, (r) => r.peran, 'Tidak ada peserta yang cocok dengan filter');
    const tot = (k) => kegiatan.reduce((s, r) => s + r[k], 0);
    $('statKegiatan').textContent = kegiatan.length;
    $('statPeserta').textContent = tot('total');
    $('statHadir').textContent = tot('hadir');
    $('statPersen').textContent = persen(tot('hadir'), tot('total') - tot('belum'));
    $('statusRekap').textContent = `Rekap diperbarui: ${kegiatan.length} kegiatan, ${peserta.length} peserta.`;
  }

  $('formFilter').addEventListener('submit', (e) => { e.preventDefault(); tampil(); });
  ['filterBulan', 'filterKategori'].forEach((id) => $(id).addEventListener('change', tampil));
  $('cariRekap').addEventListener('input', tampil);
  $('btnResetRekap').addEventListener('click', () => { $('formFilter').reset(); tampil(); });
  document.querySelectorAll('[data-ekspor]').forEach(() => {});
  tampil();
})();

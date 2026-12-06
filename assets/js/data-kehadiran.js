/* data-kehadiran.js — data DUMMY bersama halaman Kehadiran & Rekap Kehadiran.
   Ganti dengan respons backend (PHP/MySQL) nanti. */
window.DATA_KEHADIRAN = (function () {
  const ANGGOTA = [
    { nama: 'Zaka',     peran: 'Pengurus', email: 'zaka@organisasi.id' },
    { nama: 'Rival',    peran: 'Pengurus', email: 'rival@organisasi.id' },
    { nama: 'Elmova',   peran: 'Anggota',  email: 'elmova@organisasi.id' },
    { nama: 'Alin',     peran: 'Anggota',  email: 'alin@organisasi.id' },
    { nama: 'Stephen',  peran: 'Anggota',  email: 'stephen@organisasi.id' },
  ];
  // status: hadir | izin | sakit | alpha | belum   (null = bukan peserta)
  const KEGIATAN = {
    1: { nama: 'Rapat Koordinasi Bulanan',     kategori: 'Rapat',     tanggal: '2026-10-18', status: 'berlangsung',  h: ['hadir','hadir','izin','belum','hadir'] },
    2: { nama: 'Pelatihan Dasar Organisasi',   kategori: 'Pelatihan', tanggal: '2026-10-21', status: 'direncanakan', h: ['belum','belum','belum',null,null] },
    3: { nama: 'Bakti Sosial Panti Asuhan',    kategori: 'Sosial',    tanggal: '2026-10-24', status: 'direncanakan', h: ['belum','belum',null,'belum',null] },
    4: { nama: 'Kerja Bakti Lingkungan',       kategori: 'Sosial',    tanggal: '2026-10-27', status: 'batal',        h: [null,null,null,null,null] },
    5: { nama: 'Evaluasi Triwulan III',        kategori: 'Rapat',     tanggal: '2026-10-31', status: 'direncanakan', h: ['belum','belum','belum','belum','belum'] },
    6: { nama: 'Seminar Kepemimpinan',         kategori: 'Pelatihan', tanggal: '2026-10-10', status: 'selesai',      h: ['hadir','hadir','hadir','sakit','alpha'] },
    7: { nama: 'Turnamen Futsal Antaranggota', kategori: 'Olahraga',  tanggal: '2026-10-04', status: 'selesai',      h: ['hadir','alpha','hadir','hadir','izin'] },
    8: { nama: 'Rapat Koordinasi September',   kategori: 'Rapat',     tanggal: '2026-09-18', status: 'selesai',      h: ['hadir','hadir','alpha',null,'hadir'] },
  };
  const LABEL = { hadir: 'Hadir', izin: 'Izin', sakit: 'Sakit', alpha: 'Alpha', belum: 'Belum diisi' };
  const KELAS = {
    hadir: 'bg-success-subtle text-success-emphasis',
    izin:  'bg-info-subtle text-info-emphasis',
    sakit: 'bg-warning-subtle text-warning-emphasis',
    alpha: 'bg-danger-subtle text-danger-emphasis',
    belum: 'bg-secondary-subtle text-secondary-emphasis',
  };
  const STATUS_KEG = {
    direncanakan: { label: 'Direncanakan', kelas: 'bg-info-subtle text-info-emphasis' },
    berlangsung:  { label: 'Berlangsung',  kelas: 'bg-primary-subtle text-primary-emphasis' },
    selesai:      { label: 'Selesai',      kelas: 'bg-success-subtle text-success-emphasis' },
    batal:        { label: 'Batal',        kelas: 'bg-danger-subtle text-danger-emphasis' },
  };
  const BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  const tgl = (s) => { const [y, m, d] = s.split('-').map(Number); return `${d} ${BULAN[m - 1].slice(0, 3)} ${y}`; };
  return { ANGGOTA, KEGIATAN, LABEL, KELAS, STATUS_KEG, BULAN, tgl };
})();

export const ROOM_ART = {
    desk: {
        label: 'Lounge & Meja Mahasiswa',
        accent: '#f59e0b',
        bg: 'radial-gradient(circle at 30% 20%, #3b2a1d 0%, #161210 68%, #090a0d 100%)',
        panel: 'linear-gradient(155deg, #2a1f17 0%, #141110 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg"><rect width="800" height="500" fill="#181310"/><circle cx="640" cy="110" r="140" fill="#f59e0b" opacity="0.14"/><rect x="60" y="340" width="680" height="160" rx="14" fill="#4a3222"/><rect x="190" y="230" width="240" height="125" rx="10" fill="#0f172a" stroke="#94a3b8" stroke-width="3"/><line x1="230" y1="274" x2="360" y2="274" stroke="#f59e0b" stroke-width="6"/><path d="M510 340 L565 250 L640 250 L675 340 Z" fill="#f8fafc" opacity="0.92"/></svg>`
    },
    lab: {
        label: 'Loket Lab Rumpun Unit',
        accent: '#38bdf8',
        bg: 'radial-gradient(circle at 70% 25%, #0c3547 0%, #091822 70%, #050a0f 100%)',
        panel: 'linear-gradient(155deg, #0f293a 0%, #07121a 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg"><rect width="800" height="500" fill="#09151e"/><rect x="120" y="130" width="560" height="220" rx="14" fill="#0f2332" stroke="#38bdf8" stroke-opacity="0.45" stroke-width="2"/><polyline points="185,245 220,210 255,260 290,200 325,235" fill="none" stroke="#2dd4bf" stroke-width="4"/><circle cx="515" cy="237" r="34" fill="none" stroke="#38bdf8" stroke-width="4"/></svg>`
    },
    office: {
        label: 'Ruang Ketua STTI (Rektorat)',
        accent: '#eab308',
        bg: 'radial-gradient(circle at 50% 18%, #422b13 0%, #1c120b 70%, #090605 100%)',
        panel: 'linear-gradient(155deg, #2d1d10 0%, #140d08 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg"><rect width="800" height="500" fill="#170f0a"/><circle cx="400" cy="95" r="210" fill="#eab308" opacity="0.12"/><rect x="90" y="325" width="620" height="175" rx="16" fill="#3a2314" stroke="#eab308" stroke-opacity="0.35"/><polygon points="400,138 422,182 470,188 434,220 444,266 400,242 356,266 366,220 330,188 378,182" fill="#eab308" opacity="0.85"/></svg>`
    },
    shop: {
        label: 'Bengkel Pemeliharaan Teknis',
        accent: '#fb923c',
        bg: 'radial-gradient(circle at 25% 75%, #431e0d 0%, #1a1512 72%, #0a0908 100%)',
        panel: 'linear-gradient(155deg, #2b1d16 0%, #12100f 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg"><rect width="800" height="500" fill="#161311"/><rect x="85" y="90" width="630" height="225" rx="12" fill="#231f1c" stroke="#fb923c" stroke-opacity="0.4"/><circle cx="575" cy="202" r="56" fill="none" stroke="#fb923c" stroke-width="10" stroke-dasharray="22 14"/><rect x="70" y="350" width="660" height="42" rx="6" fill="#3f3a36"/></svg>`
    },
    finance: {
        label: 'Loket Bagian Keuangan',
        accent: '#34d399',
        bg: 'radial-gradient(circle at 75% 20%, #0d3b2e 0%, #091d17 70%, #050d0b 100%)',
        panel: 'linear-gradient(155deg, #102e25 0%, #071410 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg"><rect width="800" height="500" fill="#091a15"/><rect x="120" y="90" width="560" height="250" rx="16" fill="#112b23" stroke="#34d399" stroke-opacity="0.4"/><rect x="230" y="185" width="130" height="18" rx="4" fill="#34d399" opacity="0.8"/><rect x="230" y="216" width="260" height="14" rx="4" fill="#a7f3d0" opacity="0.45"/></svg>`
    },
    qr: {
        label: 'Gudang Aset & Stasiun QR',
        accent: '#60a5fa',
        bg: 'radial-gradient(circle at 50% 30%, #172554 0%, #0d1424 72%, #060911 100%)',
        panel: 'linear-gradient(155deg, #162238 0%, #0a101b 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg"><rect width="800" height="500" fill="#0d1320"/><rect x="150" y="110" width="220" height="220" rx="18" fill="#162238" stroke="#60a5fa" stroke-width="2.5"/><rect x="185" y="145" width="60" height="60" rx="8" fill="#f8fafc"/><rect x="275" y="145" width="60" height="60" rx="8" fill="#f8fafc"/><rect x="185" y="235" width="60" height="60" rx="8" fill="#f8fafc"/><rect x="275" y="235" width="60" height="60" rx="8" fill="#60a5fa"/></svg>`
    }
};

export function buildScenes(routes) {
    return {
        borrowing: [
            { id: 'borrowing-01', step: 'TAHAP 01 / 06', title: '1. Pengajuan Peminjaman Alat / Ruang', desc: 'Mahasiswa/Dosen/Staff memilih aset atau ruang yang tersedia dan mengisi jadwal pinjam-kembali.', status: 'Menunggu Unit / Sarpras', output: 'Nomor BRW-... & Draft Form', actor: 'Peminjam (Mahasiswa / Dosen / Staff)', roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab'], url: routes.borrowingCreate, cta: 'Ajukan Peminjaman', room: 'desk' },
            { id: 'borrowing-02', step: 'TAHAP 02 / 06', title: '2. Verifikasi & Persetujuan Unit Pemilik', desc: 'Kalab atau Aslab memeriksa bentrok jadwal di lab lalu menyetujui langsung.', status: 'Disetujui / Ditolak', output: 'Formulir Tervalidasi', actor: 'Kalab / Aslab Unit Pemilik', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'], url: routes.borrowingsIndex, cta: 'Kelola Persetujuan', room: 'lab' },
            { id: 'borrowing-03', step: 'TAHAP 03 / 06', title: '3. Serah Terima Fisik & Penerbitan BAST', desc: 'Inspeksi kondisi awal tiap item sebelum unit diserahkan kepada peminjam.', status: 'Dipinjam (stok terkunci)', output: 'BAST PDF', actor: 'Aslab / Kalab & Peminjam', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'], url: routes.borrowingsIndex, cta: 'Proses Serah Terima', room: 'lab' },
            { id: 'borrowing-04', step: 'TAHAP 04 / 06', title: '4. Masa Penggunaan & Pemantauan', desc: 'Pemantauan jatuh tempo dan notifikasi keterlambatan aset.', status: 'Dipinjam / Terlambat', output: 'Log Aktivitas', actor: 'Peminjam & Sistem', roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Kalab', 'Aslab'], url: routes.borrowingsIndex, cta: 'Pantau Peminjaman', room: 'desk' },
            { id: 'borrowing-05', step: 'TAHAP 05 / 06', title: '5. Pengembalian & Inspeksi Akhir', desc: 'Kelengkapan dan kondisi fisik akhir dicek untuk menerbitkan BA Pengembalian.', status: 'Selesai / Tindak Lanjut', output: 'BA Pengembalian PDF', actor: 'Aslab / Kalab Unit Pemilik', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'], url: routes.borrowingsIndex, cta: 'Terima Pengembalian', room: 'lab' },
            { id: 'borrowing-06', step: 'TAHAP 06 / 06', title: '6. Arsip Digital & Eskalasi Kerusakan', desc: 'Paket dokumen tersimpan; kerusakan saat kembali dieskalasi ke Pemeliharaan.', status: 'Selesai & Terarsip', output: 'Paket 3 Dokumen PDF', actor: 'Sarpras & Arsip Unit', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'], url: routes.borrowingsIndex, cta: 'Lihat Arsip', room: 'qr' }
        ],
        maintenance: [
            { id: 'maintenance-01', step: 'TAHAP 01 / 05', title: '1. Pelaporan Kerusakan / Emergensi', desc: 'Pencatatan tiket Reguler atau Emergensi beserta kronologi dan bukti.', status: 'Menunggu Verifikasi', output: 'Tiket MNT-... & Lampiran', actor: 'Unit Pemilik / Pelapor', roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'], url: routes.maintenancesIndex, cta: 'Buat Tiket', room: 'lab' },
            { id: 'maintenance-02', step: 'TAHAP 02 / 05', title: '2. Konfirmasi Lapangan & Sarpras', desc: 'Pengamanan area dan penguncian status aset ke Maintenance.', status: 'Respons Diaktifkan', output: 'Audit Trail', actor: 'Kalab / Aslab & Sarpras', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'], url: routes.maintenancesIndex, cta: 'Verifikasi Tiket', room: 'qr' },
            { id: 'maintenance-03', step: 'TAHAP 03 / 05', title: '3. Penanganan Teknis & Biaya', desc: 'Diagnosa, penggantian komponen, dan pencatatan invoice di bengkel.', status: 'Dalam Penanganan', output: 'Rekap Biaya & Invoice', actor: 'Tim Pemeliharaan / Teknisi', roles: ['Admin', 'Tim Pemeliharaan', 'Sarpras'], url: routes.maintenancesIndex, cta: 'Update Penanganan', room: 'shop' },
            { id: 'maintenance-04', step: 'TAHAP 04 / 05', title: '4. Review & Keputusan Ketua STTI', desc: 'Laporan insiden darurat ditinjau langsung oleh pimpinan institusi.', status: 'Disetujui', output: 'Laporan Insiden Resmi', actor: 'Ketua STTI (Rektor)', roles: ['Admin', 'Rektor'], url: routes.maintenancesIndex, cta: 'Tinjau Keputusan', room: 'office' },
            { id: 'maintenance-05', step: 'TAHAP 05 / 05', title: '5. Penutupan & Sinkronisasi Aset', desc: 'BA Pemeliharaan terbit dan kondisi aset di Master Data diperbarui.', status: 'Selesai', output: 'BA Pemeliharaan PDF', actor: 'Sarpras / Teknisi', roles: ['Admin', 'Sarpras', 'Tim Pemeliharaan'], url: routes.maintenancesIndex, cta: 'Lihat Berita Acara', room: 'qr' }
        ],
        requests: [
            { id: 'requests-01', step: 'TAHAP 01 / 05', title: '1. Penyusunan Usulan Pengadaan', desc: 'Spesifikasi teknis, kuantitas, dan estimasi RAB.', status: 'Pending', output: 'Nomor REQ-... & RAB', actor: 'Unit Pengaju', roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'], url: routes.requestsIndex, cta: 'Ajukan Pengadaan', room: 'desk' },
            { id: 'requests-02', step: 'TAHAP 02 / 05', title: '2. Verifikasi Teknis Sarpras', desc: 'Pemeriksaan kesesuaian spesifikasi dan ketersediaan stok.', status: 'Diverifikasi', output: 'Catatan Verifikasi Teknis', actor: 'Bagian Sarpras', roles: ['Admin', 'Sarpras'], url: routes.requestsIndex, cta: 'Verifikasi Usulan', room: 'lab' },
            { id: 'requests-03', step: 'TAHAP 03 / 05', title: '3. Pengesahan Ketua STTI', desc: 'Peninjauan urgensi dan pengesahan anggaran pengadaan.', status: 'Disetujui', output: 'Lembar Persetujuan', actor: 'Ketua STTI (Rektor)', roles: ['Admin', 'Rektor'], url: routes.requestsIndex, cta: 'Proses Persetujuan', room: 'office' },
            { id: 'requests-04', step: 'TAHAP 04 / 05', title: '4. Pencairan Dana Keuangan', desc: 'Verifikasi pagu anggaran dan pencairan dana pengadaan.', status: 'Dana Cair', output: 'Bukti Pencairan', actor: 'Bagian Keuangan', roles: ['Admin', 'Keuangan'], url: routes.requestsIndex, cta: 'Proses Keuangan', room: 'finance' },
            { id: 'requests-05', step: 'TAHAP 05 / 05', title: '5. Penerimaan, Registrasi & QR', desc: 'Barang masuk ke Master Data Aset dan dicetak label QR Code.', status: 'Selesai', output: 'Unit Aset & Label QR', actor: 'Sarpras & Unit Pemilik', roles: ['Admin', 'Sarpras', 'Kalab', 'Aslab'], url: routes.assetsIndex, cta: 'Buka Master Data Aset', room: 'qr' }
        ]
    };
}
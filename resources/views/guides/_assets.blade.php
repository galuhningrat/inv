<div style="padding: 2rem;">
    <div
        style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 1rem 1.5rem; margin-bottom: 2rem;">
        <p style="margin: 0; color: #1e40af;">
            💡 <strong>Informasi:</strong> Formulir Tambah Aset bersifat <strong>dinamis</strong>. Kolom yang muncul
            akan menyesuaikan dengan Jenis Aset yang dipilih. Klik pada masing-masing kategori di bawah ini untuk
            melihat panduan pengisiannya.
        </p>
    </div>

    {{-- KOM --}}
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>1. Komputer & Periferal (KOM)</span>
            <span>▼</span>
        </div>
        <div class="accordion-body">
            <p><strong>Tujuan:</strong> Mencatat perangkat komputasi (Laptop, PC, Server, Monitor, Printer).</p>
            <ul class="field-list">
                <li><strong>Merek & Model:</strong> <span class="field-wajib">*</span> Wajib diisi (misal: Asus, X455LJ).</li>
                <li><strong>Jenis Perangkat:</strong> <span class="field-wajib">*</span> Pilih Laptop/Desktop untuk memunculkan field spesifikasi.</li>
                <li><strong>Spesifikasi:</strong> Isi Prosesor, RAM, Storage, dan OS jika perangkat komputasi. (Field ini akan hilang jika memilih Keyboard/Mouse).</li>
                <li><strong>Per Unit:</strong> Serial Number (S/N) wajib diisi. Untuk Laptop/PC, isi juga <em>Hostname</em> dan <em>MAC Address</em>.</li>
            </ul>
        </div>
    </div>

    {{-- TNH, GDG, PRS --}}
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>2. Tanah, Bangunan & Prasarana (TNH / GDG / PRS)</span>
            <span>▼</span>
        </div>
        <div class="accordion-body">
            <p><strong>Tujuan:</strong> Mencatat bidang tanah, gedung, dan prasarana kampus.</p>
            <p style="color: #dc2626; font-weight: bold;">Catatan: Kategori ini tidak memerlukan Merek/S/N. Kuantitas dikunci 1.</p>
            <ul class="field-list">
                <li><strong>Luas (m²):</strong> <span class="field-wajib">*</span> Wajib diisi angka.</li>
                <li><strong>Nomor Sertifikat / IMB:</strong> <span class="field-wajib">*</span> Wajib diisi.</li>
                <li><strong>Alamat / Kelurahan:</strong> <span class="field-wajib">*</span> Wajib diisi sesuai dokumen.</li>
                <li><strong>Upload Dokumen:</strong> Unggah scan/foto sertifikat (PDF/Gambar).</li>
            </ul>
        </div>
    </div>

    {{-- KPB & ARS --}}
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>3. Perpustakaan (KPB) & Arsip (ARS)</span>
            <span>▼</span>
        </div>
        <div class="accordion-body">
            <p><strong>KPB (Koleksi Perpustakaan):</strong> Untuk Buku/Jurnal. Wajib mengisi Judul, Penulis, dan No. Aksesi per unit.</p>
            <p><strong>ARS (Arsip):</strong> Untuk dokumen arsip institusi. Wajib mengisi Nama Arsip, Kode Arsip, dan Tingkat Akses.</p>
            <p style="color: #dc2626; font-weight: bold;">Catatan: Tidak perlu mengisi Merek dan Serial Number.</p>
        </div>
    </div>

    {{-- OTO --}}
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>4. Kendaraan Operasional (OTO)</span>
            <span>▼</span>
        </div>
        <div class="accordion-body">
            <p><strong>Tujuan:</strong> Mencatat Mobil, Motor, Truk, dll.</p>
            <ul class="field-list">
                <li><strong>Merek, Model, Tahun:</strong> <span class="field-wajib">*</span> Wajib diisi di form bagian atas.</li>
                <li><strong>Per Unit:</strong> Wajib mengisi <strong>Nomor Rangka (VIN)</strong>, <strong>Nomor Mesin</strong>, dan <strong>Nomor Polisi</strong>.</li>
                <li><strong>Dokumen:</strong> Unggah scan STNK pada kolom Upload STNK.</li>
            </ul>
        </div>
    </div>

    {{-- ATK & APK --}}
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>5. Alat Tulis (ATK) & Alat Perkakas (APK)</span>
            <span>▼</span>
        </div>
        <div class="accordion-body">
            <p><strong>ATK (Alat Tulis Kantor):</strong> Digunakan untuk Pulpen, Kertas, Map, Tinta Printer. Isi jenis ATK, ukuran, dan satuan kemasan. <strong>Tidak perlu Serial Number.</strong></p>
            <p><strong>APK (Alat & Perkakas):</strong> Digunakan untuk Obeng, Solder, Multimeter, dan Modul (Arduino). Jika memilih subkategori Listrik, isian Daya Listrik (Watt) akan muncul. Jika memilih Alat Ukur, isian Kalibrasi akan muncul.</p>
        </div>
    </div>

    {{-- KSC & MES --}}
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>6. Suku Cadang (KSC) & Mesin (MES)</span>
            <span>▼</span>
        </div>
        <div class="accordion-body">
            <p><strong>KSC (Komponen & Suku Cadang):</strong> Digunakan untuk mencatat stok barang habis pakai (Resistor, Oli, Baut). Wajib mengisi <strong>Stok Tersedia</strong> dan <strong>Satuan</strong>.</p>
            <p><strong>MES (Mesin):</strong> Digunakan untuk mencatat Mesin Lab, Mesin Kantor, dll. Isi sumber energi dan tahun pembuatan mesin.</p>
        </div>
    </div>

    {{-- Lainnya --}}
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>7. Kategori Lainnya (ELK, LAB, LAN)</span>
            <span>▼</span>
        </div>
        <div class="accordion-body">
            <p>Untuk kategori Elektronik (ELK), Laboratorium (LAB), dan Lainnya (LAN), silakan isi field yang muncul sesuai dengan karakteristik barang. Sistem akan otomatis menyembunyikan field yang tidak relevan.</p>
        </div>
    </div>
</div>
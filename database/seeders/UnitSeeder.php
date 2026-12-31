<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            // 1. Program Studi (Mahasiswa, Kaprodi, Dosen)
            ['name' => 'Teknik Mesin', 'category' => 'Unit Akademik (Program Studi)', 'type' => 'Prodi', 'asset_id_code' => 'TM'],
            ['name' => 'Teknik Elektro', 'category' => 'Unit Akademik (Program Studi)', 'type' => 'Prodi', 'asset_id_code' => 'TE'],
            ['name' => 'Teknik Informatika', 'category' => 'Unit Akademik (Program Studi)', 'type' => 'Prodi', 'asset_id_code' => 'TI'],
            // 2. Unit Mata Kuliah Umum (Dosen)
            ['name' => 'Unit Mata Kuliah Umum (MKU/MKDU)', 'category' => 'UPT', 'type' => 'UPT', 'asset_id_code' => 'MKDU'],
            // 3. Laboratorium (Kalab & Aslab)
            ['name' => 'Laboratorium Komputer', 'category' => 'Laboratorium', 'type' => 'Lab', 'asset_id_code' => 'LABKOM'],
            ['name' => 'Laboratorium Elektro', 'category' => 'Laboratorium', 'type' => 'Lab', 'asset_id_code' => 'LABEL'],
            ['name' => 'Laboratorium Mesin', 'category' => 'Laboratorium', 'type' => 'Lab', 'asset_id_code' => 'LABMS'],
            // 4. Unsur Pimpinan (Rektor)
            ['name' => 'Rektorat', 'category' => 'Unsur Pimpinan', 'type' => 'Pimpinan', 'asset_id_code' => 'REK'],
            // 5. Spesialisasi Sarpras (Sarpras, PJ Pengadaan, Tim Pemeliharaan)
            ['name' => 'Unit Perencanaan & Pengadaan (Procurement)', 'category' => 'Unit Sarana & Prasarana', 'type' => 'Sarpras', 'asset_id_code' => 'PRG'],
            ['name' => 'Unit Inventarisasi & Pergudangan (Aset)', 'category' => 'Unit Sarana & Prasarana', 'type' => 'Sarpras', 'asset_id_code' => 'INV'],
            ['name' => 'Unit Pemeliharaan & Perbaikan (Maintenance)', 'category' => 'Unit Sarana & Prasarana', 'type' => 'Sarpras', 'asset_id_code' => 'MNT'],
            // 6. Administrasi & Keuangan (Administrasi & Keuangan)
            ['name' => 'Unit Administrasi Umum & Keuangan (BAUK)', 'category' => 'Unit Administrasi & Keuangan', 'type' => 'Administrasi', 'asset_id_code' => 'BAUK'],
            ['name' => 'Unit Pelaksana Administrasi Akademik (BAAK)', 'category' => 'Unit Administrasi & Keuangan', 'type' => 'Administrasi', 'asset_id_code' => 'BAAK'],
            // 7. Operasional & Layanan Staf (Karyawan)
            ['name' => 'Unit Keamanan & Kebersihan (K3L)', 'category' => 'Unit Operasional & Layanan', 'type' => 'Karyawan', 'asset_id_code' => 'K3L'],
            ['name' => 'Unit Sumber Daya Manusia (SDM)', 'category' => 'Unit Operasional & Layanan', 'type' => 'Karyawan', 'asset_id_code' => 'SDM'],
            ['name' => 'Unit Kemahasiswaan & Alumni', 'category' => 'Unit Operasional & Layanan', 'type' => 'Karyawan', 'asset_id_code' => 'KMH'],
            ['name' => 'UPT Teknologi Informasi & Jaringan', 'category' => 'Unit Operasional & Layanan', 'type' => 'Karyawan', 'asset_id_code' => 'IT'],
            ['name' => 'UPT Perpustakaan Pusat', 'category' => 'Unit Operasional & Layanan', 'type' => 'Karyawan', 'asset_id_code' => 'LIB'],
        ];

        foreach ($units as $u) {
            Unit::updateOrCreate(['name' => $u['name']], $u);
        }
    }
}
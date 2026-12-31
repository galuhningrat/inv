<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StakeholderSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cari atau buat Unit yang dibutuhkan (termasuk MKDU)
        $unitRektorat = Unit::where('name', 'LIKE', '%Rektorat%')->first()
            ?? Unit::create(['name' => 'Rektorat', 'category' => 'Pimpinan', 'type' => 'biro']);
        $unitSarpras = Unit::where('name', 'LIKE', '%Fasilitas Umum%')->first()
            ?? Unit::create(['name' => 'Fasilitas Umum', 'category' => 'Sarpras', 'type' => 'biro']);
        $unitTI = Unit::where('name', 'LIKE', '%Informatika%')->first()
            ?? Unit::create(['name' => 'Teknik Informatika', 'category' => 'Akademik', 'type' => 'prodi', 'asset_id_code' => 'TI']);
        $unitTE = Unit::where('name', 'LIKE', '%Elektro%')->first()
            ?? Unit::create(['name' => 'Teknik Elektro', 'category' => 'Akademik', 'type' => 'prodi', 'asset_id_code' => 'TE']);
        $unitTM = Unit::where('name', 'LIKE', '%Mesin%')->first()
            ?? Unit::create(['name' => 'Teknik Mesin', 'category' => 'Akademik', 'type' => 'prodi', 'asset_id_code' => 'TM']);
        $unitUPA = Unit::where('name', 'LIKE', '%Administratif%')->first()
            ?? Unit::create(['name' => 'Unit Kerja Administratif', 'category' => 'Administrasi', 'type' => 'biro']);
        $unitMKDU = Unit::where('name', 'LIKE', '%MKDU%')->first()
            ?? Unit::create(['name' => 'MKDU (Mata Kuliah Dasar Umum)', 'category' => 'Akademik', 'type' => 'prodi', 'asset_id_code' => 'MKDU']);

        // 2. Hapus akun andre dan sandra jika ada di database
        User::whereIn('username', ['andre', 'sandra'])->delete();

        // 3. Daftar Lengkap Stakeholder STTI + Aslab Labkom (2 Akun untuk Rangkap Jabatan Dosen)
        $users = [
            // Ketua STTI
            ['name' => 'Muhammad Sugiarto, S.E., M.M.', 'username' => 'sugiharto', 'email' => 'sugiharto@stti.ac.id', 'level' => 'Rektor', 'unit_id' => $unitRektorat->id],

            // Kaprodi (Jabatan Utama + Akun Dosen Pengampu Mata Kuliah)
            ['name' => 'Elya Heryana, S.S.T., M.T.', 'username' => 'elya', 'email' => 'elya@stti.ac.id', 'level' => 'Kaprodi', 'unit_id' => $unitTM->id],
            ['name' => 'Elya Heryana, S.S.T., M.T.', 'username' => 'elya_dosen', 'email' => 'elya.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTM->id],

            ['name' => 'Bima Azis Kusuma, S.T., M.T.', 'username' => 'bima', 'email' => 'bima@stti.ac.id', 'level' => 'Kaprodi', 'unit_id' => $unitTI->id],
            ['name' => 'Bima Azis Kusuma, S.T., M.T.', 'username' => 'bima_dosen', 'email' => 'bima.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTI->id],

            // Kepala Laboratorium & Aslab (Jabatan Utama + Akun Dosen Pengampu Mata Kuliah)
            ['name' => 'Afif Yusuf, S.T., M.T.', 'username' => 'afif', 'email' => 'afif@stti.ac.id', 'level' => 'Kalab', 'unit_id' => $unitTM->id],
            ['name' => 'Afif Yusuf, S.T., M.T.', 'username' => 'afif_dosen', 'email' => 'afif.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTM->id],

            ['name' => 'Siswo Teguh Adinugraha, S.Kom.', 'username' => 'siswo', 'email' => 'siswo@stti.ac.id', 'level' => 'Kalab', 'unit_id' => $unitTI->id],
            ['name' => 'Siswo Teguh Adinugraha, S.Kom.', 'username' => 'siswo_dosen', 'email' => 'siswo.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTI->id],

            ['name' => 'Ryan Wibowo Dwijaksono, S.T.', 'username' => 'riyan', 'email' => 'riyan@stti.ac.id', 'level' => 'Kalab', 'unit_id' => $unitTE->id],
            ['name' => 'Ryan Wibowo Dwijaksono, S.T.', 'username' => 'riyan_dosen', 'email' => 'riyan.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTE->id],

            ['name' => 'Galuh Rokhmannudin', 'username' => 'galuh', 'email' => 'galuh@stti.ac.id', 'level' => 'Aslab', 'unit_id' => $unitTI->id],

            // Sarpras, Pemeliharaan, & Pengadaan (Jabatan Utama + Akun Dosen Pengampu Mata Kuliah)
            ['name' => 'Harry Darmawan, S.Kom.', 'username' => 'harry', 'email' => 'harry@stti.ac.id', 'level' => 'Sarpras', 'unit_id' => $unitSarpras->id],
            ['name' => 'Harry Darmawan, S.Kom.', 'username' => 'harry_dosen', 'email' => 'harry.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTI->id],

            ['name' => 'Zaky Mubarok, S.Farm.', 'username' => 'zaky', 'email' => 'zaky@stti.ac.id', 'level' => 'Tim Pemeliharaan', 'unit_id' => $unitSarpras->id],
            ['name' => 'Zaky Mubarok, S.Farm.', 'username' => 'zaky_dosen', 'email' => 'zaky.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],

            ['name' => 'Khaerul Rizal, S.Pd.', 'username' => 'rizal', 'email' => 'rizal@stti.ac.id', 'level' => 'PJ Pengadaan', 'unit_id' => $unitSarpras->id],
            ['name' => 'Khaerul Rizal, S.Pd.', 'username' => 'rizal_dosen', 'email' => 'rizal.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],

            // Keuangan (Staf Keuangan & Kepala Keuangan)
            ['name' => 'Rodlotun Nazilah, A.Md.Keb.', 'username' => 'nazilah', 'email' => 'nazilah@stti.ac.id', 'level' => 'Keuangan', 'unit_id' => $unitUPA->id],
            ['name' => "Azwan Halim Shohibudu'a, S.E., M.M.", 'username' => 'azwan', 'email' => 'azwan@stti.ac.id', 'level' => 'Keuangan', 'unit_id' => $unitUPA->id],

            // Administrasi, SDM, & Kemahasiswaan (Jabatan Utama + Akun Dosen Pengampu MKDU)
            ['name' => 'Utami Alifah Sukur, A.Md.Kes.', 'username' => 'tami', 'email' => 'tami@stti.ac.id', 'level' => 'Administrasi', 'unit_id' => $unitUPA->id],
            ['name' => 'Utami Alifah Sukur, A.Md.Kes.', 'username' => 'tami_dosen', 'email' => 'tami.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],

            ['name' => 'Ade Riadi, S.E.', 'username' => 'ade', 'email' => 'ade@stti.ac.id', 'level' => 'Administrasi', 'unit_id' => $unitUPA->id],
            ['name' => 'Ade Riadi, S.E.', 'username' => 'ade_dosen', 'email' => 'ade.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],

            ['name' => 'Ani Cahyani, S.Pd., M.Pd.', 'username' => 'ani', 'email' => 'ani@stti.ac.id', 'level' => 'Karyawan', 'unit_id' => $unitUPA->id],
            ['name' => 'Ani Cahyani, S.Pd., M.Pd.', 'username' => 'ani_dosen', 'email' => 'ani.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],

            ['name' => "Qa'is Ghaziyudin, S.Pd., M.Hum.", 'username' => 'qais', 'email' => 'qais@stti.ac.id', 'level' => 'Karyawan', 'unit_id' => $unitUPA->id],
            ['name' => "Qa'is Ghaziyudin, S.Pd., M.Hum.", 'username' => 'qais_dosen', 'email' => 'qais.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],

            // Dosen Pengampu Mata Kuliah — Prodi Teknik Mesin
            ['name' => 'Dewin Amsari Nasution, S.T., M.T.', 'username' => 'dewin', 'email' => 'dewin@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTM->id],
            ['name' => 'Abdul Hasanudin, S.T.', 'username' => 'abdul', 'email' => 'abdul@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTM->id],
            ['name' => 'Ishaq, S.T.', 'username' => 'ishaq', 'email' => 'ishaq@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTM->id],

            // Dosen Pengampu Mata Kuliah — Prodi Teknik Informatika
            ['name' => 'Fathi Nurdien Ali Rahman, S.Pd., M.Eng.', 'username' => 'fathi', 'email' => 'fathi@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTI->id],
            ['name' => 'Ade Paturohman, S.T., M.T.', 'username' => 'adepaturohman', 'email' => 'adepaturohman@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTI->id],
            ['name' => 'Iqbal Najmul Achyar, S.T.', 'username' => 'iqbal', 'email' => 'iqbal@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTI->id],

            // Dosen Pengampu Mata Kuliah — Prodi Teknik Elektro
            ['name' => 'Gulbudin Hekmatiar, S.T., M.T.', 'username' => 'gulbudin', 'email' => 'gulbudin@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTE->id],
            ['name' => 'Yogi Adi Nugraha, S.T., M.T.', 'username' => 'yogi', 'email' => 'yogi@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTE->id],
            ['name' => 'Suharno, S.T., M.T.', 'username' => 'suharno', 'email' => 'suharno@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTE->id],

            // Dosen Pengampu Mata Kuliah — MKDU
            ['name' => 'Hafidz Ridho Ansori, S.E., M.Ak.', 'username' => 'hafidz', 'email' => 'hafidz@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],
            ['name' => 'Muhammad Fadhil Suwarman, S.T., M.T.', 'username' => 'fadhil', 'email' => 'fadhil@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],
            ['name' => 'Saeful Rohman, S.Si., M.Pd.', 'username' => 'saeful', 'email' => 'saeful@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],
            ['name' => "Syahidah A'yun, S.Si.", 'username' => 'syahidah', 'email' => 'syahidah@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],
        ];

        // 4. Upsert ke Database tanpa menghapus tanda tangan/profil yang sudah ada
        foreach ($users as $u) {
            $existing = User::where('username', $u['username'])->first();
            if ($existing) {
                $existing->update([
                    'name' => $u['name'],
                    'email' => $u['email'],
                    'level' => $u['level'],
                    'unit_id' => $u['unit_id'],
                    'status' => 'Aktif',
                ]);
                if (empty($existing->identity_number) && $u['level'] !== 'Aslab') {
                    $existing->update(['identity_number' => 'STTI-' . strtoupper($u['username'])]);
                }
            } else {
                User::create([
                    'name' => $u['name'],
                    'username' => $u['username'],
                    'email' => $u['email'],
                    'password' => Hash::make('1234'),
                    'level' => $u['level'],
                    'unit_id' => $u['unit_id'],
                    'status' => 'Aktif',
                ]);
                if (empty($existing->identity_number) && $u['level'] !== 'Aslab') {
                    $existing->update(['identity_number' => 'STTI-' . strtoupper($u['username'])]);
                }
            }
        }
    }
}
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
        $unitSarprasGudang = Unit::where('name', 'Unit Inventarisasi & Pergudangan (Aset)')->first() ?? Unit::create(['name' => 'Unit Inventarisasi & Pergudangan (Aset)', 'category' => 'Unit Sarana & Prasarana', 'type' => 'Sarpras']);
        $unitSarprasPengadaan = Unit::where('name', 'Unit Perencanaan & Pengadaan (Procurement)')->first() ?? Unit::create(['name' => 'Unit Perencanaan & Pengadaan (Procurement)', 'category' => 'Unit Sarana & Prasarana', 'type' => 'Sarpras']);
        $unitSarprasMaint = Unit::where('name', 'Unit Pemeliharaan & Perbaikan (Maintenance)')->first() ?? Unit::create(['name' => 'Unit Pemeliharaan & Perbaikan (Maintenance)', 'category' => 'Unit Sarana & Prasarana', 'type' => 'Sarpras']);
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
            ['name' => 'Harry Darmawan, S.Kom.', 'username' => 'harry', 'email' => 'harry@stti.ac.id', 'level' => 'Sarpras', 'unit_id' => $unitSarprasGudang->id],
            ['name' => 'Harry Darmawan, S.Kom.', 'username' => 'harry_dosen', 'email' => 'harry.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitTI->id],

            ['name' => 'Zaky Mubarok, S.Farm.', 'username' => 'zaky', 'email' => 'zaky@stti.ac.id', 'level' => 'Sarpras', 'unit_id' => $unitSarprasMaint->id],
            ['name' => 'Zaky Mubarok, S.Farm.', 'username' => 'zaky_dosen', 'email' => 'zaky.dosen@stti.ac.id', 'level' => 'Dosen', 'unit_id' => $unitMKDU->id],

            ['name' => 'Khaerul Rizal, S.Pd.', 'username' => 'rizal', 'email' => 'rizal@stti.ac.id', 'level' => 'Sarpras', 'unit_id' => $unitSarprasPengadaan->id],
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

                // 4. Upsert ke Database dengan format dummy NIDN / NIP / NIK realistis (mudah diedit saat data asli tersedia)
        $nidnMap = [
            'sugiharto' => '0410057501',
            'elya' => '0412088201', 'elya_dosen' => '0412088201',
            'bima' => '0415038802', 'bima_dosen' => '0415038802',
            'afif' => '0420068603', 'afif_dosen' => '0420068603',
            'siswo' => '0418098704', 'siswo_dosen' => '0418098704',
            'riyan' => '0422119005', 'riyan_dosen' => '0422119005',
            'harry' => '0405049106', 'harry_dosen' => '0405049106',
            'zaky' => '0414079207', 'zaky_dosen' => '0414079207',
            'rizal' => '0419028908', 'rizal_dosen' => '0419028908',
            'tami' => '0425089309', 'tami_dosen' => '0425089309',
            'ade' => '0408108510', 'ade_dosen' => '0408108510',
            'ani' => '3209015204880001', 'ani_dosen' => '0412048811',
            'qais' => '3209011708900002', 'qais_dosen' => '0417089012',
            'nazilah' => '199403122021022001',
            'azwan' => '198811052018011002',
            'dewin' => '0411038713',
            'abdul' => '0416098414',
            'ishaq' => '0423058915',
            'fathi' => '0409129016',
            'adepaturohman' => '0414068817',
            'iqbal' => '0427019218',
            'gulbudin' => '0403088519',
            'yogi' => '0419118720',
            'suharno' => '0407028121',
            'hafidz' => '0421048922',
            'fadhil' => '0413079123',
            'saeful' => '0428098624',
            'syahidah' => '0406059325',
            'galuh' => null,
        ];

        foreach ($users as $u) {
            $uname = $u['username'];
            $dummyIdentity = array_key_exists($uname, $nidnMap) ? $nidnMap[$uname] : null;
            $existing = User::where('username', $uname)->first();
            if ($existing) {
                $updateData = [
                    'name' => $u['name'],
                    'email' => $u['email'],
                    'level' => $u['level'],
                    'unit_id' => $u['unit_id'],
                    'status' => 'Aktif',
                ];
                if (empty($existing->identity_number) || str_starts_with((string) $existing->identity_number, 'STTI-')) {
                    $updateData['identity_number'] = $dummyIdentity;
                }
                $existing->update($updateData);
            } else {
                User::create([
                    'name' => $u['name'],
                    'username' => $uname,
                    'email' => $u['email'],
                    'password' => Hash::make('1234'),
                    'level' => $u['level'],
                    'unit_id' => $u['unit_id'],
                    'identity_number' => $dummyIdentity,
                    'status' => 'Aktif',
                ]);
            }
        }

                // Lengkapi No. HP / WhatsApp dummy bagi akun yang belum terisi
        $hpSeq = 1;
        foreach (User::orderBy('id')->get() as $usr) {
            if (empty($usr->phone)) {
                $usr->update(['phone' => '081224001' . str_pad((string) $hpSeq, 3, '0', STR_PAD_LEFT)]);
            }
            $hpSeq++;
        }

        // Lengkapi NIM dummy bagi akun Mahasiswa yang belum memiliki identity_number
        $mhsSeq = 1;
        foreach (User::where('level', 'Mahasiswa')->orderBy('id')->get() as $mhs) {
            if (empty($mhs->identity_number)) {
                $mhs->update(['identity_number' => '230101' . str_pad((string) $mhsSeq, 3, '0', STR_PAD_LEFT)]);
            }
            $mhsSeq++;
        }
    }
}

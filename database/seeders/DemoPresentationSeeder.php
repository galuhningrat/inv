<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\AssetReceipt;
use App\Models\AssetRequest;
use App\Models\AssetType;
use App\Models\Borrowing;
use App\Models\BorrowingEvent;
use App\Models\BorrowingItem;
use App\Models\IntangibleAsset;
use App\Models\Maintenance;
use App\Models\MaintenanceCostItem;
use App\Models\MaintenanceIncident;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoPresentationSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('DemoPresentationSeeder dilarang dijalankan pada environment production.');
        }

        if ($this->demoDataAlreadySeeded()) {
            $this->runReminderCommands();
            $this->command?->info('✅ Data demo sudah tersedia; pengingat operasional diperiksa tanpa membuat duplikasi.');

            return;
        }

        $sarpras   = User::where('username', 'harry')->first() ?? User::where('level', 'Sarpras')->first() ?? User::first();
        $pengadaan = User::where('username', 'rizal')->first() ?? User::where('level', 'Sarpras')->whereHas('unit', fn ($q) => $q->where('name', 'LIKE', '%Pengadaan%'))->first() ?? $sarpras;
        $keuangan  = User::where('username', 'nazilah')->first() ?? User::where('level', 'Keuangan')->first() ?? $sarpras;
        $rektor    = User::where('username', 'sugiharto')->first() ?? User::where('level', 'Rektor')->first() ?? $sarpras;
        $kalabTI   = User::where('username', 'siswo')->first() ?? User::where('level', 'Kalab')->first() ?? $sarpras;
        $teknisi   = User::where('username', 'zaky')->first() ?? User::where('level', 'Sarpras')->whereHas('unit', fn ($q) => $q->where('name', 'LIKE', '%Pemeliharaan%'))->first() ?? $sarpras;
        $aslab     = User::where('username', 'galuh')->first() ?? User::where('level', 'Aslab')->first() ?? $sarpras;

        $unitTI  = Unit::where('name', 'LIKE', '%Informatika%')->first() ?? Unit::first();
        $unitLab = Unit::where('name', 'LIKE', '%Laboratorium Komputer%')->first() ?? $unitTI;
        $unitIT  = Unit::where('name', 'LIKE', '%IT%')->first() ?? $unitTI;

        // A. Aset Non-Fisik (1 Aktif Panjang, 1 Mendekati Kedaluwarsa H-7, 1 Kedaluwarsa H+2)
        $iaActive = IntangibleAsset::create([
            'name'                => 'Google Workspace for Education Plus',
            'category'            => 'Software',
            'vendor'              => 'Google Asia Pacific',
            'billing_model'       => 'Langganan Tahunan',
            'license_type'        => 'Subscription',
            'price'               => 12500000,
            'quota'               => '500 Akun Mahasiswa & Dosen',
            'activation_date'     => now('Asia/Jakarta')->subMonths(4)->toDateString(),
            'expiry_date'         => now('Asia/Jakarta')->addMonths(8)->toDateString(),
            'reminder_days'       => 30,
            'unit_id'             => $unitIT->id,
            'pic_id'              => $aslab->id,
            'access_url'          => 'https://google.com',
            'product_key'         => 'GW-STTI-2026-9981-PLUS',
            'assigned_user_email' => 'admin@stti.ac.id',
            'status'              => 'Aktif',
            'created_by'          => $sarpras->id,
        ]);

        $iaExpiring = IntangibleAsset::create([
            'name'                => 'Lisensi Microsoft 365 A3 Kampus',
            'category'            => 'Software',
            'vendor'              => 'PT Mitra Integrasi Informatika',
            'billing_model'       => 'Langganan Tahunan',
            'license_type'        => 'Subscription',
            'price'               => 12500000,
            'quota'               => '50 Lisensi Staf & Dosen',
            'activation_date'     => now('Asia/Jakarta')->subDays(358)->toDateString(),
            'expiry_date'         => now('Asia/Jakarta')->addDays(7)->toDateString(),
            'reminder_days'       => 30,
            'unit_id'             => $unitTI->id,
            'pic_id'              => $kalabTI->id,
            'access_url'          => 'https://microsoft.com',
            'product_key'         => 'M365-STTI-2026-A3-7741',
            'assigned_user_email' => 'it@stti.ac.id',
            'status'              => 'Aktif',
            'created_by'          => $sarpras->id,
        ]);

        $iaExpired = IntangibleAsset::create([
            'name'                => 'SSL Wildcard & Domain stti-cirebon.ac.id',
            'category'            => 'Domain/Hosting',
            'vendor'              => 'PANDI / Rumahweb',
            'billing_model'       => 'Tahunan',
            'license_type'        => 'Subscription',
            'price'               => 1200000,
            'quota'               => '1 Domain Utama',
            'activation_date'     => now('Asia/Jakarta')->subYear()->subDays(2)->toDateString(),
            'expiry_date'         => now('Asia/Jakarta')->subDays(2)->toDateString(),
            'reminder_days'       => 14,
            'unit_id'             => $unitIT->id,
            'pic_id'              => $aslab->id,
            'access_url'          => 'https://rumahweb.com',
            'product_key'         => 'SSL-STTI-WC-2025-4410',
            'assigned_user_email' => 'webmaster@stti.ac.id',
            'status'              => 'Aktif',
            'created_by'          => $sarpras->id,
        ]);

        // B. Pengajuan 5 Item Pending (DemoFiveItemsRequestSeeder) + 1 Pengajuan Selesai Diterima ber-FPB
        $this->call(DemoFiveItemsRequestSeeder::class);

        $typeKomputer = AssetType::first()?->id;
        $reqDone = AssetRequest::create([
            'requester_id'     => $sarpras->id,
            'unit_id'          => $unitLab->id,
            'request_type'     => 'pengadaan',
            'priority'         => 'Normal',
            'alasan_pengajuan' => 'Pengadaan Baru',
            'reason'           => 'Penambahan perangkat praktikum jaringan Laboratorium Komputer',
            'status'           => 'Diterima',
            'verified_by'      => $pengadaan->id,
            'verified_at'      => now('Asia/Jakarta')->subDays(3),
            'approved_by'      => $rektor->id,
            'approved_at'      => now('Asia/Jakarta')->subDays(2),
            'disbursed_by'     => $keuangan->id,
            'disbursed_at'     => now('Asia/Jakarta')->subDay(),
            'confirmed_by'     => $pengadaan->id,
            'confirmed_at'     => now('Asia/Jakarta')->subHours(6),
        ]);

        $doneItem = DB::table('asset_request_items')->insertGetId([
            'asset_request_id'         => $reqDone->id,
            'unit_id'                  => $unitLab->id,
            'item_type'                => 'Fisik',
            'sifat_barang'             => 'Tidak Habis Pakai',
            'asset_type_id'            => $typeKomputer,
            'category'                 => 'Komputer & Periferal',
            'item_name'                => 'Routerboard Mikrotik RB4011iGS+RM',
            'specification'            => '10x Gigabit Port, SFP+ 10Gbps, Quad-Core 1.4GHz',
            'quantity'                 => 2,
            'received_quantity'        => 2,
            'unit'                     => 'Unit',
            'estimated_price_per_unit' => 3200000,
            'alasan_pengajuan'         => 'Pengadaan Baru',
            'reason'                   => 'Praktikum Jaringan Lanjut',
            'priority'                 => 'Normal',
            'approval_status'          => 'approved',
            'approved_by'              => $rektor->id,
            'approved_at'              => now('Asia/Jakarta')->subDays(2),
            'created_at'               => now('Asia/Jakarta')->subDays(3),
            'updated_at'               => now('Asia/Jakarta')->subHours(4),
        ]);

        AssetReceipt::create([
            'receipt_number'        => AssetReceipt::generateNumber(now('Asia/Jakarta')),
            'asset_request_id'      => $reqDone->id,
            'received_date'         => now('Asia/Jakarta')->toDateString(),
            'received_by'           => $sarpras->id,
            'receiver_name'         => $sarpras->name,
            'procurement_head_name' => $pengadaan->name,
            'recipient_department'  => $unitLab->name,
            'notes'                 => 'Diterima lengkap 2 unit beserta adaptor original dan bracket rackmount.',
            'items_snapshot'        => [[
                'name'          => 'Routerboard Mikrotik RB4011iGS+RM',
                'specification' => '10x Gigabit Port, SFP+ 10Gbps, Quad-Core 1.4GHz',
                'quantity'      => 2,
                'unit'          => 'Unit',
            ]],
        ]);

        // C. Peminjaman Multi-Aset (1 Aktif & 1 Terlambat Jatuh Tempo)
        $availAssets = Asset::where('status', 'Tersedia')->take(4)->get();
        if ($availAssets->count() >= 3) {
            // 1. Peminjaman Aktif (2 Unit)
            $brwActive = Borrowing::create([
                'asset_id'             => $availAssets[0]->id,
                'borrower_name'        => $aslab->name,
                'borrower_role'        => 'Staff',
                'borrower_user_id'     => $aslab->id,
                'borrower_phone'       => '081392637640',
                'requester_unit_id'    => $unitTI->id,
                'usage_location'       => 'Aula Utama Kampus STTI',
                'borrow_date'          => now('Asia/Jakarta')->subDay()->toDateString(),
                'return_date'          => now('Asia/Jakarta')->addDays(2)->toDateString(),
                'purpose'              => 'Seminar Nasional Teknologi Informasi & Workshop IoT',
                'status'               => 'Dipinjam',
                'approved_by'          => $rektor->id,
                'sarpras_reviewed_by'  => $sarpras->id,
                'sarpras_reviewed_at'  => now('Asia/Jakarta')->subDay(),
                'rektor_approved_by'   => $rektor->id,
                'rektor_approved_at'   => now('Asia/Jakarta')->subDay(),
                'handed_over_by'       => $sarpras->id,
                'handed_over_at'       => now('Asia/Jakarta')->subDay(),
                'guarantee_description' => 'Kartu Tanda Pegawai / Aslab STTI',
            ]);

            foreach ([$availAssets[0], $availAssets[1]] as $ast) {
                BorrowingItem::create([
                    'borrowing_id'         => $brwActive->id,
                    'asset_id'             => $ast->id,
                    'asset_code_snapshot'  => $ast->asset_id,
                    'asset_name_snapshot'  => $ast->batch?->name,
                    'owner_unit_id'        => $ast->unit_id,
                    'owner_unit_snapshot'  => $ast->unit?->name,
                    'requested_quantity'   => 1,
                    'approved_quantity'    => 1,
                    'handed_over_quantity' => 1,
                    'returned_quantity'    => 0,
                    'lost_quantity'        => 0,
                    'unit'                 => 'Unit',
                    'handover_condition'   => 'B',
                ]);
                $ast->update(['status' => 'Dipinjam']);
            }

            BorrowingEvent::create([
                'borrowing_id' => $brwActive->id,
                'actor_id'     => $sarpras->id,
                'event'        => 'handed_over',
                'from_status'  => 'Disetujui',
                'to_status'    => 'Dipinjam',
                'notes'        => 'Serah terima 2 unit perangkat untuk kegiatan seminar.',
            ]);

            // 2. Peminjaman Terlambat (Jatuh tempo 3 hari lalu -> memicu reminder otomatis)
            $brwOverdue = Borrowing::create([
                'asset_id'           => $availAssets[2]->id,
                'borrower_name'      => 'Pak Bima',
                'borrower_role'      => 'Dosen',
                'borrower_user_id'   => User::where('username', 'bima')->value('id') ?? $aslab->id,
                'borrower_phone'     => '085224119900',
                'requester_unit_id'  => $unitTI->id,
                'usage_location'     => 'Ruang Kelas 002',
                'borrow_date'        => now('Asia/Jakarta')->subDays(6)->toDateString(),
                'return_date'        => now('Asia/Jakarta')->subDays(3)->toDateString(),
                'purpose'            => 'Praktikum Jaringan Komputer & Presentasi Kelas',
                'status'             => 'Dipinjam',
                'approved_by'        => $rektor->id,
                'sarpras_reviewed_by' => $sarpras->id,
                'sarpras_reviewed_at' => now('Asia/Jakarta')->subDays(6),
                'rektor_approved_by' => $rektor->id,
                'rektor_approved_at' => now('Asia/Jakarta')->subDays(6),
                'handed_over_by'     => $sarpras->id,
                'handed_over_at'     => now('Asia/Jakarta')->subDays(6),
            ]);

            BorrowingItem::create([
                'borrowing_id'         => $brwOverdue->id,
                'asset_id'             => $availAssets[2]->id,
                'asset_code_snapshot'  => $availAssets[2]->asset_id,
                'asset_name_snapshot'  => $availAssets[2]->batch?->name,
                'owner_unit_id'        => $availAssets[2]->unit_id,
                'owner_unit_snapshot'  => $availAssets[2]->unit?->name,
                'requested_quantity'   => 1,
                'approved_quantity'    => 1,
                'handed_over_quantity' => 1,
                'returned_quantity'    => 0,
                'lost_quantity'        => 0,
                'unit'                 => 'Unit',
                'handover_condition'   => 'B',
            ]);
            $availAssets[2]->update(['status' => 'Dipinjam']);
        }

        // D. Pemeliharaan (1 Rutin Selesai dengan Rincian Biaya + 1 Emergensi Menunggu Review Rektor)
        $mntAssets = Asset::where('status', 'Tersedia')->skip(1)->take(2)->get();
        if ($mntAssets->count() >= 2) {
            $mntRoutine = Maintenance::create([
                'asset_id'             => $mntAssets[0]->id,
                'type'                 => 'Preventif',
                'maintenance_date'     => now('Asia/Jakarta')->subDays(4)->toDateString(),
                'cost'                 => 350000,
                'description'          => 'Pembersihan berkala, penggantian thermal paste, dan pengecekan kesehatan SSD.',
                'technician'           => $teknisi->name,
                'status'               => 'Selesai',
                'recorded_by'          => $sarpras->id,
                'verified_by'          => $kalabTI->id,
                'verified_at'          => now('Asia/Jakarta')->subDays(4),
                'verification_notes'   => 'Disetujui untuk pemeliharaan rutin semester.',
                'completion_condition' => 'Baik',
            ]);

            MaintenanceCostItem::create([
                'maintenance_id' => $mntRoutine->id,
                'category'       => 'Suku Cadang dan Bahan',
                'description'    => 'Thermal Paste Arctic MX-4 & Pembersih Kontak Elektrik',
                'quantity'       => 2,
                'unit_price'     => 175000,
                'subtotal'       => 350000,
            ]);

            $mntEmergency = Maintenance::create([
                'asset_id'             => $mntAssets[1]->id,
                'type'                 => 'Emergensi',
                'maintenance_date'     => now('Asia/Jakarta')->toDateString(),
                'cost'                 => 1450000,
                'description'          => 'Terjadi korsleting pada modul power supply saat praktikum sehingga perangkat mati mendadak dan mengeluarkan bau hangus.',
                'technician'           => 'CV Cirebon Tech Solution',
                'status'               => 'Laporan Menunggu Review Ketua STTI',
                'recorded_by'          => $aslab->id,
                'verified_by'          => $kalabTI->id,
                'verified_at'          => now('Asia/Jakarta')->subHours(3),
                'verification_notes'   => 'Urgensi tinggi terkonfirmasi, aliran listrik sudah diputus.',
                'completion_condition' => 'Rusak Berat',
            ]);

            MaintenanceIncident::create([
                'maintenance_id'          => $mntEmergency->id,
                'detected_at'             => now('Asia/Jakarta')->subHours(4),
                'location'                => 'Laboratorium Komputer',
                'chronology'              => 'Pada pukul 09.15 WIB saat praktikum berlangsung, PSU mengalami lonjakan arus dan mati total.',
                'incident_condition'      => 'Modul power supply mengeluarkan bau hangus.',
                'operational_impact'      => '1 unit workstation tidak dapat beroperasi; MCB lab sempat turun.',
                'urgency'                 => 'Tinggi',
                'unit_confirmed_by'       => $kalabTI->id,
                'unit_confirmed_at'       => now('Asia/Jakarta')->subHours(3)->subMinutes(50),
                'unit_confirmation_notes' => 'Kondisi dan dampak insiden dikonfirmasi oleh koordinator unit.',
                'emergency_activated_by'  => $sarpras->id,
                'emergency_activated_at'  => now('Asia/Jakarta')->subHours(3)->subMinutes(35),
                'priority'                => 'Kritis',
                'vendor_name'             => 'CV Cirebon Tech Solution',
                'vendor_contact'          => '081223344556',
                'technician_type'         => 'Eksternal',
                'technician_name'         => 'CV Cirebon Tech Solution',
                'technician_contact'      => '081223344556',
                'response_started_at'     => now('Asia/Jakarta')->subHours(3)->subMinutes(30),
                'area_secured'            => true,
                'emergency_actions'       => 'Memutus aliran listrik meja praktikum dan mengamankan area.',
                'recommendation'          => 'Perlu penggantian unit power supply baru dan pemasangan stabilizer tegangan pada jalur meja praktikum.',
            ]);

            MaintenanceCostItem::create([
                'maintenance_id' => $mntEmergency->id,
                'category'       => 'Suku Cadang dan Jasa Vendor',
                'description'    => 'Penggantian Power Supply 650W 80+ Bronze & Jasa Teknisi Eksternal',
                'quantity'       => 1,
                'unit_price'     => 1450000,
                'subtotal'       => 1450000,
            ]);

            $mntAssets[1]->update(['status' => 'Maintenance', 'condition' => 'Rusak Berat']);
        }

        // E. Catat ringkasan awal ke ActivityLog agar kontainer tab per modul terisi rapi
        DB::table('activity_logs')->insert([
            [
                'user_id'     => $sarpras->id,
                'module'      => 'requests',
                'action'      => 'REQUEST_CREATED',
                'description' => "Membuat pengajuan 5 item kebutuhan operasional ({$reqDone->request_id} & REQ-001)",
                'ip_address'  => '127.0.0.1',
                'created_at'  => now('Asia/Jakarta')->subHours(5),
                'updated_at'  => now('Asia/Jakarta')->subHours(5),
            ],
            [
                'user_id'     => $sarpras->id,
                'module'      => 'intangible',
                'action'      => 'INTANGIBLE_CREATED',
                'description' => "Mendaftarkan aset non-fisik {$iaExpiring->name} & {$iaActive->name}",
                'ip_address'  => '127.0.0.1',
                'created_at'  => now('Asia/Jakarta')->subHours(4),
                'updated_at'  => now('Asia/Jakarta')->subHours(4),
            ],
            [
                'user_id'     => $sarpras->id,
                'module'      => 'borrowings',
                'action'      => 'BORROWING_HANDED_OVER',
                'description' => 'Menyerahkan aset peminjaman operasional kampus dan memantau jatuh tempo pengembalian',
                'ip_address'  => '127.0.0.1',
                'created_at'  => now('Asia/Jakarta')->subHours(3),
                'updated_at'  => now('Asia/Jakarta')->subHours(3),
            ],
            [
                'user_id'     => $sarpras->id,
                'module'      => 'maintenance',
                'action'      => 'MAINTENANCE_EMERGENCY_ACTIVATED',
                'description' => 'Mengaktifkan respons darurat pemeliharaan dan menyusun rekomendasi untuk Ketua STTI',
                'ip_address'  => '127.0.0.1',
                'created_at'  => now('Asia/Jakarta')->subHours(2),
                'updated_at'  => now('Asia/Jakarta')->subHours(2),
            ],
        ]);

        // F. Jalankan pengingat otomatis agar lonceng notifikasi di header langsung terisi
        $this->runReminderCommands();

        $this->command?->info('✅ DemoPresentationSeeder selesai: seluruh 9 modul, notifikasi pengingat, dan log aktivitas siap digunakan!');
    }

    private function demoDataAlreadySeeded(): bool
    {
        $borrowingPurposes = [
            'Seminar Nasional Teknologi Informasi & Workshop IoT',
            'Praktikum Jaringan Komputer & Presentasi Kelas',
        ];
        $maintenanceDescriptions = [
            'Pembersihan berkala, penggantian thermal paste, dan pengecekan kesehatan SSD.',
            'Terjadi korsleting pada modul power supply saat praktikum sehingga perangkat mati mendadak dan mengeluarkan bau hangus.',
        ];

        return Borrowing::query()->whereIn('purpose', $borrowingPurposes)->count() === 2
            && Maintenance::query()->whereIn('description', $maintenanceDescriptions)->count() === 2
            && MaintenanceIncident::query()->whereHas('maintenance', fn ($query) => $query->where('description', $maintenanceDescriptions[1]))->exists();
    }

    private function runReminderCommands(): void
    {
        foreach (['intangible:check-expiry', 'borrowings:remind-overdue'] as $command) {
            if (Artisan::call($command) !== 0) {
                throw new RuntimeException("Command pengingat gagal: {$command}");
            }
        }
    }
}

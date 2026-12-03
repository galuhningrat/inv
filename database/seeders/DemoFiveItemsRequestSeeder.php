<?php

namespace Database\Seeders;

use App\Models\AssetRequest;
use App\Models\AssetType;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoFiveItemsRequestSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Hapus pengajuan lama sisa percobaan sebelumnya agar bersih
            DB::table('asset_request_items')->delete();
            DB::table('asset_requests')->delete();

            $user = User::where('level', 'Sarpras')->first()
                ?? User::where('level', 'Admin')->first()
                ?? User::first();

            $unit = Unit::where('name', 'ilike', '%Umum%')
                ->orWhere('name', 'ilike', '%Rektorat%')
                ->orWhere('category', 'umum')
                ->first() ?? Unit::first();

            $unitId = $unit->id;

            // Pastikan user sarpras juga berada di unit tersebut
            if ($user && $user->unit_id !== $unitId) {
                $user->update(['unit_id' => $unitId]);
            }

            $request = AssetRequest::create([
                'requester_id'     => $user->id,
                'unit_id'          => $unitId,
                'request_type'     => 'pengadaan',
                'priority'         => 'Normal',
                'alasan_pengajuan' => 'Pengadaan Baru',
                'reason'           => 'Pengajuan kebutuhan operasional (Fisik, Non-Fisik Software & Domain, dan ATK)',
                'status'           => 'Pending',
            ]);

            $typeKomputer  = AssetType::where('name', 'ilike', '%Komputer%')->first()?->id ?? AssetType::first()?->id;
            $typeAtk       = AssetType::where('name', 'ilike', '%ATK%')->orWhere('name', 'ilike', '%Alat Tulis%')->first()?->id;
            $typeFurniture = AssetType::where('name', 'ilike', '%Furniture%')->orWhere('name', 'ilike', '%Mebel%')->first()?->id ?? $typeKomputer;

            $items = [
                [
                    'item_type'                => 'Fisik',
                    'sifat_barang'             => 'Tidak Habis Pakai',
                    'asset_type_id'            => $typeKomputer,
                    'category'                 => 'Komputer & Periferal',
                    'item_name'                => 'Laptop ASUS ROG Zephyrus G14',
                    'specification'            => 'Ryzen 9, RAM 32GB, SSD 1TB, RTX 4060',
                    'quantity'                 => 2,
                    'unit'                     => 'Unit',
                    'estimated_price_per_unit' => 25000000,
                    'alasan_pengajuan'         => 'Pengadaan Baru',
                    'reason'                   => 'Pengadaan Baru',
                    'priority'                 => 'Normal',
                ],
                [
                    'item_type'                => 'Non-Fisik',
                    'sifat_barang'             => 'Tidak Habis Pakai',
                    'asset_type_id'            => null,
                    'category'                 => 'Software',
                    'item_name'                => 'Lisensi Microsoft 365 Business',
                    'specification'            => '1 Tahun, 50 User',
                    'quantity'                 => 1,
                    'unit'                     => 'Lisensi',
                    'estimated_price_per_unit' => 1500000,
                    'alasan_pengajuan'         => 'Pengadaan Baru',
                    'reason'                   => 'Pengadaan Baru',
                    'priority'                 => 'Normal',
                ],
                [
                    'item_type'                => 'Fisik',
                    'sifat_barang'             => 'Habis Pakai',
                    'asset_type_id'            => $typeAtk,
                    'category'                 => 'ATK',
                    'item_name'                => 'Kertas HVS A4 80gr',
                    'specification'            => '1 Rim isi 500 lembar',
                    'quantity'                 => 10,
                    'unit'                     => 'Rim',
                    'estimated_price_per_unit' => 55000,
                    'alasan_pengajuan'         => 'Pengisian Kembali',
                    'reason'                   => 'Pengisian Kembali',
                    'priority'                 => 'Mendesak',
                ],
                [
                    'item_type'                => 'Non-Fisik',
                    'sifat_barang'             => 'Tidak Habis Pakai',
                    'asset_type_id'            => null,
                    'category'                 => 'Domain/Hosting',
                    'item_name'                => 'Domain stti-lab.ac.id',
                    'specification'            => 'Perpanjangan 1 Tahun',
                    'quantity'                 => 1,
                    'unit'                     => 'Domain',
                    'estimated_price_per_unit' => 250000,
                    'alasan_pengajuan'         => 'Pengadaan Baru',
                    'reason'                   => 'Pengadaan Baru',
                    'priority'                 => 'Normal',
                ],
                [
                    'item_type'                => 'Fisik',
                    'sifat_barang'             => 'Tidak Habis Pakai',
                    'asset_type_id'            => $typeFurniture,
                    'category'                 => 'Furniture',
                    'item_name'                => 'Kursi Kerja Ergonomis',
                    'specification'            => 'Adjustable, Mesh, Warna Hitam',
                    'quantity'                 => 5,
                    'unit'                     => 'Unit',
                    'estimated_price_per_unit' => 1200000,
                    'alasan_pengajuan'         => 'Pengadaan Baru',
                    'reason'                   => 'Pengadaan Baru',
                    'priority'                 => 'Normal',
                ],
            ];

            foreach ($items as $raw) {
                DB::table('asset_request_items')->insert(array_merge($raw, [
                    'asset_request_id' => $request->id,
                    'unit_id'          => $unitId,
                    'approval_status'  => 'Pending',
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]));
            }

            $this->command?->info("✅ Pengajuan {$request->request_id} (Unit: {$unit->name}) berhasil dibuat dengan 5 item sesuai spesifikasi (Total: Rp 58.300.000)!");
        });
    }
}
<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Cari unit IT atau Rektorat untuk tempat admin bernaung
        $unit = Unit::where('name', 'LIKE', '%Unit IT%')
            ->orWhere('name', 'LIKE', '%Rektorat%')
            ->first() ?? Unit::first();

        User::updateOrCreate(
            ['username' => 'admin'], // Kunci unik
            [
                'name' => 'Administrator',
                'email' => 'admin@stti.ac.id',
                'password' => Hash::make('1234'),
                'level' => 'Admin', // 🔥 Level ini yang memberikan FULL ACCESS
                'unit_id' => $unit?->id,
                'status' => 'Aktif',
            ]
        );

        $this->command->info('✅ Akun Administrator berhasil dibuat/diperbarui.');
    }
}

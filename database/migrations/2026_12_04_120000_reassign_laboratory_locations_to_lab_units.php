<?php

use App\Models\Unit;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $laboratories = [
                'komputer' => [
                    'unit' => 'Laboratorium Komputer',
                    'asset_id_code' => 'TI',
                    'patterns' => ['lab. komputer', 'lab komputer', 'laboratorium komputer'],
                ],
                'elektro' => [
                    'unit' => 'Laboratorium Elektro',
                    'asset_id_code' => 'TE',
                    'patterns' => ['lab. elektro', 'lab elektro', 'lab. teknik elektro', 'lab teknik elektro', 'laboratorium elektro', 'laboratorium teknik elektro'],
                ],
                'mesin' => [
                    'unit' => 'Laboratorium Mesin',
                    'asset_id_code' => 'TM',
                    'patterns' => ['lab. mesin', 'lab mesin', 'lab. teknik mesin', 'lab teknik mesin', 'laboratorium mesin', 'laboratorium teknik mesin'],
                ],
            ];

            foreach ($laboratories as $laboratory) {
                $unit = Unit::firstOrCreate(
                    ['name' => $laboratory['unit']],
                    [
                        'type' => 'Lab',
                        'category' => 'Laboratorium',
                        'asset_id_code' => $laboratory['asset_id_code'],
                    ]
                );

                // Existing unit rows are retained; normalize them to the laboratory category.
                DB::table('units')->where('id', $unit->id)->update([
                    'type' => 'Lab',
                    'category' => 'Laboratorium',
                    'updated_at' => now(),
                ]);

                DB::table('locations')
                    ->where(function ($query) use ($laboratory): void {
                        foreach ($laboratory['patterns'] as $pattern) {
                            $query->orWhereRaw('LOWER(name) LIKE ?', ['%' . $pattern . '%']);
                        }
                    })
                    ->update([
                        'unit_id' => $unit->id,
                        'updated_at' => now(),
                    ]);
            }
        });
    }

    public function down(): void
    {
        // Do not move locations back to a Prodi: after this migration their prior
        // ownership cannot be reconstructed safely without risking current assignments.
    }
};

<?php

namespace App\Console\Commands;

use App\Models\IntangibleAsset;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MigrateLegacyCertificates extends Command
{
    protected $signature = 'intangible:migrate-certificates {--dry-run : Tampilkan rencana tanpa mengeksekusi} {--apply : Salin ke disk privat, verifikasi checksum, lalu hapus salinan publik}';

    protected $description = 'Pindahkan file sertifikat lama dari disk public ke disk local (privat)';

    public function handle()
    {
        // Make inspection the safe default. A real move requires an explicit
        // --apply flag, and --dry-run always wins if both are passed.
        $dryRun = ! $this->option('apply') || $this->option('dry-run');
        $assets = IntangibleAsset::whereNotNull('certificate_file')->get();

        $this->info("Total aset dengan file: {$assets->count()}");
        if ($dryRun) {
            $this->warn('Mode DRY-RUN — tidak ada file yang akan dipindahkan.');
        }

        $stats = ['moved' => 0, 'skipped' => 0, 'missing' => 0, 'failed' => 0];

        foreach ($assets as $asset) {
            $path = $asset->certificate_file;

            $publicExists = Storage::disk('public')->exists($path);
            $localExists = Storage::disk('local')->exists($path);

            if (! $publicExists && $localExists) {
                $stats['skipped']++;
                $this->line("SKIP [{$asset->asset_code}] already private");
                continue;
            }

            if (! $publicExists) {
                $stats['missing']++;
                $this->warn("MISS [{$asset->asset_code}] referenced certificate is not present on either disk");
                continue;
            }

            if ($dryRun) {
                $stats['moved']++;
                $this->info("WOULD MOVE [{$asset->asset_code}] to private storage");
                continue;
            }

            try {
                $publicContent = Storage::disk('public')->get($path);
                $publicHash = hash('sha256', $publicContent);

                if ($localExists) {
                    $localHash = hash('sha256', Storage::disk('local')->get($path));
                    if (! hash_equals($publicHash, $localHash)) {
                        throw new \RuntimeException('A different private file already exists; public copy was preserved.');
                    }
                } else {
                    if (! Storage::disk('local')->put($path, $publicContent)
                        || ! Storage::disk('local')->exists($path)) {
                        throw new \RuntimeException('Private copy could not be verified; public copy was preserved.');
                    }

                    $localHash = hash('sha256', Storage::disk('local')->get($path));
                    if (! hash_equals($publicHash, $localHash)) {
                        Storage::disk('local')->delete($path);
                        throw new \RuntimeException('Checksum mismatch; public copy was preserved.');
                    }
                }

                if (! Storage::disk('public')->delete($path) || Storage::disk('public')->exists($path)) {
                    throw new \RuntimeException('Private copy was verified, but the public copy could not be removed.');
                }

                $stats['moved']++;
                $this->info("MOVED [{$asset->asset_code}] to private storage; checksum verified");
            } catch (\Exception $e) {
                $stats['failed']++;
                $this->error("FAIL [{$asset->asset_code}] — {$e->getMessage()}");
                Log::error("Failed to migrate certificate for asset {$asset->asset_code}", ['error' => $e->getMessage()]);
            }
        }

        $this->newLine();
        $this->table(
            ['Status', 'Jumlah'],
            [
                ['Moved',   $stats['moved']],
                ['Skipped', $stats['skipped']],
                ['Missing', $stats['missing']],
                ['Failed',  $stats['failed']],
            ]
        );

        if (! $dryRun && $stats['moved'] > 0) {
            $this->info('Migrasi selesai; setiap file yang dipindahkan telah diverifikasi dengan SHA-256.');
        }
        if ($stats['failed'] > 0) {
            $this->warn('⚠️  Ada file yang gagal — cek log aplikasi untuk detail.');
        }

        return self::SUCCESS;
    }
}

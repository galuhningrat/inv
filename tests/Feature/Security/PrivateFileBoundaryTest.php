<?php

namespace Tests\Feature\Security;

use App\Models\IntangibleAsset;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrivateFileBoundaryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_certificate_download_requires_authorization_and_public_disk_fallback_is_disabled(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $path = 'intangible-certificates/security-test.pdf';
        Storage::disk('public')->put($path, 'private certificate');
        $asset = IntangibleAsset::factory()->create([
            'unit_id' => Unit::factory()->create()->id,
            'certificate_file' => $path,
            'vendor' => 'Private certificate supplier',
        ]);

        $this->get(route('intangible-assets.download-certificate', $asset))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['level' => 'Mahasiswa']))
            ->get(route('intangible-assets.download-certificate', $asset))->assertForbidden();
        $this->actingAs(User::factory()->create(['level' => 'Admin']))
            ->get(route('intangible-assets.download-certificate', $asset))->assertNotFound();
        Storage::disk('public')->assertExists($path);
    }
}

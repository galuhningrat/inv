<?php

namespace Tests\Feature\Security;

use App\Exports\AssetsExport;
use App\Models\IntangibleAsset;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class InputAndExportBoundaryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_report_type_rejects_sql_injection_payload_before_dataset_query(): void
    {
        $admin = User::factory()->create(['level' => 'Admin']);

        $this->actingAs($admin)
            ->post(route('reports.generate'), ['type' => "assets' OR 1=1 --"])
            ->assertSessionHasErrors('type');
    }

    public function test_spreadsheet_formula_prefixes_are_neutralized(): void
    {
        $export = new AssetsExport(collect());
        $method = new \ReflectionMethod($export, 'safeRow');

        $this->assertSame(["'=1+1", "'+cmd", "'-1", "'@SUM(A1:A2)", "'\t=1+1", "'\r=1+1"],
            $method->invoke($export, ['=1+1', '+cmd', '-1', '@SUM(A1:A2)', "\t=1+1", "\r=1+1"]));
    }

    public function test_stored_html_in_asset_name_is_escaped_in_the_authenticated_listing(): void
    {
        $admin = User::factory()->create(['level' => 'Admin']);
        IntangibleAsset::factory()->create([
            'unit_id' => Unit::factory()->create()->id,
            'vendor' => 'UAT Vendor',
            'name' => '<script>alert(1)</script>',
        ]);

        $this->actingAs($admin)->get(route('intangible-assets.index'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}

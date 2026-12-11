<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use App\Support\LabelCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabelPrintTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected array $itemIds;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@inventori.test')->firstOrFail();
        $this->itemIds = Item::whereIn('item_code', ['LPT-2024-0001', 'ATK-2025-0001'])
            ->pluck('id')
            ->all();
    }

    public function test_label_page_renders_real_qr_and_barcode_images(): void
    {
        $this->actingAs($this->admin)
            ->get('/labels')
            ->assertOk()
            ->assertSee('base64', false)
            ->assertSee('Cetak PDF');
    }

    public function test_encoders_emit_real_png_images(): void
    {
        $qr = LabelCode::qrDataUri('http://localhost/items/scan/LPT-2024-0001');
        $barcode = LabelCode::barcodeDataUri('LPT-2024-0001');

        $prefix = 'data:image/png;base64,';

        $this->assertStringStartsWith($prefix, $qr);
        $this->assertStringStartsWith($prefix, $barcode);

        $qrPng = base64_decode(substr($qr, strlen($prefix)), true);
        $barcodePng = base64_decode(substr($barcode, strlen($prefix)), true);

        $this->assertIsString($qrPng);
        $this->assertIsString($barcodePng);
        $this->assertStringStartsWith("\x89PNG", $qrPng);
        $this->assertStringStartsWith("\x89PNG", $barcodePng);
    }

    public function test_admin_can_generate_a_thermal_qr_pdf(): void
    {
        $response = $this->actingAs($this->admin)->post('/labels/print', [
            'item_ids' => $this->itemIds,
            'code_type' => 'qr',
            'paper_size' => 'thermal_50x30',
            'show_name' => 1,
            'show_room' => 1,
        ]);

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));

        $content = $response->baseResponse->getContent();
        $this->assertStringStartsWith('%PDF', $content);
        $this->assertGreaterThan(2000, strlen($content));
        $this->assertMatchesRegularExpression('#/Subtype\s*/Image#', $content);

        preg_match_all('#/Type\s*/Page\b(?!s)#', $content, $pages);
        $this->assertCount(2, $pages[0]);
    }

    public function test_admin_can_generate_an_a4_barcode_pdf(): void
    {
        $response = $this->actingAs($this->admin)->post('/labels/print', [
            'item_ids' => array_reverse($this->itemIds),
            'code_type' => 'barcode',
            'paper_size' => 'a4_grid',
            'show_name' => 1,
            'show_room' => 0,
        ]);

        $response->assertOk();

        $content = $response->baseResponse->getContent();
        $this->assertStringStartsWith('%PDF', $content);
        $this->assertGreaterThan(2000, strlen($content));
        $this->assertMatchesRegularExpression('#/Subtype\s*/Image#', $content);

        preg_match_all('#/Type\s*/Page\b(?!s)#', $content, $pages);
        $this->assertCount(1, $pages[0]);
    }

    public function test_printing_requires_at_least_one_item_and_a_valid_paper_size(): void
    {
        $this->actingAs($this->admin)
            ->post('/labels/print', [
                'item_ids' => [],
                'code_type' => 'qr',
                'paper_size' => 'thermal_50x30',
            ])
            ->assertSessionHasErrors('item_ids');

        $this->actingAs($this->admin)
            ->post('/labels/print', [
                'item_ids' => $this->itemIds,
                'code_type' => 'qr',
                'paper_size' => 'letter',
            ])
            ->assertSessionHasErrors('paper_size');
    }

    public function test_non_admin_roles_cannot_print_labels(): void
    {
        foreach (['siti.finance@inventori.test', 'budi.it@inventori.test'] as $email) {
            $user = User::where('email', $email)->firstOrFail();

            $this->actingAs($user)
                ->post('/labels/print', [
                    'item_ids' => $this->itemIds,
                    'code_type' => 'qr',
                    'paper_size' => 'thermal_50x30',
                ])
                ->assertForbidden();
        }
    }
}

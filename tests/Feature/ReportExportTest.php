<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_admin_and_finance_can_open_every_report(): void
    {
        $paths = [
            '/reports' => 'Laporan & Export',
            '/reports/assets' => 'Laporan Aset & Barang',
            '/reports/mutations' => 'Laporan Mutasi Ruangan',
            '/reports/depreciation' => 'Laporan Penyusutan Aset',
        ];

        foreach (['admin@inventori.test', 'siti.finance@inventori.test'] as $email) {
            $user = $this->user($email);

            foreach ($paths as $path => $title) {
                $this->actingAs($user)
                    ->get($path)
                    ->assertOk()
                    ->assertSee($title);
            }
        }
    }

    public function test_staff_cannot_open_or_export_reports(): void
    {
        $staff = $this->user('budi.it@inventori.test');

        foreach (['/reports', '/reports/assets', '/reports/mutations', '/reports/depreciation'] as $path) {
            $this->actingAs($staff)->get($path)->assertForbidden();
        }

        $this->actingAs($staff)
            ->get('/reports/depreciation/export/pdf')
            ->assertForbidden();

        $this->actingAs($staff)
            ->get('/reports/assets/export/xlsx')
            ->assertForbidden();
    }

    public function test_depreciation_report_can_be_exported_as_pdf(): void
    {
        $admin = $this->user('admin@inventori.test');

        $response = $this->actingAs($admin)
            ->get('/reports/depreciation/export/pdf');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_reports_can_be_exported_as_xlsx(): void
    {
        $admin = $this->user('admin@inventori.test');

        foreach ([
            '/reports/assets/export/xlsx',
            '/reports/mutations/export/xlsx',
            '/reports/depreciation/export/xlsx',
        ] as $path) {
            $response = $this->actingAs($admin)->get($path);

            $response->assertOk();
            $response->assertDownload();
            $response->assertHeader(
                'content-type',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            );
        }
    }

    public function test_report_filters_are_applied_to_the_table(): void
    {
        $admin = $this->user('admin@inventori.test');

        $this->actingAs($admin)
            ->get('/reports/assets?type=consumable')
            ->assertOk()
            ->assertSee('Kertas HVS A4 80gsm')
            ->assertDontSee('MacBook Pro 14 M3');
    }

    public function test_low_stock_alert_and_filter_use_consumables(): void
    {
        $admin = $this->user('admin@inventori.test');

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('perlu restock')
            ->assertSee('Lihat Stok Menipis');

        $response = $this->actingAs($admin)->get('/items?type=consumable&low_stock=1');

        $response->assertOk()
            ->assertSee('Kertas HVS A4 80gsm')
            ->assertDontSee('MacBook Pro 14 M3');
    }

    public function test_a_report_filter_can_target_a_category(): void
    {
        $admin = $this->user('admin@inventori.test');
        $category = Category::where('code', 'LPT')->firstOrFail();

        $this->actingAs($admin)
            ->get('/reports/depreciation?category='.$category->id)
            ->assertOk()
            ->assertSee('MacBook Pro 14 M3')
            ->assertDontSee('Kertas HVS A4 80gsm');
    }
}

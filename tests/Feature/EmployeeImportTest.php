<?php

namespace Tests\Feature;

use App\Exports\EmployeeTemplateExport;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use Tests\TestCase;

class EmployeeImportTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    /** @var array<int, string> */
    private array $temporaryFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('email', 'admin@inventori.test')->firstOrFail();
    }

    protected function tearDown(): void
    {
        foreach ($this->temporaryFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }

        parent::tearDown();
    }

    private function xlsxUpload(array $rows, string $filename = 'employees.xlsx'): UploadedFile
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getActiveSheet()->fromArray($rows, null, 'A1');

        $basePath = tempnam(sys_get_temp_dir(), 'employee-import-');
        $path = $basePath.'.xlsx';

        (new XlsxWriter($spreadsheet))->save($path);

        $this->temporaryFiles[] = $basePath;
        $this->temporaryFiles[] = $path;

        return new UploadedFile(
            $path,
            $filename,
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true,
        );
    }

    public function test_csv_import_creates_new_and_updates_existing_employees(): void
    {
        $csv = "nama,email\n"
            ."Karyawan Baru,baru@inventori.test\n"
            ."Budi Santoso Diperbarui,budi.it@inventori.test\n";

        $file = UploadedFile::fake()->createWithContent('employees.csv', $csv);

        $this->actingAs($this->admin)
            ->post(route('master.employees.import'), ['file' => $file])
            ->assertRedirect(route('master.employees'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('employees', [
            'name' => 'Karyawan Baru',
            'email' => 'baru@inventori.test',
        ]);
        $this->assertDatabaseHas('employees', [
            'name' => 'Budi Santoso Diperbarui',
            'email' => 'budi.it@inventori.test',
        ]);
    }

    public function test_xlsx_import_uses_the_same_upsert_flow(): void
    {
        $content = Excel::raw(new EmployeeTemplateExport, ExcelFormat::XLSX);
        $file = UploadedFile::fake()->createWithContent('employees.xlsx', $content);

        $this->actingAs($this->admin)
            ->post(route('master.employees.import'), ['file' => $file])
            ->assertRedirect(route('master.employees'));

        $this->assertDatabaseHas('employees', [
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@perusahaan.com',
        ]);
    }

    public function test_a_large_xlsx_file_is_imported_completely(): void
    {
        $rows = [['nama', 'email']];

        for ($index = 1; $index <= 60; $index++) {
            $rows[] = ['Karyawan Uji '.$index, 'karyawan'.$index.'@inventori.test'];
        }

        $this->actingAs($this->admin)
            ->post(route('master.employees.import'), ['file' => $this->xlsxUpload($rows)])
            ->assertRedirect(route('master.employees'))
            ->assertSessionHas('status');

        $this->assertSame(60, Employee::where('email', 'like', 'karyawan%@inventori.test')->count());
        $this->assertDatabaseHas('employees', [
            'name' => 'Karyawan Uji 60',
            'email' => 'karyawan60@inventori.test',
        ]);
    }

    public function test_heading_can_be_after_a_title_row_and_use_aliases(): void
    {
        $rows = [
            ['Laporan Data Karyawan'],
            ['Nama Karyawan', 'Email'],
            ['Karyawan Alias', 'alias@inventori.test'],
        ];

        $this->actingAs($this->admin)
            ->post(route('master.employees.import'), ['file' => $this->xlsxUpload($rows)])
            ->assertRedirect(route('master.employees'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('employees', [
            'name' => 'Karyawan Alias',
            'email' => 'alias@inventori.test',
        ]);
    }

    public function test_semicolon_separated_csv_is_supported(): void
    {
        $csv = "nama;email\n"
            ."Karyawan Titik Koma;koma@inventori.test\n";

        $file = UploadedFile::fake()->createWithContent('employees.csv', $csv);

        $this->actingAs($this->admin)
            ->post(route('master.employees.import'), ['file' => $file])
            ->assertRedirect(route('master.employees'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('employees', [
            'name' => 'Karyawan Titik Koma',
            'email' => 'koma@inventori.test',
        ]);
    }

    public function test_invalid_rows_are_reported_without_stopping_the_import(): void
    {
        $csv = "nama,email\n"
            ."Tanpa Email,\n"
            ."Email Salah,bukan-email\n"
            ."Karyawan Valid,valid@inventori.test\n";

        $file = UploadedFile::fake()->createWithContent('employees.csv', $csv);

        $response = $this->actingAs($this->admin)
            ->post(route('master.employees.import'), ['file' => $file]);

        $response->assertRedirect(route('master.employees'));
        $response->assertSessionHas('import_errors');

        $this->assertDatabaseHas('employees', ['email' => 'valid@inventori.test']);
        $this->assertDatabaseMissing('employees', ['email' => 'bukan-email']);
    }

    public function test_missing_heading_shows_a_specific_error(): void
    {
        $rows = [
            ['foo', 'bar'],
            ['Karyawan Tidak Terbaca', 'tidak.terbaca@inventori.test'],
        ];

        $this->actingAs($this->admin)
            ->post(route('master.employees.import'), ['file' => $this->xlsxUpload($rows)])
            ->assertRedirect(route('master.employees'))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('employees', ['email' => 'tidak.terbaca@inventori.test']);
    }

    public function test_unreadable_file_shows_a_clear_error(): void
    {
        $file = UploadedFile::fake()->createWithContent('employees.xlsx', 'ini bukan spreadsheet');

        $this->actingAs($this->admin)
            ->post(route('master.employees.import'), ['file' => $file])
            ->assertRedirect(route('master.employees'))
            ->assertSessionHas('error');
    }

    public function test_template_can_be_downloaded(): void
    {
        $this->actingAs($this->admin)
            ->get(route('master.employees.template'))
            ->assertOk()
            ->assertDownload('template-import-karyawan.xlsx');
    }

    public function test_non_admin_cannot_import_or_download_the_template(): void
    {
        $staff = User::where('email', 'budi.it@inventori.test')->firstOrFail();
        $file = UploadedFile::fake()->createWithContent('employees.csv', "nama,email\nUji,uji@inventori.test\n");

        $this->actingAs($staff)
            ->post(route('master.employees.import'), ['file' => $file])
            ->assertForbidden();

        $this->actingAs($staff)
            ->get(route('master.employees.template'))
            ->assertForbidden();

        $this->assertDatabaseMissing('employees', ['email' => 'uji@inventori.test']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Exports\EmployeeTemplateExport;
use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use App\Services\EmployeeImportService;
use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        return view('master.employees', [
            'employees' => InventoryData::employeesWithCounts($search),
            'search' => $search,
            'totalEmployees' => Employee::count(),
            'assignedEmployees' => Employee::query()->whereHas('activeAssignments')->count(),
        ]);
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $employee = Employee::create($request->validated());

        return redirect()
            ->route('master.employees')
            ->with('status', 'Karyawan '.$employee->name.' berhasil ditambahkan.');
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validated());

        return redirect()
            ->route('master.employees')
            ->with('status', 'Data karyawan '.$employee->name.' berhasil diperbarui.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        if ($employee->assignments()->exists()) {
            return redirect()
                ->route('master.employees')
                ->with('error', 'Karyawan masih memiliki riwayat assignment aset dan tidak dapat dihapus.');
        }

        $name = $employee->name;
        $employee->delete();

        return redirect()
            ->route('master.employees')
            ->with('status', 'Karyawan '.$name.' berhasil dihapus.');
    }

    public function import(Request $request, EmployeeImportService $import): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv,xls,txt', 'max:5120'],
        ], [
            'file.required' => 'Pilih file Excel atau CSV terlebih dahulu.',
            'file.mimes' => 'Format file harus .xlsx, .xls, atau .csv.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $file = $request->file('file');

        try {
            $result = $import->import((string) $file->getRealPath());
        } catch (InvalidArgumentException $exception) {
            return redirect()
                ->route('master.employees')
                ->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            Log::error('Employee import failed', [
                'file' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
                'exception' => $exception,
            ]);

            return redirect()
                ->route('master.employees')
                ->with('error', 'File tidak dapat dibaca. Pastikan file .xlsx valid, tidak diproteksi password, dan tidak sedang dibuka di Excel.');
        }

        if ($result['total_rows'] === 0) {
            return redirect()
                ->route('master.employees')
                ->with('error', 'File tidak memiliki baris data setelah heading nama/email.');
        }

        if ($result['created'] + $result['updated'] === 0) {
            return redirect()
                ->route('master.employees')
                ->with('error', 'Tidak ada karyawan yang berhasil diimport. Periksa daftar baris yang gagal.')
                ->with('import_errors', $result['errors']);
        }

        $message = 'Import selesai: '.angka($result['created']).' ditambahkan, '
            .angka($result['updated']).' diperbarui, '
            .angka($result['failed']).' gagal.';

        return redirect()
            ->route('master.employees')
            ->with('status', $message)
            ->with('import_errors', $result['errors']);
    }

    public function template(): BinaryFileResponse
    {
        return Excel::download(new EmployeeTemplateExport, 'template-import-karyawan.xlsx');
    }
}

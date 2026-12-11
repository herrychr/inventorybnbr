<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'assign_employee_id' => ['required', 'integer', 'exists:employees,id'],
            'assign_date' => ['required', 'date'],
            'assign_condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'assign_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'assign_employee_id.required' => 'Karyawan wajib dipilih.',
            'assign_employee_id.exists' => 'Karyawan yang dipilih tidak ditemukan.',
            'assign_date.required' => 'Tanggal serah terima wajib diisi.',
            'assign_date.date' => 'Tanggal serah terima tidak valid.',
            'assign_condition.required' => 'Kondisi saat serah terima wajib dipilih.',
            'assign_condition.in' => 'Kondisi saat serah terima tidak valid.',
            'assign_notes.max' => 'Catatan serah terima maksimal 1000 karakter.',
        ];
    }
}

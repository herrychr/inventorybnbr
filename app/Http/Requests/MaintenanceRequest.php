<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaintenanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) ($this->user()?->isAdmin() || $this->user()?->isStaff());
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'service_cost' => $this->input('service_cost') === null || $this->input('service_cost') === ''
                ? 0
                : $this->input('service_cost'),
        ]);
    }

    public function rules(): array
    {
        return [
            'maintenance_item_id' => ['required', 'integer', 'exists:items,id'],
            'service_date' => ['required', 'date'],
            'service_status' => ['required', Rule::in(['pending', 'in_progress'])],
            'service_issue' => ['required', 'string', 'max:2000'],
            'service_vendor' => ['nullable', 'string', 'max:150'],
            'service_cost' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'maintenance_item_id.required' => 'Barang wajib dipilih.',
            'maintenance_item_id.exists' => 'Barang yang dipilih tidak ditemukan.',
            'service_date.required' => 'Tanggal lapor wajib diisi.',
            'service_date.date' => 'Tanggal lapor tidak valid.',
            'service_status.required' => 'Status awal wajib dipilih.',
            'service_status.in' => 'Status awal tidak valid.',
            'service_issue.required' => 'Keluhan atau kerusakan wajib dijelaskan.',
            'service_issue.max' => 'Keluhan maksimal 2000 karakter.',
            'service_vendor.max' => 'Nama vendor maksimal 150 karakter.',
            'service_cost.numeric' => 'Biaya harus berupa angka.',
            'service_cost.min' => 'Biaya tidak boleh negatif.',
        ];
    }
}

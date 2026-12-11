<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaintenanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'update_cost' => $this->input('update_cost') === null || $this->input('update_cost') === ''
                ? 0
                : $this->input('update_cost'),
        ]);
    }

    public function rules(): array
    {
        return [
            'update_service_date' => ['required', 'date'],
            'update_completion_date' => ['nullable', 'date', 'after_or_equal:update_service_date'],
            'update_vendor_name' => ['nullable', 'string', 'max:150'],
            'update_issue_description' => ['required', 'string', 'max:2000'],
            'update_action_taken' => ['nullable', 'string', 'max:2000'],
            'update_cost' => ['required', 'numeric', 'min:0'],
            'update_status' => ['required', Rule::in(['pending', 'in_progress', 'completed', 'cancelled'])],
        ];
    }

    public function messages(): array
    {
        return [
            'update_service_date.required' => 'Tanggal service wajib diisi.',
            'update_service_date.date' => 'Tanggal service tidak valid.',
            'update_completion_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal service.',
            'update_issue_description.required' => 'Keluhan atau kerusakan wajib dijelaskan.',
            'update_cost.numeric' => 'Biaya harus berupa angka.',
            'update_cost.min' => 'Biaya tidak boleh negatif.',
            'update_status.required' => 'Status service wajib dipilih.',
            'update_status.in' => 'Status service tidak valid.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('update_status') === 'completed' && blank($this->input('update_completion_date'))) {
                $validator->errors()->add(
                    'update_completion_date',
                    'Tanggal selesai wajib diisi saat status service completed.',
                );
            }
        });
    }
}

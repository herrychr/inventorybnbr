<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReturnAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'return_date' => ['required', 'date'],
            'return_condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])],
            'return_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'return_date.required' => 'Tanggal pengembalian wajib diisi.',
            'return_date.date' => 'Tanggal pengembalian tidak valid.',
            'return_condition.required' => 'Kondisi saat dikembalikan wajib dipilih.',
            'return_condition.in' => 'Kondisi saat dikembalikan tidak valid.',
            'return_notes.max' => 'Catatan pengembalian maksimal 1000 karakter.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $assignment = $this->route('assignment');
            $returnDate = $this->input('return_date');

            if (! $assignment || blank($returnDate)) {
                return;
            }

            if ($returnDate < $assignment->assigned_date->toDateString()) {
                $validator->errors()->add(
                    'return_date',
                    'Tanggal pengembalian tidak boleh sebelum tanggal serah terima.',
                );
            }
        });
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'transfer_room_id' => ['required', 'integer', 'exists:rooms,id'],
            'transfer_date' => ['nullable', 'date'],
            'transfer_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'transfer_room_id.required' => 'Ruangan tujuan wajib dipilih.',
            'transfer_room_id.exists' => 'Ruangan tujuan tidak ditemukan.',
            'transfer_date.date' => 'Tanggal mutasi tidak valid.',
            'transfer_notes.max' => 'Catatan mutasi maksimal 1000 karakter.',
        ];
    }
}

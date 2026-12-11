<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'room_code' => mb_strtoupper(trim((string) $this->input('room_code'))),
        ]);
    }

    public function rules(): array
    {
        $roomId = $this->route('room')?->id;

        return [
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'room_code' => ['required', 'string', 'max:30', 'unique:rooms,room_code'.($roomId ? ','.$roomId : '')],
            'name' => ['required', 'string', 'max:100'],
            'floor' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'location_id.required' => 'Lokasi wajib dipilih.',
            'location_id.exists' => 'Lokasi yang dipilih tidak ditemukan.',
            'room_code.required' => 'Kode ruangan wajib diisi.',
            'room_code.unique' => 'Kode ruangan sudah digunakan.',
            'name.required' => 'Nama ruangan wajib diisi.',
        ];
    }
}

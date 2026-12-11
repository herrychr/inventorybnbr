<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'stock_type' => strtoupper((string) $this->input('stock_type', '')),
        ]);
    }

    public function rules(): array
    {
        return [
            'stock_item_id' => ['required', 'integer', 'exists:items,id'],
            'stock_type' => ['required', Rule::in(['IN', 'OUT', 'ADJUSTMENT'])],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'stock_date' => ['nullable', 'date'],
            'stock_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'stock_item_id.required' => 'Barang wajib dipilih.',
            'stock_item_id.exists' => 'Barang yang dipilih tidak ditemukan.',
            'stock_type.required' => 'Jenis transaksi wajib dipilih.',
            'stock_type.in' => 'Jenis transaksi tidak valid.',
            'stock_quantity.required' => 'Jumlah wajib diisi.',
            'stock_quantity.integer' => 'Jumlah harus berupa angka bulat.',
            'stock_quantity.min' => 'Jumlah tidak boleh negatif.',
            'stock_date.date' => 'Tanggal transaksi tidak valid.',
            'stock_notes.max' => 'Catatan transaksi maksimal 1000 karakter.',
        ];
    }
}

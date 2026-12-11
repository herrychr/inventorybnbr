<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $type = $this->input('item_type', 'asset');
        $price = $this->input('price');

        $values = [
            'price' => $price === null || $price === '' ? 0 : $price,
            'salvage_value' => $this->input('salvage_value') === null || $this->input('salvage_value') === '' ? 0 : $this->input('salvage_value'),
            'useful_life_months' => $this->input('useful_life_months') === null || $this->input('useful_life_months') === '' ? 0 : $this->input('useful_life_months'),
        ];

        if ($type === 'asset') {
            $values['stock'] = 1;
            $values['min_stock'] = 0;
            $values['depreciation_method'] = $this->input('depreciation_method') ?: 'straight_line';
        } else {
            $values['stock'] = $this->input('stock') === null || $this->input('stock') === '' ? 0 : $this->input('stock');
            $values['min_stock'] = $this->input('min_stock') === null || $this->input('min_stock') === '' ? 0 : $this->input('min_stock');
            $values['useful_life_months'] = 0;
            $values['salvage_value'] = 0;
            $values['depreciation_method'] = 'none';
        }

        $this->merge($values);
    }

    public function rules(): array
    {
        $item = $this->route('item_code')
            ? Item::whereRaw('LOWER(item_code) = ?', [mb_strtolower((string) $this->route('item_code'))])->first()
            : null;

        return [
            'name' => ['required', 'string', 'max:150'],
            'serial_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('items', 'serial_number')->ignore($item?->id),
            ],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'room_id' => ['nullable', 'integer', 'exists:rooms,id'],
            'item_type' => ['required', Rule::in(['asset', 'consumable'])],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'item_condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])],
            'purchase_date' => ['nullable', 'date'],
            'price' => ['required', 'numeric', 'min:0'],
            'useful_life_months' => ['required', 'integer', 'min:0'],
            'salvage_value' => ['required', 'numeric', 'min:0', 'lte:price'],
            'depreciation_method' => ['required', Rule::in(['none', 'straight_line'])],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'room_id.exists' => 'Ruangan yang dipilih tidak ditemukan.',
            'item_type.required' => 'Tipe barang wajib dipilih.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.min' => 'Stok tidak boleh negatif.',
            'min_stock.min' => 'Stok minimum tidak boleh negatif.',
            'unit.required' => 'Satuan wajib diisi.',
            'price.required' => 'Harga perolehan wajib diisi.',
            'price.numeric' => 'Harga perolehan harus berupa angka.',
            'useful_life_months.integer' => 'Umur ekonomis harus berupa angka bulan.',
            'salvage_value.lte' => 'Nilai residu tidak boleh lebih besar dari harga perolehan.',
            'serial_number.unique' => 'Serial number sudah digunakan barang lain.',
        ];
    }
}

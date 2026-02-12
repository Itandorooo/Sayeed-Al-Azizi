<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if (!$this->has('stok_minimal')) {
            $this->merge(['stok_minimal' => 0]);
        }

        $this->merge(['is_active' => $this->has('is_active') ? true : false]);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $productId = $this->input('id');

        return [
            'nama_product'     => 'required|unique:products,nama_product,' . $productId,
            'harga_jual'       => 'required|numeric|min:0',
            'harga_beli_pokok' => 'required|numeric|min:0',
            'kategori_id'      => 'required|exists:kategoris,id',
            'stok'             => 'required|numeric|min:0',
            'stok_minimal'     => 'nullable|numeric|min:0',
            'is_active'        => 'nullable|boolean',
            'photo'            => 'nullable|image|max:2048',
        ];
    }
}

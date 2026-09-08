<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('edit-product');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:255', 'unique:products,code,' . $this->route('product')->id],
            'name' => ['required', 'string', 'max:255'],
            'base_cost' => ['required', 'numeric', 'min:0'],
            'marketplace_markup_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'offline_price' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'product_group' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:product_categories,id'],
            'product_image_url' => ['nullable', 'url', 'max:1000'],
            'stock_qty' => ['required', 'integer', 'min:0'],
            'purchase_date' => ['required', 'date'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'marketplace_markup_percent' => $this->marketplace_markup_percent ?? 0,
        ]);
    }
}

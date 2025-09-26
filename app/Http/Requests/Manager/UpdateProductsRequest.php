<?php

namespace App\Http\Requests\Manager;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:100',
            'sku'              => 'required|string|max:50|unique:products,sku,' . $this->product->id,
            'category'         => 'required|string|max:50',
            'price'            => 'required|numeric|min:0',
            'quantity'         => 'min:0',
            'tax_percent'      => 'required|numeric|min:0|max:100',
            'discount_percent' => 'required|numeric|min:0|max:100',
        ];
    }
}

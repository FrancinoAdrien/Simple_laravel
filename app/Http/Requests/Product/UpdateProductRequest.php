<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'           => ['sometimes', 'string', 'max:255'],
            'price'          => ['sometimes', 'numeric', 'min:0'],
            'stock_quantity' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.numeric'          => 'Le prix doit être un nombre.',
            'price.min'              => 'Le prix ne peut pas être négatif.',
            'stock_quantity.integer' => 'La quantité doit être un entier.',
            'stock_quantity.min'     => 'La quantité ne peut pas être négative.',
        ];
    }
}

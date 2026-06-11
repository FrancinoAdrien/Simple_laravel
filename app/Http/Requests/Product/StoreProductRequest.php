<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:255'],
            'price'          => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'Le nom du produit est obligatoire.',
            'price.required'          => 'Le prix est obligatoire.',
            'price.numeric'           => 'Le prix doit être un nombre.',
            'price.min'               => 'Le prix ne peut pas être négatif.',
            'stock_quantity.required' => 'La quantité en stock est obligatoire.',
            'stock_quantity.integer'  => 'La quantité doit être un entier.',
            'stock_quantity.min'      => 'La quantité ne peut pas être négative.',
        ];
    }
}

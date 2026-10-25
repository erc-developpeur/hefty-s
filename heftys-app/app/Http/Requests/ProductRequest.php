<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Règles partagées entre la création et la modification d'un produit.
 */
class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999'],
            'image' => ['nullable', 'image', 'max:2048'], // 2 Mo max
            'is_available' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_new' => ['boolean'],
        ];
    }

    /**
     * Les cases à cocher non cochées ne sont pas envoyées :
     * on les force à false avant la validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_available' => $this->boolean('is_available'),
            'is_featured' => $this->boolean('is_featured'),
            'is_new' => $this->boolean('is_new'),
            // L'admin tape "12,90" ou "12.90"
            'price' => str_replace(',', '.', (string) $this->input('price')),
        ]);
    }
}

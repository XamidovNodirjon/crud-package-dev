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
            'name' => 'sometimes|required',
            'price' => 'sometimes|required',
            'description' => 'sometimes|required',
            'address' => 'sometimes|required',
            'region' => 'sometimes|required',
            'kg' => 'sometimes|required',
            'L' => 'sometimes|required',
            
        ];
    }
}
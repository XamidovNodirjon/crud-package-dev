<?php

namespace App\Http\Requests\TelegramUser;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTelegramUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required',
            'phone' => 'sometimes|required',
            'address' => 'sometimes|required',
            'city' => 'sometimes|required',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:51200',
            
        ];
    }
}
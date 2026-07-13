<?php

namespace App\Http\Requests\TelegramUser;

use Illuminate\Foundation\Http\FormRequest;

class StoreTelegramUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:51200',
            
        ];
    }
}
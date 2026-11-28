<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->roles === 'ADMIN';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'thumbnails' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->roles === 'ADMIN';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'features' => ['required', 'string', 'max:10000'],
            'is_figma' => ['nullable', 'boolean'],
            'is_sketch' => ['nullable', 'boolean'],
            'thumbnails' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'categories_id' => ['required', 'integer', 'exists:categories,id'],
            'file' => ['nullable', 'url:https', 'max:2048'],
        ];
    }
}

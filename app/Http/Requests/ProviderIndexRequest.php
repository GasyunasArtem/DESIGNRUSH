<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProviderIndexRequest extends FormRequest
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
            'category' => 'nullable|string|max:255|exists:categories,slug',
        ];
    }
    
    public function messages(): array
    {
        return [
            'category.exists' => 'Выбранная категория не существует.',
            'category.max' => 'Название категории не может превышать 255 символов.',
        ];
    }
}

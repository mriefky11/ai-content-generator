<?php

namespace App\Http\Requests\Content;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GenerateContentRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'content_type' => 'required|string|max:100',
            'topic' => 'required|string|max:255',
            'keywords' => 'nullable|string|max:500',
            'target_audience' => 'required|string|max:255',
            'tone' => 'required|string|max:100',
            'max_words' => 'nullable|integer|min:50|max:2000',
        ];
    }
}

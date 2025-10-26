<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUrlRequest extends FormRequest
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
            'long_url' => [
                'required',
                'string',
                'url',
                'starts_with:http://,https://',
                'max:2048',
            ],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'long_url.required' => 'Please enter a URL to shorten.',
            'long_url.url' => 'Please enter a valid URL.',
            'long_url.starts_with' => 'URL must start with http:// or https://',
            'long_url.max' => 'URL is too long. Maximum length is 2048 characters.',
        ];
    }

    /**
     * Get the validated URL from the request.
     */
    public function getUrl(): string
    {
        return $this->validated('long_url');
    }
}



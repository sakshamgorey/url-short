<?php

namespace App\Http\Requests\Admin;

use App\Models\Url;
use Illuminate\Foundation\Http\FormRequest;

class DeleteUrlRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // No additional validation rules needed for deletion
        ];
    }

    /**
     * Get the URL model from the route parameter.
     */
    public function getUrl(): Url
    {
        $url = $this->route('url');
        
        // If route parameter is a string (ID), resolve the model
        if (is_string($url)) {
            return Url::findOrFail($url);
        }
        
        return $url;
    }
}

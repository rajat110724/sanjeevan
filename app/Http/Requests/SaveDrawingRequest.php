<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveDrawingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) session('UserId', 0) > 0 || true;
    }

    public function rules(): array
    {
        return [
            'module_name' => 'required|string|max:100',
            'reference_id' => 'required|integer|min:1',
            'title' => 'nullable|string|max:255',
            'image_base64' => 'required|string',
            'canvas_json' => 'nullable|string',
            'image_width' => 'nullable|integer|min:1|max:10000',
            'image_height' => 'nullable|integer|min:1|max:10000',
        ];
    }

    public function messages(): array
    {
        return [
            'module_name.required' => 'Module name is required.',
            'reference_id.required' => 'Reference ID is required.',
            'image_base64.required' => 'Drawing image data is required.',
        ];
    }
}

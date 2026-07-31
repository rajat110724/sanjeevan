<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDrawingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) session('UserId', 0) > 0 || true;
    }

    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'image_base64' => 'nullable|string',
            'canvas_json' => 'nullable|string',
            'image_width' => 'nullable|integer|min:1|max:10000',
            'image_height' => 'nullable|integer|min:1|max:10000',
        ];
    }
}

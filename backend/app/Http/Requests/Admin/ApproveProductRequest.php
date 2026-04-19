<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ApproveProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'margin_percentage' => 'required|numeric|min:0|max:1000',
            'admin_notes'       => 'nullable|string',
        ];
    }
}

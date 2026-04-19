<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'status'         => 'required|in:processing,paid,shipped,completed,cancelled,rejected',
            'admin_response' => 'nullable|string',
        ];
    }
}

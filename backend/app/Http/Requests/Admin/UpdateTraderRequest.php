<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTraderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'               => 'sometimes|string|max:255',
            'email'              => 'sometimes|email|unique:users,email,' . $this->route('trader'),
            'password'           => 'sometimes|string|min:8',
            'company_name'       => 'nullable|string|max:255',
            'country'            => 'nullable|string|max:100',
            'tax_id'             => 'nullable|string|max:100',
            'phone'              => 'nullable|string|max:30',
            'preferred_language' => 'nullable|in:en,fa,ar',
            'status'             => 'sometimes|in:pending,approved,suspended',
            'notes'              => 'nullable|string',
        ];
    }
}

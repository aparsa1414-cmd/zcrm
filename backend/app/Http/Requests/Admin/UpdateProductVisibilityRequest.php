<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductVisibilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'trader_ids'    => 'nullable|array',
            'trader_ids.*'  => 'exists:users,id',
            'segment_ids'   => 'nullable|array',
            'segment_ids.*' => 'exists:trader_segments,id',
        ];
    }
}

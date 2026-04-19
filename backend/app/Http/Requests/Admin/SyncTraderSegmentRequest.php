<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SyncTraderSegmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'trader_ids'   => 'required|array',
            'trader_ids.*' => 'exists:users,id',
        ];
    }
}

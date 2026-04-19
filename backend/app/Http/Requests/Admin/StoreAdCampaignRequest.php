<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'placement'  => 'sometimes|in:homepage_banner,category_banner,newsletter,sponsored_listing',
            'start_date' => 'sometimes|date',
            'end_date'   => 'sometimes|date|after:start_date',
            'budget'     => 'sometimes|numeric|min:0',
            'status'     => 'sometimes|in:pending,active,completed,cancelled',
        ];
    }
}

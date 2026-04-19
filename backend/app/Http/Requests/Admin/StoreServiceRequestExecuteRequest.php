<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreServiceRequestExecuteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'admin_notes'    => 'nullable|string',
            'placement'      => 'nullable|in:homepage_banner,category_banner,newsletter,sponsored_listing',
            'budget'         => 'nullable|numeric|min:0',
            'promotion_type' => 'nullable|in:featured,homepage,priority_rank',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date|after:start_date',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $serviceRequest = $this->route('serviceRequest');

            if (!$serviceRequest) {
                return;
            }

            $serviceType = $serviceRequest->service_type?->value ?? $serviceRequest->service_type;

            if ($serviceType === 'advertising' && !$this->filled('placement')) {
                $validator->errors()->add('placement', 'Placement is required for advertising execution.');
            }

            if ($serviceType === 'promotion' && !$this->filled('promotion_type')) {
                $validator->errors()->add('promotion_type', 'Promotion type is required for promotion execution.');
            }
        });
    }
}

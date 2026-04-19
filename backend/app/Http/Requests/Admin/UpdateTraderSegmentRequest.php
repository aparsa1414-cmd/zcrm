<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTraderSegmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $segment = $this->route('segment');
        $segmentId = is_object($segment) ? $segment->id : $segment;

        return [
            'name'        => 'sometimes|string|max:255|unique:trader_segments,name,' . $segmentId,
            'description' => 'nullable|string',
        ];
    }
}

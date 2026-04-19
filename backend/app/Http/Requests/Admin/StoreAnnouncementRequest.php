<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnnouncementRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'      => 'required|array',
            'title.en'   => 'required|string|max:255',
            'title.fa'   => 'nullable|string|max:255',
            'title.ar'   => 'nullable|string|max:255',
            'message'    => 'required|array',
            'message.en' => 'required|string',
            'message.fa' => 'nullable|string',
            'message.ar' => 'nullable|string',
            'starts_at'  => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
        ];
    }
}

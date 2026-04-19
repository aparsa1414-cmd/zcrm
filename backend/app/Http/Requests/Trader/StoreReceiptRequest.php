<?php

namespace App\Http\Requests\Trader;

use Illuminate\Foundation\Http\FormRequest;

class StoreReceiptRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'receipt' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'amount'  => 'required|numeric|min:0',
            'currency'=> 'required|string|max:10',
        ];
    }
}

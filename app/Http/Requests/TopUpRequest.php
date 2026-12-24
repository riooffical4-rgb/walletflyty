<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TopUpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Sudah dicek di middleware wallet.active
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:10000', 'max:10000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.min' => 'Minimal top up adalah Rp 10.000.',
            'amount.max' => 'Maksimal top up adalah Rp 10.000.000.',
        ];
    }
}
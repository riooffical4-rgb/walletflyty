<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && 
               auth()->user()->wallet && 
               auth()->user()->wallet->status === 'active';
    }

    public function rules(): array
    {
        return [
            'destination' => ['required', 'string'], // Email atau Wallet Number
            'amount' => ['required', 'numeric', 'min:1000', 'max:5000000'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'destination.required' => 'Tujuan transfer wajib diisi (Email atau Nomor Wallet).',
            'amount.min' => 'Minimal transfer adalah Rp 1.000.',
            'amount.max' => 'Maksimal transfer dalam satu transaksi adalah Rp 5.000.000.',
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'province' => ['nullable', 'string', 'max:80'],
            'district' => ['required', 'string', 'max:80'],
            'municipality' => ['required', 'string', 'max:120'],
            'ward_no' => ['nullable', 'string', 'max:20'],
            'street_address' => ['required', 'string', 'max:255'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'in:cod,esewa,khalti,bank_transfer'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'save_address' => ['nullable', 'boolean'],
        ];
    }
}

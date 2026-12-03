<?php

namespace App\Http\Requests;

use App\Models\Bill;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'payment_status' => ['required', Rule::in([Bill::BELUM_LUNAS, Bill::LUNAS])],
            // Admin wajib menegaskan nominal pada bukti transfer sudah sesuai (UI-12).
            'amount_verified' => ['required_if:payment_status,' . Bill::LUNAS, 'accepted_if:payment_status,' . Bill::LUNAS],
            'payment_notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_status.required' => 'Please select a payment status.',
            'payment_status.in' => 'The selected payment status is invalid.',
            'amount_verified.required_if' => 'Confirm that the transfer amount matches the bill total.',
            'amount_verified.accepted_if' => 'Confirm that the transfer amount matches the bill total.',
            'payment_notes.max' => 'Payment notes may not be longer than 255 characters.',
        ];
    }
}

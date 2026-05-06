<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class PaymentCallbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return match ($this->route('provider')) {
            'paygate-a' => [
                'payment_id' => ['required', 'string'],
                'merchant_order_id' => ['required', 'string'],
                'status' => ['required', 'string'],
            ],
            'paygate-b' => [
                'id' => ['required', 'string'],
                'order' => ['required', 'string'],
                'state' => ['required', 'string'],
            ],

            default => throw ValidationException::withMessages([

                'provider' => ['Unsupported payment provider.'],

            ]),

        };
    }
}

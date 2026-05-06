<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePaymentRequest;
use App\Http\Requests\PaymentCallbackRequest;
use App\Http\Resources\PaymentResource;
use App\Payments\DTO\CreatePaymentData;
use App\Payments\Services\PaymentService;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $payments,
    ) {
    }

    public function store(CreatePaymentRequest $request): PaymentResource
    {
        $payment = $this->payments->createPayment(
            new CreatePaymentData(
                provider: $request->string('provider')->toString(),
                amount: $request->string('amount')->toString(),
                currency: $request->string('currency')->toString(),
                orderId: $request->string('order_id')->toString(),
                description: $request->input('description'),
            )
        );

        return PaymentResource::make($payment);
    }

    public function callback(string $provider, PaymentCallbackRequest $request): JsonResponse
    {
        $payment = $this->payments->handleCallback(
            providerName: $provider,
            payload: $request->all(),
        );

        return PaymentResource::make($payment)->response();
    }
}

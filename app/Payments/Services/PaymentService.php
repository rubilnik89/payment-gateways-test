<?php

namespace App\Payments\Services;

use App\Models\Payment;
use App\Payments\DTO\CreatePaymentData;
use App\Payments\Enums\PaymentStatus;
use App\Payments\Registry\PaymentProviderRegistry;
use Illuminate\Support\Facades\DB;

final readonly class PaymentService
{
    public function __construct(
        private PaymentProviderRegistry $providers,
    ) {
    }

    public function createPayment(CreatePaymentData $data): Payment
    {
        return DB::transaction(function () use ($data) {
            $payment = Payment::query()->create([
                'provider' => $data->provider,
                'order_id' => $data->orderId,
                'amount' => $data->amount,
                'currency' => $data->currency,
                'description' => $data->description,
                'status' => PaymentStatus::Pending,
            ]);

            $provider = $this->providers->get($data->provider);

            $createdPayment = $provider->createPayment($data);

            $payment->update([
                'external_id' => $createdPayment->externalId,
                'status' => $createdPayment->status,
                'payment_url' => $createdPayment->paymentUrl,
                'raw_response' => $createdPayment->rawResponse,
            ]);

            return $payment->refresh();
        });
    }
}

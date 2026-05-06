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

    public function handleCallback(string $providerName, array $payload): Payment
    {
        return DB::transaction(function () use ($providerName, $payload) {
            $provider = $this->providers->get($providerName);

            $callback = $provider->handleCallback($payload);

            $payment = Payment::query()
                ->where('provider', str_replace('-', '_', strtolower($providerName)))
                ->where('order_id', $callback->orderId)
                ->where('external_id', $callback->externalId)
                ->firstOrFail();

            $payment->update([
                'status' => $callback->status,
                'raw_response' => $callback->rawPayload,
            ]);

            return $payment->refresh();
        });
    }
}

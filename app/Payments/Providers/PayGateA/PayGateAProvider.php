<?php

namespace App\Payments\Providers\PayGateA;

use App\Payments\Contracts\PaymentProviderInterface;
use App\Payments\DTO\CreatePaymentData;
use App\Payments\DTO\CreatedPaymentData;
use App\Payments\DTO\PaymentCallbackData;
use App\Payments\Mappers\PayGateAStatusMapper;

final readonly class PayGateAProvider implements PaymentProviderInterface
{
    public function __construct(
        private PayGateAStatusMapper $statusMapper,
    ) {
    }

    public function createPayment(CreatePaymentData $data): CreatedPaymentData
    {
        $response = $this->fakeExternalCreatePayment($data);

        return new CreatedPaymentData(
            externalId: $response['payment_id'],
            status: $this->statusMapper->map($response['status']),
            paymentUrl: $response['payment_url'],
            rawResponse: $response,
        );
    }

    public function handleCallback(array $payload): PaymentCallbackData
    {
        return new PaymentCallbackData(
            externalId: $payload['payment_id'],
            orderId: $payload['merchant_order_id'],
            status: $this->statusMapper->map($payload['status']),
            rawPayload: $payload,
        );
    }

    private function fakeExternalCreatePayment(CreatePaymentData $data): array
    {
        $externalId = 'a-' . random_int(100000, 999999);

        return [
            'payment_id' => $externalId,
            'payment_url' => "https://paygate-a.test/pay/{$externalId}",
            'status' => 'new',
        ];
    }
}

<?php

namespace App\Payments\Providers\PayGateB;

use App\Payments\Contracts\PaymentProviderInterface;
use App\Payments\DTO\CreatePaymentData;
use App\Payments\DTO\CreatedPaymentData;
use App\Payments\DTO\PaymentCallbackData;
use App\Payments\Mappers\PayGateBStatusMapper;

final readonly class PayGateBProvider implements PaymentProviderInterface
{
    public function __construct(
        private PayGateBStatusMapper $statusMapper,
    ) {
    }

    public function createPayment(CreatePaymentData $data): CreatedPaymentData
    {
        $payload = [
            'order' => $data->orderId,
            'total' => $this->convertAmountToCents($data->amount),
            'currency_code' => $data->currency,
            'note' => $data->description,
        ];

        $response = $this->fakeExternalCreatePayment($payload);

        return new CreatedPaymentData(
            externalId: $response['id'],
            status: $this->statusMapper->map($response['state']),
            paymentUrl: $response['redirect_url'],
            rawResponse: $response,
        );
    }

    public function handleCallback(array $payload): PaymentCallbackData
    {
        return new PaymentCallbackData(
            externalId: $payload['id'],
            orderId: $payload['order'],
            status: $this->statusMapper->map($payload['state']),
            rawPayload: $payload,
        );
    }

    private function convertAmountToCents(string $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }

    private function fakeExternalCreatePayment(array $payload): array
    {
        $externalId = 'b-' . random_int(100000, 999999);

        return [
            'id' => $externalId,
            'redirect_url' => "https://paygate-b.test/checkout/{$externalId}",
            'state' => 'created',
        ];
    }
}

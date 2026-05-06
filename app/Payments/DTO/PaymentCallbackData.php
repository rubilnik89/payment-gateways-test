<?php

namespace App\Payments\DTO;

use App\Payments\Enums\PaymentStatus;

final readonly class PaymentCallbackData
{
    public function __construct(
        public string $externalId,
        public string $orderId,
        public PaymentStatus $status,
        public array $rawPayload = [],
    ) {
    }
}

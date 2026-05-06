<?php

namespace App\Payments\DTO;

final readonly class CreatePaymentData
{
    public function __construct(
        public string $provider,
        public string $amount,
        public string $currency,
        public string $orderId,
        public ?string $description = null,
    ) {
    }
}

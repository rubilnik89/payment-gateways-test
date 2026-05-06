<?php

namespace App\Payments\DTO;

use App\Payments\Enums\PaymentStatus;

final readonly class CreatedPaymentData
{
    public function __construct(
        public string        $externalId,
        public PaymentStatus $status,
        public string        $paymentUrl,
        public array         $rawResponse = [],
    )
    {
    }
}
